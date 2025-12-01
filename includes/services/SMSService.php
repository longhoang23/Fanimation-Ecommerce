<?php

declare(strict_types=1);

namespace App\Support;

final class SMSService
{
    public function sendOTP(string $phone, string $otp): bool
    {
        // Mock SMS service - chỉ hiển thị trên console/log
        $message = "FANIMATION OTP: {$otp} - Mã này có hiệu lực trong 10 phút.";
        
        // Log to console (for development)
        error_log("SMS TO: {$phone}\nMESSAGE: {$message}\n");
        
        // In production, bạn có thể tích hợp với:
        // - Twilio
        // - AWS SNS
        // - Viettel, VNPT, etc.
        
        return true;
    }
}

