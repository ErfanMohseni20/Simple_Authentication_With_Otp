<?php

namespace App\Services\Sms;

use App\Models\User;

interface SmsProviderInterface
{
    public function send(User $user, string $message): array ;
}
