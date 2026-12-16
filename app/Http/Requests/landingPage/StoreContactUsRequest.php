<?php

namespace App\Http\Requests\landingPage;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactUsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => ['required', 'string', 'max: 70', 'min: 5'],
            "email" => ['required', 'string', 'max: 100', 'min: 5'],
            "mobile" => ['required', 'string', 'max: 10', 'min: 10'],
            "message" => ['required', 'string', 'max: 100', 'min: 5']
        ];
    }
}
