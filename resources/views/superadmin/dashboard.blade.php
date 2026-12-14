@extends('layouts.dashboard')

@section('title', 'Superadmin Dashboard - Court Order')

@section('sidebar-icon')
    <img src="{{ asset('icons/Administrator.svg') }}" alt="Admin" width="20" height="20">
@endsection

@section('sidebar-nav')
<a href="{{ route('superadmin.dashboard') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('superadmin.foodcourts.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Food-Court.svg') }}" alt="Foodcourts" width="20" height="20" style="filter: brightness(0) invert(1);">
    </span>
    <span>Foodcourts</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">System Dashboard</h1>
    <div class="header-info">
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">System Administrator</div>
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
            <h3>{{ $totalFoodcourts }}</h3>
            <p>Total Food Courts</p>
        </div>
        <div class="stat-icon stat-icon-primary">
            <img src="{{ asset('icons/Food-Court.svg') }}" alt="Food Courts" width="24" height="24" style="filter: brightness(0) invert(1);">
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $totalOwners }}</h3>
            <p>Food Court Owners</p>
        </div>
        <div class="stat-icon stat-icon-success">
            <img src="{{ asset('icons/User-Account.svg') }}" alt="Owners" width="24" height="24">
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $totalMerchants }}</h3>
            <p>Total Merchants</p>
        </div>
        <div class="stat-icon stat-icon-info">
            <img src="{{ asset('icons/Restaurant.svg') }}" alt="Merchants" width="24" height="24">
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Landing Page Banners</h2>
        <a href="{{ route('superadmin.banners.create') }}" class="btn btn-primary btn-sm">+ Add Banner</a>
    </div>

    @if($banners->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($banners as $banner)
                <tr>
                    <td>
                        <div style="width: 140px; height: 64px; border-radius: 8px; overflow: hidden; background: var(--color-bg-tertiary);">
                            <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title ?: 'Landing banner' }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </td>
                    <td><strong>{{ $banner->title ?: 'Discover' }}</strong></td>
                    <td>{{ $banner->subtitle ? Str::limit($banner->subtitle, 60) : '-' }}</td>
                    <td>{{ $banner->sort_order }}</td>
                    <td>
                        <span class="badge {{ $banner->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('superadmin.banners.edit', $banner->id) }}" class="btn btn-primary btn-sm" title="Edit" aria-label="Edit banner" style="width: 32px; height: 32px; padding: 0;">
                                <img src="{{ asset('icons/edit.svg') }}" alt="" width="16" height="16" style="width: 16px; height: 16px;" aria-hidden="true">
                            </a>
                            <form action="{{ route('superadmin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete" aria-label="Delete banner" style="width: 32px; height: 32px; padding: 0;">X</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="text-align: center; color: #666; padding: 2rem;">No banners yet. <a href="{{ route('superadmin.banners.create') }}">Add your first banner</a></p>
    @endif
</div>
@endsection
