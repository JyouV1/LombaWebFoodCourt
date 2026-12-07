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
<div class="page-header">
    <h1 class="page-title">Account Settings</h1>
    <div class="header-actions">
        <div class="user-info" style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
            <span class="user-name" style="font-weight: 600; color: var(--text-primary);">{{ Auth::user()->name }}</span>
            <span class="user-role" style="font-size: 12px; color: var(--text-muted);">Merchant Manager</span>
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

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Profile Information</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('merchant.account.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <h3 style="color: var(--primary-dark); margin-bottom: 1rem; margin-top: 1rem;">User Information</h3>
            
            <div class="form-group">
                <label for="name">Your Name *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/></svg>
                    <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <hr style="margin: 2rem 0; border: none; border-top: 1px solid var(--border-light);">

            <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Restaurant Information</h3>

            <div class="form-group">
                <label for="merchant_name">Restaurant Name *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    <input type="text" id="merchant_name" name="merchant_name" value="{{ old('merchant_name', $merchant->name) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="merchant_description">Description</label>
                <textarea id="merchant_description" name="merchant_description" rows="4">{{ old('merchant_description', $merchant->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="merchant_logo">Restaurant Icon / Logo</label>
                @if($merchant->logo)
                    <div style="margin-bottom: 1rem; display: flex; align-items: center; gap: 1rem;">
                        <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="max-width: 120px; border-radius: 12px; box-shadow: var(--shadow-sm);">
                        <div>
                            <p style="color: var(--text-secondary); font-size: 13px;">Current icon. This will be shown to customers when they browse restaurants.</p>
                            <p style="color: var(--primary-medium); font-size: 12px; margin-top: 0.25rem;">Upload a new image to replace it.</p>
                        </div>
                    </div>
                @else
                    <p style="color: var(--text-secondary); font-size: 13px; margin-bottom: 0.5rem;">No icon uploaded yet. This will be shown to customers when they browse restaurants.</p>
                @endif
                <input type="file" id="merchant_logo" name="merchant_logo" accept="image/*,.svg">
                <small>Max 2MB. Formats: JPG, PNG, GIF, SVG. Recommended: square aspect ratio (1:1). This icon appears on the customer-facing restaurant page.</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Change Password</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('merchant.account.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="current_password" name="current_password" required style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="new_password">New Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="new_password" name="new_password" required minlength="8" style="padding-left: 44px;">
                </div>
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" style="padding-left: 44px;">
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-warning" style="flex: 1;">Update Password</button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%); border-color: var(--color-error);">
    <div class="card-header" style="border-color: var(--color-error);">
        <h2 class="card-title" style="color: var(--color-error);">Logout</h2>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">Click the button below to logout from your account.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Keluar</button>
        </form>
    </div>
</div>
@endsection