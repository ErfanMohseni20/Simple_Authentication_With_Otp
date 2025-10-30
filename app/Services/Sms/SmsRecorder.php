<?php

namespace App\Services\Sms;

use App\Models\OtpSms;
use App\Models\User;
use App\Repositories\OtpSmsRepository;

class SmsRecorder
{
    public function __construct(private OtpSmsRepository $otpSmsRepository) {}

    public function create(User $user, string $content, string $reason, int $otpcode): OtpSms
    {
        return $this->otpSmsRepository->create([
            'mobile' => $user->mobile,
            'otp_code' => $otpcode,
            'text' => $content,
            'reason' => $reason,
            'status' => 0,
        ]);
    }

    public function updateStatus(OtpSms $sms, int $status, string $providerResponse): void
    {
        $this->otpSmsRepository->update($sms, [
            'status' => $status,
            'provider_response' => $providerResponse,
        ]);
    }
}