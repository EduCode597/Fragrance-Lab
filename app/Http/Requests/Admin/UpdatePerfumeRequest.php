<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\StorefrontController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePerfumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $product = $this->route('perfume');

        return [
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('products', 'name')->ignore($product?->id),
            ],
            'gender' => ['required', 'string', Rule::in(array_keys(StorefrontController::AUDIENCES))],
            'inspired_by' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_best_seller' => ['sometimes', 'boolean'],
            'is_new_arrival' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'scent_note_ids' => ['required', 'array', 'min:1'],
            'scent_note_ids.*' => ['integer', 'exists:scent_notes,id'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size_label' => ['required', 'string', Rule::in(['10ml', '30ml', '50ml', '100ml']), 'distinct'],
            'variants.*.price' => ['required', 'numeric', 'min:1', 'max:999999'],
            'variants.*.unit_cost' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'variants.*.stock_qty' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'file', 'mimes:webp,jpg,jpeg,png', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }
}
