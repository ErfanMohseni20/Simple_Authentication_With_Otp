<?php

namespace App\Repositories;

use App\Models\OtpSms;

class OtpSmsRepository
{
    public function create(array $data): OtpSms
    {
        return OtpSms::create($data);
    }

    public function update(OtpSms $otpSms, array $data): bool
    {
        return $otpSms->update($data);
    }
}