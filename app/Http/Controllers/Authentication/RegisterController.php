<?php

namespace App\Http\Controllers\Authentication;

use App\Http\ApiRequests\Auth\Register\RequestOtp;
use App\Http\ApiRequests\Auth\Register\VerifyOtp;
use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function requestOtp(RequestOtp $request)
    {
        $result = $this->authService->requestOtp($request->mobile, 'register');

        return response()->json($result);
    }

    public function verifyOtp(VerifyOtp $request)
    {
        $additionalData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'password' => $request->password,
        ];

        $result = $this->authService->verifyOtp($request->mobile, 'register', $request->otp, $additionalData);

        return response()->json($result);
    }
}