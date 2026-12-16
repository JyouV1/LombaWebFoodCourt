<?php

namespace App\Http\Requests\Merchant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'merchant_name' => 'required|string|max:255',
            'merchant_description' => 'nullable|string',
            'merchant_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'logo_position' => ['nullable', 'regex:/^\d{1,3}% \d{1,3}%$/'],
            'logo_zoom' => ['nullable', 'integer', 'between:100,300'],
            'logo_offset' => ['nullable', 'regex:/^-?\d{1,3}% -?\d{1,3}%$/'],
            'location' => 'nullable|string|max:255',
            'booth_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'is_active' => 'boolean',
        ];
    }
}
