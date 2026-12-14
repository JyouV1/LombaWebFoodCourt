@extends('layouts.dashboard')

@section('title', 'Merchants Management - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item active">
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
    <h1 class="page-title">Merchants Management</h1>
    <div class="header-actions">
        <a href="{{ route('owner.merchants.create') }}" class="btn btn-primary">+ Add New Merchant</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">All Merchants</h2>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($merchants->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Users</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($merchants as $merchant)
                    <tr>
                        <td>
                            <div style="width: 60px; height: 60px; background: var(--bg-main); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                @if($merchant->logo)
                                    <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="width: 100%; height: 100%; object-fit: cover; object-position: {{ $merchant->logo_position ?? '50% 50%' }}; transform: translate({{ $merchant->logo_offset ?? '0% 0%' }}) scale({{ ($merchant->logo_zoom ?? 100) / 100 }}); border-radius: var(--radius-md);">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--neutral-slate);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                                @endif
                            </div>
                        </td>
                        <td><strong style="color: var(--primary-dark);">{{ $merchant->name }}</strong></td>
                        <td>{{ Str::limit($merchant->description ?? '-', 50) }}</td>
                        <td>
                            <span class="badge {{ $merchant->is_active ? 'badge-success' : 'badge-error' }}">
                                {{ $merchant->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $merchant->users->count() }} user(s)</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('owner.merchants.edit', $merchant->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                <form action="{{ route('owner.merchants.destroy', $merchant->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this merchant? All related data will be deleted.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align: center; color: var(--text-muted); padding: 3rem;">
            No merchants yet. <a href="{{ route('owner.merchants.create') }}" style="color: var(--primary-medium); font-weight: 600;">Add your first merchant</a>
        </div>
        @endif
    </div>
</div>
@endsection