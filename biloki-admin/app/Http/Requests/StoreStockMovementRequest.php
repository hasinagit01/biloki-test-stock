<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Veuillez sélectionner un produit.',
            'product_id.exists'   => 'Ce produit n\'existe pas.',
            'type.required'       => 'Le type de mouvement est obligatoire.',
            'type.in'             => 'Le type doit être "entrée" ou "sortie".',
            'quantity.required'   => 'La quantité est obligatoire.',
            'quantity.min'        => 'La quantité doit être d\'au moins 1.',
        ];
    }
}
