<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:255']]);
        NewsletterSubscriber::firstOrCreate(['email' => strtolower($data['email'])], ['locale' => app()->getLocale()]);

        return response()->json(['message' => __('store.subscribed')]);
    }
}
