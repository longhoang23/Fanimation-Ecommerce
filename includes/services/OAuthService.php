<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

require_once __DIR__ . '/../config.php';

final class OAuthService
{
    public function getGoogleAuthUrl(): string
    {
        $config = config_get('oauth.google');
        $params = [
            'client_id' => $config['client_id'],
            'redirect_uri' => $config['redirect_uri'],
            'response_type' => 'code',
            'scope' => $config['scope'],
            'access_type' => 'offline',
            'prompt' => 'consent'
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    public function getFacebookAuthUrl(): string
    {
        $config = config_get('oauth.facebook');
        $params = [
            'client_id' => $config['client_id'],
            'redirect_uri' => $config['redirect_uri'],
            'scope' => $config['scope'],
            'response_type' => 'code',
            'state' => bin2hex(random_bytes(16)) // Thêm state parameter để bảo mật
        ];

        return 'https://www.facebook.com/v18.0/dialog/oauth?' . http_build_query($params);
    }

    public function handleGoogleCallback(string $code): array
    {
        $config = config_get('oauth.google');

        // Exchange code for access token
        $tokenResponse = $this->requestToken('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'redirect_uri' => $config['redirect_uri'],
            'grant_type' => 'authorization_code'
        ]);

        if (!isset($tokenResponse['access_token'])) {
            throw new RuntimeException('Không thể lấy access token từ Google');
        }

        // Get user info
        $userInfo = $this->requestUserInfo(
            'https://www.googleapis.com/oauth2/v2/userinfo',
            $tokenResponse['access_token']
        );

        return [
            'provider' => 'google',
            'provider_id' => $userInfo['id'],
            'email' => $userInfo['email'],
            'name' => $userInfo['name'],
            'picture' => $userInfo['picture'] ?? null
        ];
    }

    public function handleFacebookCallback(string $code): array
    {
        $config = config_get('oauth.facebook');

        // Exchange code for access token - thử với retry
        $tokenResponse = $this->requestTokenWithRetry('https://graph.facebook.com/v18.0/oauth/access_token', [
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'redirect_uri' => $config['redirect_uri'],
            'code' => $code
        ]);

        if (!isset($tokenResponse['access_token'])) {
            throw new RuntimeException('Không thể lấy access token từ Facebook');
        }

        // Get user info - chỉ lấy id và name từ public_profile
        // Email sẽ cần được yêu cầu riêng nếu app được approve
        $userInfo = $this->httpGetWithRetry(
            'https://graph.facebook.com/v18.0/me?fields=id,name,picture.type(large)&access_token=' . urlencode($tokenResponse['access_token'])
        );

        // Thử lấy email nếu có quyền (không bắt buộc)
        $email = null;
        try {
            $emailInfo = $this->httpGetWithRetry(
                'https://graph.facebook.com/v18.0/me?fields=email&access_token=' . urlencode($tokenResponse['access_token'])
            );
            $email = $emailInfo['email'] ?? null;
        } catch (\Exception $e) {
            // Nếu không có quyền lấy email, bỏ qua
        }

        // Xử lý picture - có thể là object hoặc string
        $pictureUrl = null;
        if (isset($userInfo['picture'])) {
            if (is_array($userInfo['picture']) && isset($userInfo['picture']['data']['url'])) {
                $pictureUrl = $userInfo['picture']['data']['url'];
            } elseif (is_string($userInfo['picture'])) {
                $pictureUrl = $userInfo['picture'];
            }
        }

        return [
            'provider' => 'facebook',
            'provider_id' => $userInfo['id'],
            'email' => $email,
            'name' => $userInfo['name'],
            'picture' => $pictureUrl
        ];
    }

    private function requestToken(string $url, array $data): array
    {
        // Facebook uses GET for token exchange
        if (str_contains($url, 'facebook.com')) {
            $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($data);
            return $this->httpGet($url);
        }

        $isDevelopment = config_get('app.env') === 'local' || config_get('app.debug') === true;
        
        $ch = curl_init($url);
        $curlOptions = [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT => 60, // Tăng timeout lên 60 giây
            CURLOPT_CONNECTTIMEOUT => 30, // Tăng connect timeout lên 30 giây
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Ưu tiên IPv4
        ];

        // SSL verification - chỉ tắt trong development nếu cần
        $caCertPath = $this->getCaCertPath();
        if ($caCertPath !== null) {
            $curlOptions[CURLOPT_CAINFO] = $caCertPath;
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
        } elseif ($isDevelopment) {
            // Trong development, nếu không có CA cert, tắt SSL verification tạm thời
            // CẢNH BÁO: Chỉ dùng cho development, không dùng cho production!
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 0;
        } else {
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
        }

        curl_setopt_array($ch, $curlOptions);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $errno = curl_errno($ch);
        curl_close($ch);

        if ($error) {
            // Thêm thông tin debug chi tiết hơn
            $errorMsg = 'Lỗi kết nối OAuth: ' . $error;
            if ($errno === CURLE_OPERATION_TIMEDOUT) {
                $errorMsg .= ' (Timeout - có thể do firewall hoặc network blocking)';
            } elseif ($errno === CURLE_SSL_CONNECT_ERROR) {
                $errorMsg .= ' (SSL Error - thử kiểm tra certificate)';
            }
            throw new RuntimeException($errorMsg);
        }

        if ($httpCode >= 400) {
            throw new RuntimeException('Lỗi OAuth: HTTP ' . $httpCode . ' - ' . $response);
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Lỗi parse response từ OAuth provider: ' . json_last_error_msg());
        }

        return $decoded;
    }

    private function requestUserInfo(string $url, string $accessToken): array
    {
        return $this->httpGet($url . (str_contains($url, '?') ? '&' : '?') . 'access_token=' . urlencode($accessToken));
    }

    private function httpGet(string $url): array
    {
        // Thử dùng cURL trước
        try {
            return $this->httpGetWithCurl($url);
        } catch (\Exception $e) {
            // Nếu cURL fail, thử dùng file_get_contents như fallback
            if (str_contains($e->getMessage(), 'Timeout') || str_contains($e->getMessage(), 'Failed to connect')) {
                try {
                    return $this->httpGetWithFileGetContents($url);
                } catch (\Exception $e2) {
                    // Nếu cả hai đều fail, throw lỗi cURL ban đầu
                    throw $e;
                }
            }
            throw $e;
        }
    }

    private function httpGetWithCurl(string $url): array
    {
        $isDevelopment = config_get('app.env') === 'local' || config_get('app.debug') === true;
        
        $ch = curl_init($url);
        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 60, // Tăng timeout lên 60 giây
            CURLOPT_CONNECTTIMEOUT => 30, // Tăng connect timeout lên 30 giây
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Ưu tiên IPv4
        ];

        // SSL verification - chỉ tắt trong development nếu cần
        $caCertPath = $this->getCaCertPath();
        if ($caCertPath !== null) {
            $curlOptions[CURLOPT_CAINFO] = $caCertPath;
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
        } elseif ($isDevelopment) {
            // Trong development, nếu không có CA cert, tắt SSL verification tạm thời
            // CẢNH BÁO: Chỉ dùng cho development, không dùng cho production!
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 0;
        } else {
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
        }

        curl_setopt_array($ch, $curlOptions);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $errno = curl_errno($ch);
        curl_close($ch);

        if ($error) {
            // Thêm thông tin debug chi tiết hơn
            $errorMsg = 'Lỗi kết nối: ' . $error;
            if ($errno === CURLE_OPERATION_TIMEDOUT) {
                $errorMsg .= ' (Timeout - có thể do firewall hoặc network blocking)';
            } elseif ($errno === CURLE_SSL_CONNECT_ERROR) {
                $errorMsg .= ' (SSL Error - thử kiểm tra certificate)';
            }
            throw new RuntimeException($errorMsg);
        }

        if ($httpCode >= 400) {
            throw new RuntimeException('Lỗi HTTP: ' . $httpCode . ' - ' . $response);
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Lỗi parse JSON response: ' . json_last_error_msg());
        }

        return $decoded;
    }

    private function httpGetWithFileGetContents(string $url): array
    {
        $isDevelopment = config_get('app.env') === 'local' || config_get('app.debug') === true;
        
        $contextOptions = [
            'http' => [
                'method' => 'GET',
                'timeout' => 60,
                'ignore_errors' => true,
                'header' => [
                    'User-Agent: PHP-OAuth-Client',
                    'Accept: application/json'
                ]
            ]
        ];

        // SSL verification - chỉ tắt trong development nếu cần
        if ($isDevelopment) {
            $contextOptions['ssl'] = [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ];
        }

        $context = stream_context_create($contextOptions);
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            $error = error_get_last();
            throw new RuntimeException('Lỗi kết nối (file_get_contents): ' . ($error['message'] ?? 'Unknown error'));
        }

        // Lấy HTTP status code từ response headers
        if (isset($http_response_header)) {
            $statusLine = $http_response_header[0] ?? '';
            preg_match('/HTTP\/\d\.\d\s+(\d+)/', $statusLine, $matches);
            $httpCode = isset($matches[1]) ? (int)$matches[1] : 200;
            
            if ($httpCode >= 400) {
                throw new RuntimeException('Lỗi HTTP: ' . $httpCode . ' - ' . $response);
            }
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Lỗi parse JSON response: ' . json_last_error_msg());
        }

        return $decoded;
    }

    private function requestTokenWithRetry(string $url, array $data, int $maxRetries = 3): array
    {
        $lastException = null;
        
        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                return $this->requestToken($url, $data);
            } catch (\Exception $e) {
                $lastException = $e;
                // Nếu là timeout và chưa hết số lần thử, đợi một chút rồi thử lại
                if ($attempt < $maxRetries && str_contains($e->getMessage(), 'Timeout')) {
                    usleep(500000 * $attempt); // Đợi 0.5s, 1s, 1.5s...
                    continue;
                }
                throw $e;
            }
        }
        
        throw $lastException ?? new RuntimeException('Không thể kết nối sau ' . $maxRetries . ' lần thử');
    }

    private function httpGetWithRetry(string $url, int $maxRetries = 3): array
    {
        $lastException = null;
        
        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                return $this->httpGet($url);
            } catch (\Exception $e) {
                $lastException = $e;
                // Nếu là timeout và chưa hết số lần thử, đợi một chút rồi thử lại
                if ($attempt < $maxRetries && str_contains($e->getMessage(), 'Timeout')) {
                    usleep(500000 * $attempt); // Đợi 0.5s, 1s, 1.5s...
                    continue;
                }
                throw $e;
            }
        }
        
        throw $lastException ?? new RuntimeException('Không thể kết nối sau ' . $maxRetries . ' lần thử');
    }

    private function getCaCertPath(): ?string
    {
        // Thử tìm cacert.pem trong các vị trí phổ biến
        $possiblePaths = [
            __DIR__ . '/../../cacert.pem',
            __DIR__ . '/../../../cacert.pem',
            'C:/php/extras/ssl/cacert.pem',
            ini_get('curl.cainfo'),
            ini_get('openssl.cafile')
        ];

        foreach ($possiblePaths as $path) {
            if ($path && file_exists($path)) {
                return $path;
            }
        }

        // Nếu không tìm thấy, trả về null để cURL sử dụng default
        return null;
    }
}

