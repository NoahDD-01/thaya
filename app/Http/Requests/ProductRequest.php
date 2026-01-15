<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required',
            'description' => 'required',
            'sub_category_id' => 'required',
            'image' => 'required|mimes:jpg,png,jpeg,gif,svg,webp',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Product title is required',
            'description.required' => 'Product description is required',
            'sub_category_id.required' => 'Product sub category is required',
            'image.required' => 'Product image is required',
            'image.mimes' => 'Product image must be a file of type: jpg, png, jpeg, gif, svg, webp.',
        ];
    }
}
