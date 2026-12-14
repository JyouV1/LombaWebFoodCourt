@extends('layouts.dashboard')

@section('title', 'Add New Menu - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item active">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Add New Menu Item</h1>
    <div class="header-actions">
        <a href="{{ route('merchant.menu.index') }}" class="btn btn-outline">← Back to Menu</a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 1.5rem;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('merchant.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Menu Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price (Rp) *</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="makanan" {{ old('category') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman" {{ old('category') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="snack" {{ old('category') == 'snack' ? 'selected' : '' }}>Snack</option>
                        <option value="dessert" {{ old('category') == 'dessert' ? 'selected' : '' }}>Dessert</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                @include('partials.image-cropper', [
                    'cropperId' => 'menuImageCropper',
                    'inputId' => 'image',
                    'inputName' => 'image',
                    'imageUrl' => null,
                    'alt' => 'Menu item image',
                    'aspect' => '1 / 1',
                    'maxWidth' => 1200,
                    'filePrefix' => 'menu-item',
                    'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                ])
                <small>Max 2MB, formats: JPG, PNG, GIF. The cropped photo is saved when you create the menu item.</small>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }} style="width: auto; margin-right: 8px;">
                    Available for order
                </label>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller') ? 'checked' : '' }} style="width: auto; margin-right: 8px;">
                    Mark as Bestseller
                </label>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Create Menu Item</button>
                <a href="{{ route('merchant.menu.index') }}" class="btn btn-outline" style="flex: 1;">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection