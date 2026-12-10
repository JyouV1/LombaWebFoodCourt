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


@endsection
