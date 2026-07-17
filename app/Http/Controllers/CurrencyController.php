<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate(['currency' => ['required', 'string', 'size:3']]);
        $currency = Currency::enabled()->where('code', strtoupper($data['currency']))->firstOrFail();

        return back()->withCookie(cookie('currency', $currency->code, 60 * 24 * 365));
    }
}
