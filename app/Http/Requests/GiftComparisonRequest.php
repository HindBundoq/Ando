<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GiftComparisonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'products' => ['sometimes', 'array', 'max:4'],
            'products.*' => ['required', 'integer', 'min:1', 'distinct'],
            'q' => ['nullable', 'string', 'max:80'],
        ];
    }
}
