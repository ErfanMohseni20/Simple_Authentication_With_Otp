<?php

namespace App\Enums;

enum SmsOtpReason : string 
{
    // login
    case OTPFORREGISTER = 'otp_for_register';
    case OTPFORRESETPASSWORD = 'otp_for_reset_password';
    case OTPFORLOGIN = 'otp_for_login';
    //default
    case DEFAULT = "default";
    public static function options() {
        return array_map(fn($case)=>$case->value , Self::cases());
    }
}
