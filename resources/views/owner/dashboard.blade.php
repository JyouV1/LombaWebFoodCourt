@extends('layouts.dashboard')

@section('title', 'Owner Dashboard - Court Order')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item active">
    <span class="nav-icon">🏠</span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item">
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
    <h1 class="header-title">{{ $foodcourt->name }}</h1>
    <div class="header-info">
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Food Court Owner</div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $merchantsCount }}</h3>
            <p>Total Merchants</p>
        </div>
        <div class="stat-icon">🍽️</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $activeOrdersCount }}</h3>
            <p>Active Orders</p>
        </div>
        <div class="stat-icon">📦</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
            <p>Revenue Today</p>
        </div>
        <div class="stat-icon">💰</div>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Food Court Overview</h2>
        <a href="{{ route('owner.foodcourt.edit') }}" class="btn btn-primary">Edit Food Court</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Information</h3>
            <div style="color: #666; line-height: 2;">
                <p><strong>Name:</strong> {{ $foodcourt->name }}</p>
                <p><strong>Location:</strong> {{ $foodcourt->location }}</p>
                @if($foodcourt->address)
                    <p><strong>Address:</strong> {{ $foodcourt->address }}</p>
                @endif
                <p><strong>Status:</strong> 
                    <span class="badge {{ $foodcourt->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>
            </div>
        </div>

        <div>
            <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Banner Image</h3>
            @if($foodcourt->banner_image)
                <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="width: 100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            @else
                <div style="background: var(--color-light); padding: 3rem; text-align: center; border-radius: 12px; color: #666;">
                    No banner image uploaded
                </div>
            @endif
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Merchants</h2>
        <a href="{{ route('owner.merchants.create') }}" class="btn btn-primary">+ Add Merchant</a>
    </div>

    @if($foodcourt->merchants->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
        @foreach($foodcourt->merchants as $merchant)
        <div style="background: var(--color-light); padding: 1.5rem; border-radius: 12px;">
            <div style="width: 100%; height: 120px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 3rem;">
                @if($merchant->logo)
                    <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                @else
                    🍽️
                @endif
            </div>
            <h3 style="color: var(--color-primary); margin-bottom: 0.5rem;">{{ $merchant->name }}</h3>
            <span class="badge {{ $merchant->is_active ? 'badge-success' : 'badge-danger' }}">
                {{ $merchant->is_active ? 'Active' : 'Inactive' }}
            </span>
            <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                <a href="{{ route('owner.merchants.edit', $merchant->id) }}" class="btn btn-primary btn-sm" style="flex: 1;">Edit</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="text-align: center; color: #666; padding: 2rem;">No merchants yet. <a href="{{ route('owner.merchants.create') }}">Add your first merchant</a></p>
    @endif
</div>
@endsection
