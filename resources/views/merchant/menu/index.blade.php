@extends('layouts.dashboard')

@section('title', 'Menu Management - Merchant Dashboard')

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
<a href="{{ route('merchant.menu.index') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Menu Management</h1>
    <div class="header-info">
        <a href="{{ route('merchant.menu.create') }}" class="btn btn-primary">+ Add New Menu</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Menu Items</h2>
    </div>

    @if($menuItems->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
        @foreach($menuItems as $item)
        <div class="card" style="border: 2px solid var(--color-light); border-radius: 12px; overflow: hidden;">
            <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--color-tertiary) 0%, var(--color-light) 100%); display: flex; align-items: center; justify-content: center; font-size: 4rem; position: relative;">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    🍔
                @endif
                
                @if($item->is_bestseller)
                    <span style="position: absolute; top: 0.5rem; right: 0.5rem; background: var(--color-warning); color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: bold;">★ Bestseller</span>
                @endif
            </div>
            
            <div style="padding: 1.5rem;">
                <h3 style="color: var(--color-primary); margin-bottom: 0.5rem; font-size: 1.25rem;">{{ $item->name }}</h3>
                
                @if($item->description)
                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem; height: 2.7em; overflow: hidden;">{{ $item->description }}</p>
                @endif
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--color-secondary);">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    <span class="badge {{ $item->is_available ? 'badge-success' : 'badge-danger' }}">
                        {{ $item->is_available ? 'Available' : 'Not Available' }}
                    </span>
                </div>
                
                <div style="font-size: 0.85rem; color: #666; margin-bottom: 1rem;">
                    Orders: {{ $item->order_count }}
                </div>
                
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('merchant.menu.edit', $item->id) }}" class="btn btn-primary btn-sm" style="flex: 1;">Edit</a>
                    <form action="{{ route('merchant.menu.destroy', $item->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="text-align: center; color: #666; padding: 2rem;">No menu items yet. <a href="{{ route('merchant.menu.create') }}">Add your first menu item</a></p>
    @endif
</div>
@endsection
