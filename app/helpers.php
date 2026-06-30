<?php

use Illuminate\Support\Number;

if (!function_exists('currency_format')) {
    function currency_format(float $amount, ?string $currency = null): string
    {
        $currency ??= app()->has('clinic') ? app('clinic')->currency : 'MXN';
        $config = config("currencies.{$currency}");

        if (!$config) {
            return '$' . number_format($amount, 2);
        }

        try {
            return Number::currency($amount, $currency);
        } catch (\Exception) {
            return $config['symbol'] . number_format($amount, $config['decimals']);
        }
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol(?string $currency = null): string
    {
        $currency ??= app()->has('clinic') ? app('clinic')->currency : 'MXN';
        return config("currencies.{$currency}.symbol", '$');
    }
}
