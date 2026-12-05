@extends('layouts.dashboard')

@section('title', 'Account Settings - Merchant Dashboard')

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
<a href="{{ route('merchant.menu.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Account Settings</h1>
    <div class="header-info">
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Merchant Manager</div>
        </div>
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
        <h2 class="card-title">Profile Information</h2>
    </div>

    <form action="{{ route('merchant.account.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <h3 style="color: var(--color-primary); margin-bottom: 1rem; margin-top: 1rem;">User Information</h3>
        
        <div class="form-group">
            <label for="name">Your Name *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/User-Account.svg') }}" alt="User" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required style="padding-left: 44px;">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/Email.svg') }}" alt="Email" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required style="padding-left: 44px;">
            </div>
        </div>

        <hr style="margin: 2rem 0; border: none; border-top: 2px solid var(--color-light);">

        <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Restaurant Information</h3>

        <div class="form-group">
            <label for="merchant_name">Restaurant Name *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/Restaurant.svg') }}" alt="Restaurant" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="text" id="merchant_name" name="merchant_name" class="form-control" value="{{ old('merchant_name', $merchant->name) }}" required style="padding-left: 44px;">
            </div>
        </div>

        <div class="form-group">
            <label for="merchant_description">Description</label>
            <textarea id="merchant_description" name="merchant_description" class="form-control">{{ old('merchant_description', $merchant->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="merchant_logo">Restaurant Icon / Logo</label>
            @if($merchant->logo)
                <div style="margin-bottom: 1rem; display: flex; align-items: center; gap: 1rem;">
                    <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="max-width: 120px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div>
                        <p style="color: #666; font-size: 0.9rem;">Current icon. This will be shown to customers when they browse restaurants.</p>
                        <p style="color: var(--color-primary); font-size: 0.85rem; margin-top: 0.25rem;">Upload a new image to replace it.</p>
                    </div>
                </div>
            @else
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">No icon uploaded yet. This will be shown to customers when they browse restaurants.</p>
            @endif
            <input type="file" id="merchant_logo" name="merchant_logo" class="form-control" accept="image/*,.svg">
            <small style="color: #666;">Max 2MB. Formats: JPG, PNG, GIF, SVG. Recommended: square aspect ratio (1:1). This icon appears on the customer-facing restaurant page.</small>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Save Changes</button>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Change Password</h2>
    </div>

    <form action="{{ route('merchant.account.password') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="current_password">Current Password *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/Password.svg') }}" alt="Password" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="password" id="current_password" name="current_password" class="form-control" required style="padding-left: 44px;">
            </div>
        </div>

        <div class="form-group">
            <label for="new_password">New Password *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/Password.svg') }}" alt="New Password" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8" style="padding-left: 44px;">
            </div>
            <small style="color: #666;">Minimum 8 characters</small>
        </div>

        <div class="form-group">
            <label for="new_password_confirmation">Confirm New Password *</label>
            <div style="position: relative;">
                <img src="{{ asset('icons/Password.svg') }}" alt="Confirm Password" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--color-text-muted);">
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required minlength="8" style="padding-left: 44px;">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-warning" style="flex: 1;">Update Password</button>
        </div>
    </form>
</div>

<div class="content-card" style="background: linear-gradient(135deg, #fee 0%, #fdd 100%); border: 2px solid var(--color-danger);">
    <div class="card-header" style="border-color: var(--color-danger);">
        <h2 class="card-title" style="color: var(--color-danger);">Logout</h2>
    </div>

    <p style="margin-bottom: 1.5rem; color: #666;">Click the button below to logout from your account.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">🚪 Logout</button>
    </form>
</div>
@endsection