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
                <label for="banner_image">Banner Image</label>
                @if($foodcourt->banner_image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="max-width: 100%; max-height: 300px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 0.5rem;">Current banner. Upload a new one to replace.</p>
                    </div>
                @endif
                <input type="file" id="banner_image" name="banner_image" accept="image/*">
                <small>Recommended size: 1200x400px. Max 2MB, formats: JPG, PNG, GIF</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Food Court</button>
                <a href="{{ route('owner.dashboard') }}" class="btn btn-outline" style="flex: 1;">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection