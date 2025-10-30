<?php

namespace App\Http\ApiRequests\Auth\ResetPassword;

use App\ApiResponse\Request\ApiRequestForm;
class RequestOtp extends ApiRequestForm
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'mobile' => ['required', 'digits:11', 'exists:users,mobile'],
        ];
    }
    public function messages()
    {
        return [
            "mobile.required" => "فیلد شماره موبایل اجباری است",
            "mobile.digits" => "فیلد شماره موبایل باید 11 رقمی باشد",
            "mobile.exists" => "شماره موبایل باید در سامانه موجود باشد",
        ];
    }
}
