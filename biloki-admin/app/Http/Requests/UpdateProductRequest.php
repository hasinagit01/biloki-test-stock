<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'price'               => 'required|numeric|min:0',
            'quantity'            => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'category'            => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'               => 'Le nom du produit est obligatoire.',
            'price.required'              => 'Le prix est obligatoire.',
            'price.numeric'               => 'Le prix doit être un nombre.',
            'quantity.required'           => 'La quantité est obligatoire.',
            'quantity.integer'            => 'La quantité doit être un entier.',
            'low_stock_threshold.required'=> 'Le seuil d\'alerte est obligatoire.',
        ];
    }
}
