@extends('layouts.dashboard')

@section('title', 'Merchant Dashboard - Court Order')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item active">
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
    <div>
        <h1 class="page-title">{{ $merchant->name }}</h1>
        <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 4px;">{{ Auth::user()->name }} &middot; Merchant Manager</p>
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
            <span class="stat-value">{{ $todayOrders }}</span>
            <span class="stat-label">Order Masuk Hari Ini</span>
        </div>
        <div class="stat-icon stat-icon-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
            <span class="stat-label">Total Pemasukan Hari Ini</span>
        </div>
        <div class="stat-icon stat-icon-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 15h-3a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v3"/><path d="M12 19h-4a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v2.5"/><path d="M12 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M16 19h6"/><path d="M19 16v6"/></svg>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Order Masuk Hari Ini</h2>
    </div>
    <div class="card-body">
        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Meja</th>
                            <th>Waktu</th>
                            <th>Pesanan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $orderId => $orderItems)
                            @php
                                $firstItem = $orderItems->first();
                                $order = $firstItem->order;
                                $totalAmount = $orderItems->sum('subtotal');
                                $status = $firstItem->status;
                                $statusClass = match($status) {
                                    'pending' => 'status-pending',
                                    'accepted' => 'status-accepted',
                                    'processing' => 'status-processing',
                                    'completed' => 'status-delivered',
                                    default => 'status-pending',
                                };
                                $statusText = match($status) {
                                    'pending' => 'Pending',
                                    'accepted' => 'Diterima',
                                    'processing' => 'Diproses',
                                    'completed' => 'Selesai',
                                    default => 'Pending',
                                };
                            @endphp
                            <tr>
                                <td>{{ $order->customer_name }}</td>
                                <td><span class="table-badge">{{ $order->table_number }}</span></td>
                                <td>{{ $order->created_at->format('H:i') }}</td>
                                <td>
                                    @foreach($orderItems as $item)
                                        <div style="font-size: 12px;">{{ $item->menu_name }} ({{ $item->quantity }}x)</div>
                                    @endforeach
                                </td>
                                <td><span class="amount">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span></td>
                                <td><span class="status-badge {{ $statusClass }}">{{ $statusText }}</span></td>
                                <td>
                                    @if($status == 'pending')
                                        <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="accepted">
                                            <button type="submit" class="btn btn-primary btn-sm">Terima</button>
                                        </form>
                                    @elseif($status == 'accepted')
                                        <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="btn btn-primary btn-sm">Proses</button>
                                        </form>
                                    @elseif($status == 'processing')
                                        <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-outline btn-sm">Selesai</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align: center; color: var(--color-text-muted); padding: 2rem;">Belum ada order hari ini.</p>
        @endif
    </div>
</div>
@endsection
