<?php

namespace App\Listeners\Auth;

use App\Events\Auth\OtpRequested;
use App\Enums\SmsOtpReason;
use App\Helpers\CustomMessageDesign;
use App\Services\Sms\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOtpForResetPassword
{
    public function __construct(private SmsService $smsService) {}

    public function handle(OtpRequested $event): void
    {
        if ($event->reason !== 'reset_password') {
            return;
        }

        $this->smsService->send(
            $event->user,
            (new CustomMessageDesign())->GetOtpCodeForResterPassword($event->otp, $event->user->mobile),
            SmsOtpReason::OTPFORRESETPASSWORD->value,
            $event->otp
        );
    }
}
