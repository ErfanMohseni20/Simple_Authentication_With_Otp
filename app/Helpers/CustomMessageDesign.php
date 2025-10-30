<?php

namespace App\Helpers;

class CustomMessageDesign
{
    public function GetOtpCodeForRegister(int $code, string $mobile): string
    {
        return "ثبت‌ نام، کد شما {$code}";
    }
    public function GetOtpCodeForResterPassword(int $code, string $mobile): string
    {
        return "بازیابی رمز، کد شما {$code}";
    }
    public function GetOtpCodeForLogin(int $code, string $mobile): string
    {
        return "ورود، کد شما {$code}";
    }

}
