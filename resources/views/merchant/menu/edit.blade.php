@extends('layouts.dashboard')

@section('title', 'Edit Menu - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Edit Menu Item</h1>
    <div class="header-info">
        <a href="{{ route('merchant.menu.index') }}" class="btn btn-secondary">← Back to Menu</a>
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

<div class="content-card">
    <form action="{{ route('merchant.menu.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Menu Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $menuItem->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $menuItem->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Price (Rp) *</label>
            <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $menuItem->price) }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            @if($menuItem->image)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset('storage/' . $menuItem->image) }}" alt="{{ $menuItem->name }}" style="max-width: 200px; border-radius: 8px;">
                    <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Current image. Upload a new one to replace.</p>
                </div>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <small style="color: #666;">Max 2MB, formats: JPG, PNG, GIF</small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menuItem->is_available) ? 'checked' : '' }}>
                Available for order
            </label>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $menuItem->is_bestseller) ? 'checked' : '' }}>
                Mark as Bestseller
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Update Menu Item</button>
            <a href="{{ route('merchant.menu.index') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>
@endsection
