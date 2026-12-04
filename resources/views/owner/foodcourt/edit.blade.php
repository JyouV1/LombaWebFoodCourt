@extends('layouts.dashboard')

@section('title', 'Edit Food Court - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">🏠</span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item">
    <span class="nav-icon">🍽️</span>
    <span>Merchants</span>
</a>
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item active">
    <span class="nav-icon">⚙️</span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Edit Food Court</h1>
    <div class="header-info">
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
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

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Food Court Information</h2>
    </div>

    <form action="{{ route('owner.foodcourt.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Food Court Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $foodcourt->name) }}" required>
        </div>

        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $foodcourt->location) }}" required>
            <small style="color: #666;">e.g., Jakarta, Jogja, Surabaya</small>
        </div>

        <div class="form-group">
            <label for="address">Full Address</label>
            <textarea id="address" name="address" class="form-control">{{ old('address', $foodcourt->address) }}</textarea>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $foodcourt->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="banner_image">Banner Image</label>
            @if($foodcourt->banner_image)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="max-width: 100%; max-height: 300px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Current banner. Upload a new one to replace.</p>
                </div>
            @endif
            <input type="file" id="banner_image" name="banner_image" class="form-control" accept="image/*">
            <small style="color: #666;">Recommended size: 1200x400px. Max 2MB, formats: JPG, PNG, GIF</small>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Update Food Court</button>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>
@endsection
