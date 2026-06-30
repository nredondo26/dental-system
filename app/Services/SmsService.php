<?php

namespace App\Services;

abstract class SmsService
{
    abstract public function send(string $to, string $message): bool;
}
