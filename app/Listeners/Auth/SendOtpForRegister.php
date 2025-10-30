<?php

namespace App\Listeners\Auth;

use App\Enums\SmsOtpReason;
use App\Services\Sms\SmsService;
use App\Events\Auth\OtpRequested;
use App\Helpers\CustomMessageDesign;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOtpForRegister
{
    public function __construct(private SmsService $smsService) {}

    public function handle(OtpRequested $event): void
    {
        if ($event->reason !== 'register') {
            return;
        }

        $this->smsService->send(
            $event->user,
            (new CustomMessageDesign())->GetOtpCodeForRegister($event->otp , $event->user->mobile),
            SmsOtpReason::OTPFORREGISTER->value,
            $event->otp
        );
    }
}
