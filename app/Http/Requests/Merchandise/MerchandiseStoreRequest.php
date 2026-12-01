<?php

namespace App\Http\Requests\Merchandise;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MerchandiseStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
            ],

            'price_in_cents' => [
                'required',
                'numeric',
                'min:500',
            ],

            'stock_quantity' => [
                'required',
                'integer',
                'min:1.00'
            ],
        ];
    }
}