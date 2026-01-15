<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAboutUsRequest extends FormRequest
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
            'what_we_are' => 'required|string',
            'management' => 'required|string',
            'philosophy' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'objective' => 'required|string',
        ];
    }
}
