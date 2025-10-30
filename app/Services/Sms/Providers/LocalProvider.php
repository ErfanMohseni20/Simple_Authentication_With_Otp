<?php

namespace App\Services\Sms\Providers;

use App\Models\User;
use App\Services\Sms\SmsProviderInterface;

class LocalProvider implements SmsProviderInterface
{
    public function send(User $user, string $message): array
    {
        return [
            'status' => 1,
            'response' => 'local_environment',
        ];
    }
}
