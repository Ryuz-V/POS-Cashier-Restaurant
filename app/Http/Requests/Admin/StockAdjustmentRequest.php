<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'type' => ['required', 'in:in,out,adjustment,waste'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'cost_per_unit' => ['nullable', 'numeric', 'min:0'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'ingredient_id.required' => 'Ingredient is required.',
            'type.required' => 'Stock movement type is required.',
            'quantity.required' => 'Stock quantity is required.',
            'quantity.min' => 'Stock quantity must be greater than 0.',
        ];
    }
}
