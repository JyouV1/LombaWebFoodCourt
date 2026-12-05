@extends('layouts.dashboard')

@section('title', 'Orders - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item">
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
    <h1 class="header-title">Order Management</h1>
    <div class="header-info">
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Merchant Manager</div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">All Orders</h2>
    </div>

    @if($orders->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Table</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $orderItem)
                    <tr>
                        <td><strong>{{ $orderItem->order->order_number }}</strong></td>
                        <td>{{ $orderItem->order->customer_name }}</td>
                        <td>{{ $orderItem->order->table_number }}</td>
                        <td>{{ $orderItem->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            {{ $orderItem->menu_name }} ({{ $orderItem->quantity }}x)
                        </td>
                        <td>Rp {{ number_format($orderItem->subtotal, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $status = $orderItem->status;
                                $badgeClass = match($status) {
                                    'pending' => 'badge-warning',
                                    'accepted' => 'badge-primary',
                                    'processing' => 'badge-secondary',
                                    'completed' => 'badge-success',
                                    default => 'badge-warning'
                                };
                                $statusText = match($status) {
                                    'pending' => 'Pending',
                                    'accepted' => 'Diterima',
                                    'processing' => 'Diproses',
                                    'completed' => 'Selesai',
                                    default => 'Pending'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                        </td>
                        <td>
                            @if($status == 'pending')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="btn btn-success btn-sm">Terima</button>
                                </form>
                            @elseif($status == 'accepted')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="btn btn-primary btn-sm">Proses</button>
                                </form>
                            @elseif($status == 'processing')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-secondary btn-sm">Selesai</button>
                                </form>
                            @else
                                <span style="color: #666;">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 2rem;">
        {{ $orders->links() }}
    </div>
    @else
    <p style="text-align: center; color: #666; padding: 2rem;">No orders yet.</p>
    @endif
</div>
@endsection
