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
<div class="header">
    <h1 class="header-title">{{ $merchant->name }}</h1>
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

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $todayOrders }}</h3>
            <p>Order Masuk Hari Ini</p>
        </div>
        <div class="stat-icon">📦</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
            <p>Total Pemasukan Hari Ini</p>
        </div>
        <div class="stat-icon">💰</div>
    </div>
</div>

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Order Masuk Hari Ini:</h2>
    </div>

    @if($recentOrders->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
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
                        $totalItems = $orderItems->sum('quantity');
                        $totalAmount = $orderItems->sum('subtotal');
                    @endphp
                    <tr>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->table_number }}</td>
                        <td>{{ $order->created_at->format('H:i') }}</td>
                        <td>
                            @foreach($orderItems as $item)
                                <div>{{ $item->menu_name }} ({{ $item->quantity }}x)</div>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $status = $firstItem->status;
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
                                <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="btn btn-success btn-sm">Terima</button>
                                </form>
                            @elseif($status == 'accepted')
                                <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="btn btn-primary btn-sm">Proses</button>
                                </form>
                            @elseif($status == 'processing')
                                <form action="{{ route('merchant.orders.update-status', $firstItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-secondary btn-sm">Selesai</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="text-align: center; color: #666; padding: 2rem;">Belum ada order hari ini.</p>
    @endif
</div>
@endsection
