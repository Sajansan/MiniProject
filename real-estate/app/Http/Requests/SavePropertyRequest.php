<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePropertyRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255', 'regex:/\S/'],
            'description' => ['required', 'string', 'min:5', 'max:5000', 'regex:/\S/'],
            'location' => ['required', 'string', 'min:2', 'max:255', 'regex:/\S/'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'contact_number' => ['required', 'string', 'min:7', 'max:25', 'regex:/^\+?[0-9 ()-]+$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_number.regex' => 'The contact number must contain 7 to 15 digits using only numbers, spaces, +, -, or parentheses.',
            'price.decimal' => 'The price may have at most 2 decimal places.',
        ];
    }
}
