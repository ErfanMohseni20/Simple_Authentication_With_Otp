<?php

namespace App\Events\Auth;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class OtpRequested
{
    use Dispatchable, SerializesModels;

    public User $user;
    public string $reason;
    public int $otp;

    public function __construct(User $user, string $reason, int $otp)
    {
        $this->user = $user;
        $this->reason = $reason;
        $this->otp = $otp;
    }
    
}
