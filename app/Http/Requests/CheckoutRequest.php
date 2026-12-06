<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Support\CatalogData;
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
        return [
            'email' => ['required', 'email', 'max:191'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(\+63|0)9\d{9}$/'],
            'newsletter_opt_in' => ['sometimes', 'boolean'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_apt' => ['nullable', 'string', 'max:120'],
            'shipping_region' => ['required', 'string', Rule::in(array_keys(CatalogData::regions()))],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'regex:/^\d{4}$/'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'billing_same_as_shipping' => ['required', 'boolean'],
            'billing_address' => ['required_if:billing_same_as_shipping,false', 'nullable', 'string', 'max:255'],
            'billing_city' => ['required_if:billing_same_as_shipping,false', 'nullable', 'string', 'max:120'],
            'billing_postal_code' => ['required_if:billing_same_as_shipping,false', 'nullable', 'string', 'regex:/^\d{4}$/'],
            'discount_code' => ['nullable', 'string', 'max:40'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.perfume_id' => ['required', 'integer'],
            'items.*.size_label' => ['required', 'string', 'max:20'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Philippine mobile number (e.g. 09171234567).',
            'shipping_postal_code.regex' => 'Postal code must be 4 digits.',
            'billing_postal_code.regex' => 'Billing postal code must be 4 digits.',
        ];
    }
}
