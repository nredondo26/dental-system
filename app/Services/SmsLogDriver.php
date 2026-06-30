<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsLogDriver extends SmsService
{
    public function send(string $to, string $message): bool
    {
        Log::info("SMS to {$to}: {$message}");
        return true;
    }
}
