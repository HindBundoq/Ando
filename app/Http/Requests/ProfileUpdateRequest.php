<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        $personal = $this->user()->isPersonal();

        $rules = [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.]+$/', Rule::unique(User::class)->ignore($this->user()->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'bio' => ['nullable', 'string', 'max:300'],
            'cover' => [$personal ? 'nullable' : 'prohibited', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover' => [$personal ? 'sometimes' : 'prohibited', 'boolean'],
            'remove_avatar' => [$personal ? 'sometimes' : 'prohibited', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone' => [$personal ? 'nullable' : 'prohibited', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'governorate' => [$personal ? 'nullable' : 'prohibited', Rule::in(config('wishly.governorates'))],
            'address' => [$personal ? 'nullable' : 'prohibited', 'string', 'max:255'],
            'wishlist_visibility' => [$personal ? 'required' : 'prohibited', 'in:public,followers'],
        ];

        if ($personal && $this->has('settings_section')) {
            $sections = [
                'profile' => ['first_name', 'last_name', 'username', 'email', 'bio'],
                'avatar' => ['avatar', 'remove_avatar'],
                'cover' => ['cover', 'remove_cover'],
                'delivery' => ['phone', 'governorate', 'address'],
                'privacy' => ['wishlist_visibility'],
            ];
            $section = $this->input('settings_section');
            $rules = array_intersect_key($rules, array_flip(is_string($section) ? ($sections[$section] ?? []) : []));
            $rules['settings_section'] = ['required', 'string', Rule::in(array_keys($sections))];
            if ($section === 'privacy') $rules['occasion_reminders'] = ['sometimes', 'boolean'];
        }
        return $rules;
    }

    public function messages(): array
    {
        return ['username.regex' => __('Use lowercase letters, numbers, dots and underscores only.')];
    }
}
