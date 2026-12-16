<?php

namespace App\Http\Requests\Merchant;

use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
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
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ];
    }

    protected function getRedirectUrl(): string
    {
        $id = $this->route('id');

        return $id
            ? route('merchant.menu.index', ['edit' => $id])
            : route('merchant.menu.index', ['create' => 1]);
    }
}
