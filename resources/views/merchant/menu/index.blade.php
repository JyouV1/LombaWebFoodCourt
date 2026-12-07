@extends('layouts.dashboard')

@section('title', 'Menu Management - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item active">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Menu Management</h1>
    <div class="header-actions">
        <a href="{{ route('merchant.menu.create') }}" class="btn btn-primary">+ Add New Menu</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Menu Items</h2>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($menuItems->count() > 0)
        <div class="menu-grid" style="padding: 24px;">
            @foreach($menuItems as $item)
            <div class="menu-card-admin">
                <div class="menu-card-image">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--neutral-slate);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5 -5L5 21"/></svg>
                    @endif
                    
                    @if($item->is_bestseller)
                        <span class="badge badge-warning" style="position: absolute; top: 12px; right: 12px;">★ Terlaris</span>
                    @endif
                </div>
                
                <div class="menu-card-content">
                    <div class="menu-card-header">
                        <div class="menu-card-title">{{ $item->name }}</div>
                        <span class="menu-card-category category-{{ strtolower($item->category ?? 'makanan') }}">
                            {{ ucfirst($item->category ?? 'makanan') }}
                        </span>
                    </div>
                    
                    @if($item->description)
                        <p class="menu-card-desc">{{ $item->description }}</p>
                    @endif
                    
                    <div class="menu-card-footer">
                        <span class="menu-card-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        <span class="badge {{ $item->is_available ? 'badge-success' : 'badge-error' }}">
                            {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                        </span>
                    </div>
                    
                    <div class="menu-card-actions">
                        <a href="{{ route('merchant.menu.edit', $item->id) }}" class="menu-action-btn" aria-label="Edit {{ $item->name }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <form action="{{ route('merchant.menu.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="menu-action-btn delete" aria-label="Delete {{ $item->name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; color: var(--text-muted); padding: 3rem;">
            No menu items yet. <a href="{{ route('merchant.menu.create') }}" style="color: var(--primary-medium); font-weight: 600;">Add your first menu item</a>
        </div>
        @endif
    </div>
</div>
@endsection