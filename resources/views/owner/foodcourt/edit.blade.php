@extends('layouts.dashboard')

@section('title', 'Edit Food Court - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Restaurant.svg') }}" alt="Merchants" width="20" height="20">
    </span>
    <span>Merchants</span>
</a>
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/edit.svg') }}" alt="Settings" width="20" height="20">
    </span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Food Court</h1>
    <div class="header-actions">
        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline">← Back to Dashboard</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any() && ! $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']))
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 1.5rem;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Food Court Information</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('owner.foodcourt.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Food Court Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $foodcourt->name) }}" required>
            </div>

            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" id="location" name="location" value="{{ old('location', $foodcourt->location) }}" required>
                <small>e.g., Jakarta, Jogja, Surabaya</small>
            </div>

            <div class="form-group">
                <label for="address">Full Address</label>
                <textarea id="address" name="address" rows="4">{{ old('address', $foodcourt->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $foodcourt->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="banner_image">Food Court Photo</label>
                @include('partials.image-cropper', [
                    'cropperId' => 'bannerCropper',
                    'inputId' => 'banner_image',
                    'inputName' => 'banner_image',
                    'imageUrl' => $foodcourt->banner_image ? asset('storage/' . $foodcourt->banner_image) : null,
                    'alt' => $foodcourt->name . ' photo',
                    'aspect' => '4 / 3',
                    'maxWidth' => 1200,
                    'filePrefix' => 'foodcourt-crop',
                    'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                ])
                <small>Max 2MB, formats: JPG, PNG, GIF. The cropped photo is saved when you click Update Food Court.</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Food Court</button>
                <a href="{{ route('owner.dashboard') }}" class="btn btn-outline" style="flex: 1;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h2 class="card-title">Change Password</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('owner.account.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="@error('current_password') input-error @enderror">
            </div>

            <div class="form-group">
                <label for="new_password">New Password *</label>
                <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password" class="@error('new_password') input-error @enderror">
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password *</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" autocomplete="new-password" class="@error('new_password') input-error @enderror">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
