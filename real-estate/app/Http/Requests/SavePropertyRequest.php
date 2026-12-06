<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePropertyRequest extends FormRequest
{
    public const IMAGE_LIMIT_KB = 5120;

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'property_image' => [
                Rule::requiredIf($this->isMethod('post')),
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::IMAGE_LIMIT_KB,
                'dimensions:max_width=6000,max_height=6000',
            ],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'contact_number' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9 ()-]+$/', 'regex:/(?:\d\D*){7}/'],
        ];
    }

    public function messages(): array
    {
        return [
            'property_image.uploaded' => 'PHP could not receive this image. Try a smaller file or check the PHP upload limits.',
            'property_image.max' => 'The property image must be 5 MB or smaller.',
            'property_image.dimensions' => 'The image must be at most 6000 pixels wide and 6000 pixels high.',
        ];
    }
}
