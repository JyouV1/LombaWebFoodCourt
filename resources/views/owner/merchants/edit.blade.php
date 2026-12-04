@extends('layouts.dashboard')

@section('title', 'Edit Merchant - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">🏠</span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item active">
    <span class="nav-icon">🍽️</span>
    <span>Merchants</span>
</a>
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item">
    <span class="nav-icon">⚙️</span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Edit Merchant</h1>
    <div class="header-info">
        <a href="{{ route('owner.merchants.index') }}" class="btn btn-secondary">← Back to Merchants</a>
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
    <div class="card-header">
        <h2 class="card-title">Merchant Information</h2>
    </div>

    <form action="{{ route('owner.merchants.update', $merchant->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Restaurant Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $merchant->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $merchant->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="logo">Logo</label>
            @if($merchant->logo)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="max-width: 200px; border-radius: 8px;">
                    <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Current logo. Upload a new one to replace.</p>
                </div>
            @endif
            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
            <small style="color: #666;">Max 2MB, formats: JPG, PNG, GIF</small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $merchant->is_active) ? 'checked' : '' }}>
                Active (Visible to customers)
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Update Merchant</button>
            <a href="{{ route('owner.merchants.index') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>

@if($merchant->users->count() > 0)
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Merchant Users</h2>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($merchant->users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
