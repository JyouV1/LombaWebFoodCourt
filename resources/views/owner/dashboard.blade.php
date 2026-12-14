@extends('layouts.dashboard')

@section('title', 'Owner Dashboard - FoodCourt')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item active">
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
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/edit.svg') }}" alt="Settings" width="20" height="20">
    </span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ $foodcourt->name }}</h1>
    <div class="header-actions">
        <div class="user-info" style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
            <span class="user-name" style="font-weight: 600; color: var(--text-primary);">{{ Auth::user()->name }}</span>
            <span class="user-role" style="font-size: 12px; color: var(--text-muted);">Food Court Owner</span>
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
            <h3 class="stat-value">{{ $merchantsCount }}</h3>
            <p class="stat-label">Total Merchants</p>
        </div>
        <div class="stat-icon stat-icon-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3 class="stat-value">{{ $activeOrdersCount }}</h3>
            <p class="stat-label">Active Orders</p>
        </div>
        <div class="stat-icon stat-icon-info">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3 class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
            <p class="stat-label">Revenue Today</p>
        </div>
        <div class="stat-icon stat-icon-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Food Court Overview</h2>
        <a href="{{ route('owner.foodcourt.edit') }}" class="btn btn-primary">Edit Food Court</a>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Information</h3>
                <div style="color: var(--text-secondary); line-height: 2;">
                    <p><strong style="color: var(--text-primary);">Name:</strong> {{ $foodcourt->name }}</p>
                    <p><strong style="color: var(--text-primary);">Location:</strong> {{ $foodcourt->location }}</p>
                    @if($foodcourt->address)
                        <p><strong style="color: var(--text-primary);">Address:</strong> {{ $foodcourt->address }}</p>
                    @endif
                    <p><strong style="color: var(--text-primary);">Status:</strong> 
                        <span class="badge {{ $foodcourt->is_active ? 'badge-success' : 'badge-error' }}">
                            {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                </div>
            </div>

            <div>
                <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Banner Image</h3>
                @if($foodcourt->banner_image)
                    <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                @else
                    <div style="background: var(--bg-main); padding: 3rem; text-align: center; border-radius: var(--radius-lg); color: var(--text-muted); border: 1px solid var(--border-light);">
                        No banner image uploaded
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Merchants</h2>
        <a href="{{ route('owner.merchants.create') }}" class="btn btn-primary">+ Add Merchant</a>
    </div>
    <div class="card-body">
        @if($foodcourt->merchants->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
            @foreach($foodcourt->merchants as $merchant)
            <div style="background: var(--surface-white); border: 1px solid var(--border-light); border-radius: var(--radius-xl); padding: 1.5rem; transition: all var(--transition-base);" onmouseover="this.style.boxShadow='var(--shadow-lg)'; this.style.borderColor='#E0F4F9'" onmouseout="this.style.boxShadow='none'; this.style.borderColor='var(--border-light)'">
                <div style="width: 100%; height: 120px; background: var(--bg-main); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; overflow: hidden;">
                    @if($merchant->logo)
                        <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="width: 100%; height: 100%; object-fit: cover; object-position: {{ $merchant->logo_position ?? '50% 50%' }}; transform: translate({{ $merchant->logo_offset ?? '0% 0%' }}) scale({{ ($merchant->logo_zoom ?? 100) / 100 }}); border-radius: var(--radius-lg);">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--neutral-slate);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    @endif
                </div>
                <h3 style="color: var(--primary-dark); margin-bottom: 0.5rem; font-size: 16px;">{{ $merchant->name }}</h3>
                <span class="badge {{ $merchant->is_active ? 'badge-success' : 'badge-error' }}">
                    {{ $merchant->is_active ? 'Active' : 'Inactive' }}
                </span>
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <a href="{{ route('owner.merchants.edit', $merchant->id) }}" class="btn btn-primary btn-sm" style="flex: 1;">Edit</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted); padding: 2rem;">No merchants yet. <a href="{{ route('owner.merchants.create') }}" style="color: var(--primary-medium); font-weight: 600;">Add your first merchant</a></p>
        @endif
    </div>
</div>
@endsection