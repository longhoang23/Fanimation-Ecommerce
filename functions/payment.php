<?php

require_once __DIR__ . '/../includes/config.php';

/**
 * Tạo chữ ký HMAC SHA256 cho MoMo theo format của MoMo API
 */
function payment_momo_create_signature($accessKey, $amount, $ipnUrl, $orderId, $orderInfo, $partnerCode, $redirectUrl, $requestId, $requestType, $secretKey) {
    // Tạo rawHash theo đúng format của MoMo (không URL encode trong rawHash)
    $rawHash = "accessKey=$accessKey&amount=$amount&ipnUrl=$ipnUrl&orderId=$orderId&orderInfo=$orderInfo&partnerCode=$partnerCode&redirectUrl=$redirectUrl&requestId=$requestId&requestType=$requestType";
    
    if (config_get('app.debug', false)) {
        error_log("MoMo RawHash for signature: " . $rawHash);
    }
    
    $signature = hash_hmac('sha256', $rawHash, $secretKey);
    
    if (config_get('app.debug', false)) {
        error_log("MoMo Signature: " . $signature);
    }
    
    return $signature;
}

/**
 * Tạo payment request cho MoMo
 * @param int $orderId ID đơn hàng
 * @param float $amount Số tiền thanh toán (từ đơn hàng)
 * @param string $orderInfo Thông tin đơn hàng
 */
function payment_momo_create_request($orderId, $amount, $orderInfo) {
    $config = config_get('payment.momo');
    if ($config === null) {
        throw new RuntimeException('Cấu hình MoMo không tồn tại');
    }
    
    $partnerCode = $config['partner_code'];
    $accessKey = $config['access_key'];
    $secretKey = $config['secret_key'];
    $endpoint = $config['endpoint'];
    $returnUrl = $config['return_url'];
    $notifyUrl = $config['notify_url'];
    
    // Format orderId và requestId
    // Nếu orderId đã có partnerCode prefix thì dùng trực tiếp, nếu không thì thêm prefix
    if (strpos($orderId, $partnerCode) === 0) {
        $orderIdFormatted = $orderId;
    } else {
        $orderIdFormatted = $partnerCode . $orderId;
    }
    $requestId = $orderIdFormatted;
    $amountFormatted = (int) $amount; // MoMo yêu cầu số tiền là integer
    $requestType = 'captureWallet';
    
    // Tạo chữ ký theo format của MoMo
    $signature = payment_momo_create_signature(
        $accessKey,
        $amountFormatted,
        $notifyUrl,
        $orderIdFormatted,
        $orderInfo,
        $partnerCode,
        $returnUrl,
        $requestId,
        $requestType,
        $secretKey
    );
    
    // Body gửi đi
    $data = [
        'partnerCode' => $partnerCode,
        'requestId' => $requestId,
        'amount' => $amountFormatted,
        'orderId' => $orderIdFormatted,
        'orderInfo' => $orderInfo,
        'redirectUrl' => $returnUrl,
        'ipnUrl' => $notifyUrl,
        'requestType' => $requestType,
        'signature' => $signature,
        'lang' => 'vi'
    ];
    
    $jsonData = json_encode($data);
    
    // Log request for debugging
    if (config_get('app.debug', false)) {
        error_log("MoMo Request Data: " . $jsonData);
        error_log("MoMo Endpoint: " . $endpoint);
    }
    
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($jsonData)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        error_log("MoMo CURL Error: " . $curlError);
        throw new RuntimeException('Lỗi kết nối đến MoMo: ' . $curlError);
    }
    
    if ($httpCode !== 200) {
        error_log("MoMo HTTP Error {$httpCode}: " . $response);
        $errorMsg = 'Lỗi kết nối đến MoMo: HTTP ' . $httpCode;
        if ($response) {
            $errorData = json_decode($response, true);
            if ($errorData && isset($errorData['message'])) {
                $errorMsg .= ' - ' . $errorData['message'];
            } else {
                $errorMsg .= ' - ' . substr($response, 0, 200);
            }
        }
        throw new RuntimeException($errorMsg);
    }
    
    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("MoMo JSON Parse Error: " . json_last_error_msg() . " - Response: " . $response);
        throw new RuntimeException('Lỗi parse response từ MoMo: ' . json_last_error_msg());
    }
    
    if (!isset($result['resultCode']) || $result['resultCode'] !== 0) {
        $message = $result['message'] ?? 'Lỗi không xác định từ MoMo';
        $resultCode = $result['resultCode'] ?? 'N/A';
        error_log("MoMo API Error - ResultCode: {$resultCode}, Message: {$message}, Full Response: " . json_encode($result));
        throw new RuntimeException('Lỗi từ MoMo (Code: ' . $resultCode . '): ' . $message);
    }
    
    return [
        'payUrl' => $result['payUrl'] ?? '',
        'deeplink' => $result['deeplink'] ?? '',
        'qrCodeUrl' => $result['qrCodeUrl'] ?? '',
        'requestId' => $requestId,
    ];
}

/**
 * Xác thực callback từ MoMo
 */
function payment_momo_verify_callback($data) {
    $config = config_get('payment.momo');
    if ($config === null) {
        return false;
    }
    
    $secretKey = $config['secret_key'];
    $accessKey = $config['access_key'];
    $receivedSignature = $data['signature'] ?? '';
    
    // Tạo lại signature từ các field trong callback
    $amount = $data['amount'] ?? 0;
    $ipnUrl = $data['ipnUrl'] ?? '';
    $orderId = $data['orderId'] ?? '';
    $orderInfo = $data['orderInfo'] ?? '';
    $partnerCode = $data['partnerCode'] ?? '';
    $redirectUrl = $data['redirectUrl'] ?? '';
    $requestId = $data['requestId'] ?? '';
    $requestType = $data['requestType'] ?? '';
    $resultCode = $data['resultCode'] ?? '';
    $transId = $data['transId'] ?? '';
    
    // Format rawHash cho callback (có thể khác một chút với request)
    $rawHash = "accessKey=$accessKey&amount=$amount&extraData=&message=" . urlencode($data['message'] ?? '') . "&orderId=$orderId&orderInfo=$orderInfo&partnerCode=$partnerCode&payType=" . ($data['payType'] ?? '') . "&requestId=$requestId&responseTime=" . ($data['responseTime'] ?? '') . "&resultCode=$resultCode&transId=$transId";
    
    $calculatedSignature = hash_hmac('sha256', $rawHash, $secretKey);
    
    return hash_equals($calculatedSignature, $receivedSignature);
}

/**
 * Xử lý kết quả thanh toán từ MoMo
 */
function payment_momo_process_result($data) {
    if (!payment_momo_verify_callback($data)) {
        throw new RuntimeException('Chữ ký không hợp lệ');
    }
    
    $resultCode = (int) ($data['resultCode'] ?? -1);
    $orderId = (int) ($data['orderId'] ?? 0);
    $amount = (int) ($data['amount'] ?? 0);
    $transId = $data['transId'] ?? '';
    
    return [
        'success' => $resultCode === 0,
        'order_id' => $orderId,
        'amount' => $amount,
        'trans_id' => $transId,
        'message' => $data['message'] ?? '',
        'result_code' => $resultCode,
    ];
}

