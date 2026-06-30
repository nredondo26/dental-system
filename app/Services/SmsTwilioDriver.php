<?php

namespace App\Services;

use Twilio\Rest\Client;

class SmsTwilioDriver extends SmsService
{
    protected Client $client;
    protected string $from;

    public function __construct()
    {
        $this->client = new Client(
            config('sms.drivers.twilio.sid'),
            config('sms.drivers.twilio.token')
        );
        $this->from = config('sms.drivers.twilio.from');
    }

    public function send(string $to, string $message): bool
    {
        $this->client->messages->create($to, [
            'from' => $this->from,
            'body' => $message,
        ]);
        return true;
    }
}
