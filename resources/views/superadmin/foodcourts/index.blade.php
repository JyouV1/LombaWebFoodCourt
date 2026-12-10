@extends('layouts.dashboard')

@section('title', 'Food Courts Management - Superadmin')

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
    <h1 class="header-title">Food Courts Management</h1>
    <div class="header-info">
        <a href="{{ route('superadmin.foodcourts.create') }}" class="btn btn-primary">+ Add New Food Court</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">All Food Courts</h2>
    </div>

    @if($foodcourts->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Owners</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($foodcourts as $foodcourt)
                <tr>
                    <td>
                        <div style="width: 80px; height: 50px; background: var(--color-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            @if($foodcourt->banner_image)
                                <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                🏢
                            @endif
                        </div>
                    </td>
                    <td><strong>{{ $foodcourt->name }}</strong></td>
                    <td>{{ $foodcourt->location }}</td>
                    <td>
                        <span class="badge {{ $foodcourt->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $foodcourt->owners->count() }} owner(s)</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('superadmin.foodcourts.edit', $foodcourt->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('superadmin.foodcourts.destroy', $foodcourt->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this food court? All related data will be deleted.')">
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
    <p style="text-align: center; color: #666; padding: 2rem;">No food courts yet. <a href="{{ route('superadmin.foodcourts.create') }}">Add your first food court</a></p>
    @endif
</div>
@endsection
