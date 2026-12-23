<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GiftFinderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'find' => ['nullable', 'in:1'],
            'occasion' => ['nullable', 'string', Rule::exists('occasions', 'slug')->where('is_active', true)],
            'category' => ['nullable', 'string', Rule::exists('categories', 'slug')->where('is_active', true)],
            'max' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'q' => ['nullable', 'string', 'max:80'],
        ];
    }
}
