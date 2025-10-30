<?php

namespace App\Http\ApiRequests\Auth\Register;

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
            'mobile' => ['required', 'digits:11', 'unique:users,mobile'],
        ];
    }
    public function messages()
    {
        return [
            "mobile.required" => "فیلد شماره موبایل اجباری است",
            "mobile.digits" => "فیلد شماره موبایل باید 11 رقمی باشد",
            "mobile.unique" => "این شماره موبایل قبلا ثبت شده است",
        ];
    }
}
