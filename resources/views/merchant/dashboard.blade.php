@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Home')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>{{ $merchant->name }}</h2>
        <p>{{ auth()->user()->name }} &middot; Admin Foodstall</p>
    </div>
</div>

<div class="sa-kpi-grid">
    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="24" height="24">
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">{{ $todayOrders }}</span>
            <span class="sa-stat-label">Order Masuk Hari Ini</span>
        </div>
    </div>

    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <img src="{{ asset('icons/Income.svg') }}" alt="Income" width="24" height="24">
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
            <span class="sa-stat-label">Total Pemasukan Hari Ini</span>
        </div>
    </div>

    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-accent">
            <img src="{{ asset('icons/Time.svg') }}" alt="Time" width="24" height="24">
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">{{ $activeOrders ?? 0 }}</span>
            <span class="sa-stat-label">Active / Pending Orders</span>
        </div>
    </div>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <h2 class="sa-card-title">Order Masuk Hari Ini</h2>
    </div>
    <div class="sa-card-body is-flush">
        @if($recentOrders->count() > 0)
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Meja</th>
                        <th>Waktu</th>
                        <th>Pesanan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $orderItem)
                        @php
                            $order = $orderItem->order;
                            $status = $orderItem->status;
                            $statusClass = match($status) {
                                'pending' => 'sa-badge-order-new',
                                'accepted' => 'sa-badge-order-preparing',
                                'processing' => 'sa-badge-order-preparing',
                                'completed' => 'sa-badge-order-completed',
                                default => 'sa-badge-order-new',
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
                            <td>
                                <span class="sa-badge is-plain">
                                    <img src="{{ asset('icons/Table.svg') }}" alt="Table" width="12" height="12" style="margin-right: 4px;">
                                    {{ $order->table_number }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('H:i') }}</td>
                            <td>
                                <div style="font-size: 12px;">{{ $orderItem->menu_name }} ({{ $orderItem->quantity }}x)</div>
                            </td>
                            <td><span style="font-weight: 600; color: var(--sa-text);">Rp {{ number_format($orderItem->subtotal, 0, ',', '.') }}</span></td>
                            <td><span class="sa-badge {{ $statusClass }}">{{ $statusText }}</span></td>
                            <td>
                                @if($status == 'pending')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Terima</button>
                                </form>
                                @elseif($status == 'accepted')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Proses</button>
                                </form>
                                @elseif($status == 'processing')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Selesai</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <img src="{{ asset('icons/Order-List.svg') }}" alt="No orders" width="26" height="26">
            </span>
            <strong>Belum ada order hari ini</strong>
            <p>Order yang masuk akan muncul di sini secara otomatis.</p>
        </div>
        @endif
    </div>
</div>
@endsection