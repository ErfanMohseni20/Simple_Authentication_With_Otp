<?php

namespace App\Http\ApiRequests\Auth\Register;

use App\ApiResponse\Request\ApiRequestForm;
class VerifyOtp extends ApiRequestForm
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            "otp" => ['required' , 'integer' , 'digits:6'],            
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'mobile' => ['required', 'digits:11', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }
    public function messages() {
        return [
            "otp.required" => "فیلد کد تایید اجباری است",
            "otp.integer" => "فیلد کد تایید باید عددی باشد",
            "otp.digits" => "فیلد کد تایید باید 6 رقمی باشد",
            "first_name.required" => "فیلد نام اجباری است",
            "first_name.string" => "فیلد نام باید رشته باشد",
            "first_name.max" => "فیلد نام نباید بیشتر از 50 کاراکتر باشد",
            "last_name.required" => "فیلد نام خانوادگی اجباری است",
            "last_name.string" => "فیلد نام خانوادگی باید رشته باشد",
            "last_name.max" => "فیلد نام خانوادگی نباید بیشتر از 50 کاراکتر باشد",
            "mobile.required" => "فیلد شماره موبایل اجباری است",
            "mobile.digits" => "فیلد شماره موبایل باید 11 رقمی باشد",
            "mobile.unique" => "این شماره موبایل قبلا ثبت شده است",
            "password.required" => "فیلد رمز عبور اجباری است",
            "password.string" => "فیلد رمز عبور باید رشته باشد",
            "password.min" => "فیلد رمز عبور نباید کمتر از 6 کاراکتر باشد",
            "password.confirmed" => "تاییدیه رمز عبور مطابقت ندارد",
        ];
    }
}
