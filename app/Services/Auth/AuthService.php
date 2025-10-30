<?php

namespace App\Services\Auth;
use App\Enums\SmsOtpReason;
use App\Events\Auth\OtpRequested;
use App\Http\Resources\Auth\AuthResource;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function requestOtp(string $mobile, string $reason): array
    {
        $user = $this->userRepository->findByMobile($mobile);

        if ($reason === 'register' && $user) {
            return ['error' => 'کاربری قبلا با این شماره موبایل ثبت نام کرده است'];
        }

        if ($reason !== 'register' && !$user) {
            return ['error' => 'کاربری با این شماره موبایل یافت نشد'];
        }

        if (!$user) {
            $user = new User(['mobile' => $mobile]);
        }

        $otp = rand(100000, 999999);
        $cacheKey = "otp_{$mobile}_{$reason}";
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        OtpRequested::dispatch($user, $reason, $otp);

        return ['success' => true, 'message' => 'کد ارسال شد '];
    }

    public function verifyOtp(string $mobile, string $reason, int $otp, array $additionalData = []): array
    {
        $cacheKey = "otp_{$mobile}_{$reason}";
        $storedOtp = Cache::get($cacheKey);

        if ($storedOtp !== $otp) {
            return ['error' => 'کد تایید نامعتبر'];
        }

        Cache::forget($cacheKey);

        $user = $this->userRepository->findByMobile($mobile);

        if ($reason === 'register') {
            if ($user) {
                return ['error' => 'کاربری با شماره موبایل قبلا ثبت نام کرده است'];
            }
            $userData = array_merge($additionalData, ['mobile' => $mobile]);
            $user = $this->userRepository->create($userData);
        } elseif ($reason === 'login' || $reason === 'reset_password') {
            if (!$user) {
                return ['error' => 'کاربری پیدا نشد'];
            }
            if ($reason === 'reset_password') {
                $this->userRepository->update($user, ['password' => $additionalData['password'] ?? '']);
            }
        }

        $token = $user->createToken('api-token')->plainTextToken;
        $user->setAttribute('token', $token);
        return (new AuthResource($user))->toArray(request());
    }
}