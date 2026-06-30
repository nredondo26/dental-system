<?php

namespace App\Providers;

use App\Services\SmsLogDriver;
use App\Services\SmsTwilioDriver;
use App\Services\SmsService;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsService::class, function ($app) {
            return match (config('sms.default')) {
                'twilio' => new SmsTwilioDriver,
                default => new SmsLogDriver,
            };
        });
    }
}
