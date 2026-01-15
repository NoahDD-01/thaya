<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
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
            // 'photo' => 'required|image|mimes:jpeg,png,jpg,webp',
            'title' => 'required',
            'description' => 'required',
            'images.*' => 'mimes:png,jpg,jpeg,webp',
        ];
    }
}
