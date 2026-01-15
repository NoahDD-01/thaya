<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'sub_category_id' => 'required',
            'image' => 'required|mimes:jpg,png,jpeg,gif,svg,webp',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required',
            'sub_category_id.required' => 'Sub Category is required',
            'image.required' => 'Image is required',
            'image.mime' => 'Image must be a file of type: jpg, png, jpeg, gif, svg, webp.',
        ];
    }
}
