<?php

namespace App\Http\Requests\Admin;

use App\Models\Order;
use App\Support\CatalogData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(array_keys(Order::STATUSES))],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_apt' => ['nullable', 'string', 'max:120'],
            'shipping_region' => ['required', 'string', Rule::in(array_keys(CatalogData::regions()))],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'regex:/^\d{4}$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
