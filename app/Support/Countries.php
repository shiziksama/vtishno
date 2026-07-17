<?php

namespace App\Support;

use ResourceBundle;

class Countries
{
    public static function options(string $locale = 'en'): array
    {
        $bundle = ResourceBundle::create($locale, 'ICUDATA-region');
        $countries = $bundle?->get('Countries');
        $options = [];

        if ($countries) {
            foreach ($countries as $code => $name) {
                if (is_string($code) && strlen($code) === 2 && ctype_alpha($code)) {
                    $options[strtoupper($code)] = (string) $name;
                }
            }
        }

        asort($options, SORT_NATURAL | SORT_FLAG_CASE);

        return $options;
    }

    public static function name(string $code, string $locale = 'en'): string
    {
        return self::options($locale)[strtoupper($code)] ?? strtoupper($code);
    }
}
