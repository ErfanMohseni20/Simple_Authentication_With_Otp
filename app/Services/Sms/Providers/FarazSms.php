<?php 

namespace App\Services\Sms\Providers;

use App\Models\User;
use App\Services\Sms\SmsProviderInterface;
use Http;
class FarazSms implements SmsProviderInterface {
    private string $username;
    private string $password;
    private string $fromNumber;
    private string $baseUrl;

    public function __construct()
    {
        $this->username   = config('services.sms.username');
        $this->password   = config('services.sms.password');
        $this->fromNumber = config('services.sms.from');
        $this->baseUrl    = config('services.sms.base_url'); 
    }
    public function send(User $user, $message): array {
        $response = Http::asForm()->post($this->baseUrl, [
            'op'    => 'send',
           'uname'   => $this->username,
           'pass'    => $this->password,
           'message' => $message,
           'from'    => $this->fromNumber,
           'to'      => json_encode([$user->mobile]),
        ]);
        if($response->successful()) {
            return [
                "status" => 1 , 
                "response" => $response->body(),
            ];
        }
        return [
            "status"=> 2,
            "response"=> $response->body(),
        ];
    }
}