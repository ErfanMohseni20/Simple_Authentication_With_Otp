<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function requestOtp(Request $request)
    {
        $validated = $request->validate(['mobile' => 'required|string|size:11|exists:users,mobile']);

        $result = $this->authService->requestOtp($validated['mobile'], 'login');

        return response()->json($result);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'mobile' => 'required|string|size:11',
            'otp' => 'required|integer|digits:6',
        ]);

        $result = $this->authService->verifyOtp($validated['mobile'], 'login', $validated['otp']);

        return response()->json($result);
    }
}