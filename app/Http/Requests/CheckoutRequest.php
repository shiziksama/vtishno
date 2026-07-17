<?php

namespace App\Http\Requests;

use App\Support\Countries;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ukraine = $this->string('country_code')->upper()->toString() === 'UA';

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'country_code' => ['required', 'string', 'size:2', Rule::in(array_keys(Countries::options('en')))],
            'city' => ['required', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:150'],
            'postal_code' => [Rule::requiredIf(! $ukraine), 'nullable', 'string', 'max:30'],
            'address_line' => [Rule::requiredIf(! $ukraine), 'nullable', 'string', 'max:500'],
            'nova_poshta_location' => [Rule::requiredIf($ukraine), 'nullable', 'string', 'max:255'],
            'customer_comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['country_code' => strtoupper((string) $this->country_code)]);
    }
}
