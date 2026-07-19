<?php

namespace App\Support;

use App\Models\Currency;
use NumberFormatter;

class Money
{
    public static function currency(?string $code = null): Currency
    {
        if ($code !== null) {
            return Currency::query()->where('code', strtoupper($code))->first()
                ?? Currency::query()->where('code', 'USD')->first()
                ?? new Currency(['code' => 'USD', 'symbol' => '$', 'rate_from_usd' => 1]);
        }

        $code ??= request()->cookie('currency', 'USD');

        return Currency::enabled()->where('code', strtoupper($code))->first()
            ?? Currency::enabled()->where('code', 'USD')->first()
            ?? new Currency(['code' => 'USD', 'symbol' => '$', 'rate_from_usd' => 1]);
    }

    public static function format(int $usdCents, ?Currency $currency = null, ?string $locale = null): string
    {
        $currency ??= self::currency();
        $locale ??= app()->getLocale();
        $amount = ($usdCents / 100) * (float) $currency->rate_from_usd;
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($amount, $currency->code);
    }
}
