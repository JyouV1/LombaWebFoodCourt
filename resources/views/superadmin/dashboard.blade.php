@extends('layouts.dashboard')

@section('title', 'Superadmin Dashboard - Court Order')

@section('sidebar-icon', '👤')

@section('sidebar-nav')
<a href="{{ route('superadmin.dashboard') }}" class="nav-item active">
    <span class="nav-icon">🏠</span>
    <span>Home</span>
</a>
<a href="{{ route('superadmin.foodcourts.index') }}" class="nav-item">
    <span class="nav-icon">🏢</span>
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
        <div class="stat-icon">🏢</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $totalOwners }}</h3>
            <p>Food Court Owners</p>
        </div>
        <div class="stat-icon">👥</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $totalMerchants }}</h3>
            <p>Total Merchants</p>
        </div>
        <div class="stat-icon">🍽️</div>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">System Overview</h2>
        <a href="{{ route('superadmin.foodcourts.create') }}" class="btn btn-primary">+ Add New Food Court</a>
    </div>

    <div style="padding: 2rem; text-align: center;">
        <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Welcome to Court Order Management System</h3>
        <p style="color: #666; margin-bottom: 2rem;">
            Manage food courts, owners, and merchants from this central dashboard.
        </p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
            <a href="{{ route('superadmin.foodcourts.index') }}" style="text-decoration: none;">
                <div style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%); padding: 2rem; border-radius: 12px; color: white;">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">🏢</div>
                    <div style="font-size: 1.25rem; font-weight: bold;">Manage Food Courts</div>
                </div>
            </a>
            
            <div style="background: var(--color-light); padding: 2rem; border-radius: 12px;">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">📊</div>
                <div style="font-size: 1.25rem; font-weight: bold; color: var(--color-primary);">View Reports</div>
            </div>
            
            <div style="background: var(--color-light); padding: 2rem; border-radius: 12px;">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">⚙️</div>
                <div style="font-size: 1.25rem; font-weight: bold; color: var(--color-primary);">System Settings</div>
            </div>
        </div>
    </div>
</div>
@endsection
