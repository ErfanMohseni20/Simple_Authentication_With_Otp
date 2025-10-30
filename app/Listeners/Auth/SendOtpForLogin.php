<?php

namespace App\Listeners\Auth;

use App\Events\Auth\OtpRequested;
use App\Enums\SmsOtpReason;
use App\Helpers\CustomMessageDesign;
use App\Services\Sms\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOtpForLogin
{
    public function __construct(private SmsService $smsService) {}

    public function handle(OtpRequested $event): void
    {
        if ($event->reason !== 'login') {
            return;
        }

        $this->smsService->send(
            $event->user,
            (new CustomMessageDesign())->GetOtpCodeForLogin($event->otp, $event->user->mobile), // اضافه کن به helper
            SmsOtpReason::OTPFORLOGIN->value, // اضافه کن به enum
            $event->otp
        );
    }
}