@extends('layouts.dashboard')

@section('title', 'Edit Food Court - Superadmin')

@section('sidebar-icon')
    <img src="{{ asset('icons/Administrator.svg') }}" alt="Admin" width="20" height="20">
@endsection

@section('sidebar-nav')
<a href="{{ route('superadmin.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('superadmin.foodcourts.index') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Food-Court.svg') }}" alt="Foodcourts" width="20" height="20" style="filter: brightness(0) invert(1);">
    </span>
    <span>Foodcourts</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Edit Food Court</h1>
    <div class="header-info">
        <a href="{{ route('superadmin.foodcourts.index') }}" class="btn btn-secondary">← Back to Food Courts</a>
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

    <div class="card-body">
        @if($foodcourt->banner_image)
            <div style="margin-bottom: 1.5rem;">
                <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="max-width: 100%; max-height: 240px; border-radius: 12px;">
            </div>
        @endif

        <div class="form-row">
            <div class="form-group">
                <label>Food Court Name</label>
                <p style="margin: 0; font-weight: 600;">{{ $foodcourt->name }}</p>
            </div>

            <div class="form-group">
                <label>Location</label>
                <p style="margin: 0;">{{ $foodcourt->location }}</p>
            </div>
        </div>

        <div class="form-group">
            <label>Full Address</label>
            <p style="margin: 0;">{{ $foodcourt->address ?: '-' }}</p>
        </div>

        <div class="form-group">
            <label>Description</label>
            <p style="margin: 0;">{{ $foodcourt->description ?: '-' }}</p>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label>Status</label>
            <span class="badge {{ $foodcourt->is_active ? 'badge-success' : 'badge-danger' }}">
                {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <p style="color: #666; font-size: 0.9rem; margin: 1.5rem 0 0;">
            Food court information is managed by the food court owner and can no longer be edited here.
        </p>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Account Credentials</h2>
    </div>

    <form action="{{ route('superadmin.foodcourts.update', $foodcourt->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h3 style="color: var(--color-primary); margin-bottom: 0.5rem;">Food Court Account</h3>
        <p style="color: #666; margin-bottom: 1.5rem;">Update the login email and password for the food court account. Leave the password blank to keep the current one.</p>

        @forelse($foodcourt->owners as $owner)
        <div style="padding: 1.25rem; margin-bottom: 1rem; background: var(--color-bg-tertiary); border-radius: var(--radius-lg);">
            <p style="margin: 0 0 1rem; font-weight: 600;">{{ $owner->name }}</p>

            <div class="form-group">
                <label for="owner-{{ $owner->id }}-email">Email *</label>
                <input type="email" id="owner-{{ $owner->id }}-email" name="owners[{{ $owner->id }}][email]" class="form-control" value="{{ old("owners.{$owner->id}.email", $owner->email) }}" required>
                @error("owners.{$owner->id}.email")
                    <small style="color: var(--color-error);">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="owner-{{ $owner->id }}-password">New Password</label>
                <input type="password" id="owner-{{ $owner->id }}-password" name="owners[{{ $owner->id }}][password]" class="form-control" minlength="8" autocomplete="new-password">
                <small style="color: #666;">Leave blank to keep the current password. Minimum 8 characters.</small>
                @error("owners.{$owner->id}.password")
                    <small style="color: var(--color-error);">{{ $message }}</small>
                @enderror
            </div>
        </div>
        @empty
            <p style="color: #666;">No food court account found.</p>
        @endforelse

        <hr style="margin: 2rem 0; border: none; border-top: 2px solid var(--color-light);">

        <h3 style="color: var(--color-primary); margin-bottom: 0.5rem;">Restaurant Accounts</h3>
        <p style="color: #666; margin-bottom: 1.5rem;">Update the login email and password for each restaurant sub user. Leave the password blank to keep the current one.</p>

        @if($foodcourt->merchants->count() > 0)
            @foreach($foodcourt->merchants as $merchant)
            <div style="padding: 1.25rem; margin-bottom: 1rem; background: var(--color-bg-tertiary); border-radius: var(--radius-lg);">
                <p style="margin: 0 0 1rem; font-weight: 600;">{{ $merchant->name }}</p>

                @forelse($merchant->users as $user)
                <div style="padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--color-border-light);">
                    <p style="margin: 0 0 0.75rem; color: var(--color-text-secondary);">{{ $user->name }}</p>

                    <div class="form-group">
                        <label for="merchant-user-{{ $user->id }}-email">Email *</label>
                        <input type="email" id="merchant-user-{{ $user->id }}-email" name="merchant_users[{{ $user->id }}][email]" class="form-control" value="{{ old("merchant_users.{$user->id}.email", $user->email) }}" required>
                        @error("merchant_users.{$user->id}.email")
                            <small style="color: var(--color-error);">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="merchant-user-{{ $user->id }}-password">New Password</label>
                        <input type="password" id="merchant-user-{{ $user->id }}-password" name="merchant_users[{{ $user->id }}][password]" class="form-control" minlength="8" autocomplete="new-password">
                        <small style="color: #666;">Leave blank to keep the current password. Minimum 8 characters.</small>
                        @error("merchant_users.{$user->id}.password")
                            <small style="color: var(--color-error);">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                @empty
                    <p style="margin: 0; color: #666;">No sub user account for this restaurant.</p>
                @endforelse
            </div>
            @endforeach
        @else
            <p style="color: #666;">No restaurants registered in this food court yet.</p>
        @endif

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Update Accounts</button>
            <a href="{{ route('superadmin.foodcourts.index') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>
@endsection
