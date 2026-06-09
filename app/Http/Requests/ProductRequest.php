<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:255',

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')
                    ->ignore($product)
            ],

            'description' => 'required|string',

            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')
                    ->ignore($product)
            ],

            'brand' => 'nullable|string|max:255',

            'price' => 'required|numeric|min:0',

            'sale_price' => 'nullable|numeric|min:0',

            'stock' => 'required|integer|min:0',

            'thumbnail' => 'nullable|string',

            'featured' => 'required|boolean',

            'status' => 'required|boolean',
        ];
    }
}
