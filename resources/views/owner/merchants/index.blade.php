@extends('layouts.dashboard')

@section('title', 'Merchants Management - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">🏠</span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item active">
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
    <h1 class="header-title">Merchants Management</h1>
    <div class="header-info">
        <a href="{{ route('owner.merchants.create') }}" class="btn btn-primary">+ Add New Merchant</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">All Merchants</h2>
    </div>

    @if($merchants->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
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
                        <div style="width: 60px; height: 60px; background: var(--color-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                            @if($merchant->logo)
                                <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                            @else
                                🍽️
                            @endif
                        </div>
                    </td>
                    <td><strong>{{ $merchant->name }}</strong></td>
                    <td>{{ Str::limit($merchant->description ?? '-', 50) }}</td>
                    <td>
                        <span class="badge {{ $merchant->is_active ? 'badge-success' : 'badge-danger' }}">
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
    <p style="text-align: center; color: #666; padding: 2rem;">No merchants yet. <a href="{{ route('owner.merchants.create') }}">Add your first merchant</a></p>
    @endif
</div>
@endsection
