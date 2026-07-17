<?php

namespace App\Support;

use App\Models\Currency;

class Money
{
    public static function currency(): Currency
    {
        $code = request()->cookie('currency', 'USD');

        return Currency::enabled()->where('code', $code)->first()
            ?? Currency::enabled()->where('code', 'USD')->first()
            ?? new Currency(['code' => 'USD', 'symbol' => '$', 'rate_from_usd' => 1]);
    }

    public static function format(int $usdCents, ?Currency $currency = null): string
    {
        $currency ??= self::currency();
        $amount = ($usdCents / 100) * (float) $currency->rate_from_usd;
        $decimals = $currency->code === 'UAH' ? 0 : 2;

        return $currency->symbol.number_format($amount, $decimals, '.', ' ');
    }
}
