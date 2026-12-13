@extends('layouts.dashboard')

@section('title', 'Orders - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item active">
    <span class="nav-icon icon-bg icon-bg-sm">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item">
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
    <h1 class="page-title">Order Management</h1>
    <div class="header-actions">
        <div class="user-info" style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
            <span class="user-name" style="font-weight: 600; color: var(--text-primary);">{{ Auth::user()->name }}</span>
            <span class="user-role" style="font-size: 12px; color: var(--text-muted);">Merchant Manager</span>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">All Orders</h2>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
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
                            <td><strong class="order-id">{{ $orderItem->order->order_number }}</strong></td>
                            <td>{{ $orderItem->order->customer_name }}</td>
                            <td>{{ $orderItem->order->table_number }}</td>
                            <td>{{ $orderItem->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                {{ $orderItem->menu_name }} ({{ $orderItem->quantity }}x)
                            </td>
                            <td class="amount">Rp {{ number_format($orderItem->subtotal, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $status = $orderItem->status;
                                    $badgeClass = match($status) {
                                        'pending' => 'badge-warning',
                                        'accepted' => 'badge-primary',
                                        'processing' => 'badge-info',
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
                                        <button type="submit" class="btn btn-primary btn-sm">Terima</button>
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
                                        <button type="submit" class="btn btn-primary btn-sm">Selesai</button>
                                    </form>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
            {{ $orders->links() }}
        </div>
        @else
        <div style="text-align: center; color: var(--text-muted); padding: 3rem;">
            No orders yet.
        </div>
        @endif
    </div>
</div>
@endsection