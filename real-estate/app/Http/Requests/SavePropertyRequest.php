<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePropertyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'property_image' => [
                Rule::requiredIf($this->isMethod('post')),
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'contact_number' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9 ()-]+$/', 'regex:/(?:\d\D*){7}/'],
        ];
    }
}
