<?php

return [
    'otp_expiry_minutes' => (int) env('OTP_EXPIRY_MINUTES', 5),
    'sms_endpoint' => env('SMS_API_ENDPOINT'),
    'sms_token' => env('SMS_API_TOKEN'),
];
