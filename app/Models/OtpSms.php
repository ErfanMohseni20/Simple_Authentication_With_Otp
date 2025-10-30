<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpSms extends Model
{
    protected $fillable = [
        'mobile',
        'otp_code',
        'text',
        'status',
        'reason',
        'provider_response',
    ];
}
