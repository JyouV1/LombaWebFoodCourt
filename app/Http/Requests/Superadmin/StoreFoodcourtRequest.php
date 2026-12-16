<?php

namespace App\Http\Requests\Superadmin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodcourtRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'banner_image_original' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'banner_image_crop_zoom' => 'nullable|integer|between:100,300',
            'banner_image_crop_x' => 'nullable|numeric|between:0,100',
            'banner_image_crop_y' => 'nullable|numeric|between:0,100',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'total_tables' => 'nullable|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'owner_password' => 'required|string|min:8',
        ];
    }
}
