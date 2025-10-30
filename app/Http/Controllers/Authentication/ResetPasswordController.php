<?php

namespace App\Http\Controllers\Authentication;

use App\Http\ApiRequests\Auth\ResetPassword\RequestOtp;
use App\Http\ApiRequests\Auth\ResetPassword\VerfiyOtp;
use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\AuthResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function requestResetOtp(RequestOtp $request)
    {

        $result = $this->authService->requestOtp($request->mobile, 'reset_password');

        return response()->json($result);
    }

    public function verifyResetOtp(VerfiyOtp $request)
    {
        $additionalData = ['password' => $request->password];

        $result = $this->authService->verifyOtp($request->mobile, 'reset_password', $request->otp, $additionalData);

        return response()->json($result);
        // return response()->json(new AuthResource($result));
    }
}
