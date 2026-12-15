@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Edit Menu')
@section('page-title', 'Edit Menu')
@section('breadcrumb', 'Menu')

@section('content')
<div class="sa-page-head">
    <h2 class="sa-page-title">Edit Menu Item</h2>
    <div class="sa-actions">
        <a href="{{ route('merchant.menu.index') }}" class="sa-btn sa-btn-ghost">
            <img src="{{ asset('icons/Back-Button.svg') }}" alt="Back" width="17" height="17">
            Back to Menu
        </a>
    </div>
</div>

@if($errors->any())
<div class="sa-alert sa-alert-error" role="alert">
    <ul style="margin: 0; padding-left: 18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="sa-card">
    <div class="sa-card-body">
        <form action="{{ route('merchant.menu.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="sa-field">
                <label for="name">Menu Name <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name) }}" required class="sa-input" placeholder="e.g., Nasi Goreng" style="padding-left: 40px;">
                </div>
                @error('name')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-field">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="sa-textarea" placeholder="Describe the menu item...">{{ old('description', $menuItem->description) }}</textarea>
            </div>

            <div class="sa-form-grid">
                <div class="sa-field">
                    <label for="price">Price (Rp) <span style="color: var(--sa-danger);">*</span></label>
                    <div style="position: relative;">
                        <img src="{{ asset('icons/Income.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                        <input type="number" id="price" name="price" value="{{ old('price', $menuItem->price) }}" min="0" step="0.01" required class="sa-input" placeholder="0" style="padding-left: 40px;">
                    </div>
                    @error('price')
                        <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sa-field">
                    <label for="category">Category <span style="color: var(--sa-danger);">*</span></label>
                    <div style="position: relative;">
                        <img src="{{ asset('icons/Menu-List.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                        <select id="category" name="category" required class="sa-select" style="padding-left: 40px;">
                            <option value="makanan" {{ old('category', $menuItem->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="minuman" {{ old('category', $menuItem->category) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="snack" {{ old('category', $menuItem->category) == 'snack' ? 'selected' : '' }}>Snack</option>
                            <option value="dessert" {{ old('category', $menuItem->category) == 'dessert' ? 'selected' : '' }}>Dessert</option>
                        </select>
                    </div>
                    @error('category')
                        <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="sa-field">
                <label for="image">Menu Photo</label>
                @include('partials.image-cropper', [
                    'cropperId' => 'menuImageCropper',
                    'inputId' => 'image',
                    'inputName' => 'image',
                    'imageUrl' => ($menuItem->image_original ?: $menuItem->image) ? asset('storage/' . ($menuItem->image_original ?: $menuItem->image)) : null,
                    'alt' => $menuItem->name . ' image',
                    'aspect' => '1 / 1',
                    'maxWidth' => 1200,
                    'filePrefix' => 'menu-item',
                    'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                    'cropZoom' => $menuItem->image_crop_zoom ?? 100,
                    'cropX' => $menuItem->image_crop_x ?? 50,
                    'cropY' => $menuItem->image_crop_y ?? 50,
                ])
                <span class="sa-hint">Max 2MB, formats: JPG, PNG, GIF. The cropped photo is saved when you click Update Menu Item.</span>
            </div>

            <div class="sa-field">
                <label class="sa-checkbox-row" style="cursor: pointer;">
                    <input type="hidden" name="is_available" value="0">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menuItem->is_available) ? 'checked' : '' }} style="width: auto; margin-right: 8px;">
                    Available for order
                </label>
            </div>

            <div class="sa-field">
                <label class="sa-checkbox-row" style="cursor: pointer;">
                    <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $menuItem->is_bestseller) ? 'checked' : '' }} style="width: auto; margin-right: 8px;">
                    Mark as Bestseller
                </label>
            </div>

            <div class="sa-form-actions">
                <a href="{{ route('merchant.menu.index') }}" class="sa-btn sa-btn-secondary" style="flex: 1;">Cancel</a>
                <button type="submit" class="sa-btn sa-btn-primary" style="flex: 1;">
                    <img src="{{ asset('icons/Menu-List.svg') }}" alt="Update" width="17" height="17">
                    Update Menu Item
                </button>
            </div>
        </form>
    </div>
</div>
@endsection