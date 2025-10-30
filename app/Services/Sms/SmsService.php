<?php

namespace App\Services\Sms;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class SmsService
{
    public function __construct(
        private SmsRecorder $recorder,
        private SmsProviderInterface $provider
    ) {}

    public function send(User $user, string $content, string $reason = 'default' , int $otpcode)
    {
        $cacheKey = "send_sms_cache_{$user->mobile}";
        if (Cache::has($cacheKey)) {
            $sms = $this->recorder->create($user, $content, $reason , $otpcode);
            $sms->update(['status' => 2, 'provider_response' => 'too_many_requests']);
            return $sms;

        }

        Cache::put($cacheKey, 1, now()->addMinutes(2));

        $sms = $this->recorder->create($user, $content, $reason , $otpcode);

        $result = $this->provider->send($user, $content);

        $this->recorder->updateStatus($sms, $result['status'], $result['response']);

        return $sms;
    }
}
