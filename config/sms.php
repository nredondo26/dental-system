<?php

return [
    'default' => env('SMS_DRIVER', 'log'),

    'drivers' => [
        'log' => [
            'channel' => env('SMS_LOG_CHANNEL', 'sms'),
        ],
        'twilio' => [
            'sid'   => env('SMS_TWILIO_SID'),
            'token' => env('SMS_TWILIO_TOKEN'),
            'from'  => env('SMS_TWILIO_FROM'),
        ],
    ],
];
