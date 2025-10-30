<?php

namespace App\Http\ApiRequests\Auth\ResetPassword;

use App\ApiResponse\Request\ApiRequestForm;
class VerfiyOtp extends ApiRequestForm
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'mobile' => ['required', 'digits:11', 'exists:users,mobile'],
            'otp' => ['required', 'digits:6'],
            "password" => ['required', 'string', 'min:8' , 'confirmed'],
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
            "password.required" => "فیلد رمز عبور اجباری است",
            "password.string" => "فیلد رمز عبور باید رشته باشد",
            "password.min" => "فیلد رمز عبور باید حداقل 8 کاراکتر باشد",
            "password.confirmed" => "فیلد تایید رمز عبور با رمز عبور مطابقت ندارد",
        ];
    }
}
