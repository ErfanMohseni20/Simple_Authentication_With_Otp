<?php

namespace App\Http\ApiRequests\Auth\Login;

use App\ApiResponse\Request\ApiRequestForm;
class VerfiyOtp extends ApiRequestForm
{
    public function rules(): array
    {
        return [
            'mobile' => ['required', 'digits:11', 'exists:users,mobile'],
            "otp" => ['required', 'digits:6', 'integer'],
        ];
    }
    public function messages()
    {
        return [
            "mobile.required" => "فیلد شماره موبایل اجباری است",
            "mobile.digits" => "فیلد شماره موبایل باید 11 رقمی باشد",
            "mobile.exists" => "شماره موبایل باید در سامانه موجود باشد",
            "otp.required" => "فیلد کد تایید اجباری است",
            "otp.digits" => "فیلد کد تایید باید 6 رقمی باشد",
            "otp.integer" => "فیلد کد تایید باید عددی باشد",
        ];
    }
}
