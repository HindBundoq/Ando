<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGiftPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recipient' => ['required', 'string', 'max:100'],
            'gift_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'budget' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:9999999'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'user_occasion_id' => ['nullable', 'integer', Rule::exists('user_occasions', 'id')->where('user_id', $this->user()->id)],
        ];
    }
}
