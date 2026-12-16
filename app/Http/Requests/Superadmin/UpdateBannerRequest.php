<?php

namespace App\Http\Requests\Superadmin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}
