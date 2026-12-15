@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Order Management')
@section('page-title', 'Order Management')
@section('breadcrumb', 'Order')

@section('content')
<div class="sa-page-head">
    <h2 class="sa-page-title">Order Management</h2>
</div>

<div class="sa-card" style="margin-bottom: 22px;">
    <form method="GET" action="{{ route('merchant.orders') }}" class="sa-filter-bar">
        <div class="sa-filter-field" style="flex: 1; min-width: 280px;">
            <label for="orderSearch">Search Order</label>
            <div class="sa-search" style="width: 100%; background: var(--sa-surface); border: 1px solid var(--sa-border);">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                <input type="search" id="orderSearch" name="q" value="{{ request('q') }}" placeholder="Order ID, Customer, Table..." autocomplete="off" style="width: 100%; padding-left: 0;">
            </div>
        </div>

        <div class="sa-filter-field" style="min-width: 160px;">
            <label>Status</label>
            <div class="fc-status-pills" style="display: flex; gap: 6px;">
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => ''])) }}" class="fc-pill {{ !request('status') ? 'is-active' : '' }}">All</a>
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => 'pending'])) }}" class="fc-pill {{ request('status') === 'pending' ? 'is-active' : '' }}">Pending</a>
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => 'accepted'])) }}" class="fc-pill {{ request('status') === 'accepted' ? 'is-active' : '' }}">Accepted</a>
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => 'processing'])) }}" class="fc-pill {{ request('status') === 'processing' ? 'is-active' : '' }}">Processing</a>
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => 'completed'])) }}" class="fc-pill {{ request('status') === 'completed' ? 'is-active' : '' }}">Completed</a>
                <a href="{{ route('merchant.orders', array_merge(request()->except('status'), ['status' => 'cancelled'])) }}" class="fc-pill {{ request('status') === 'cancelled' ? 'is-active' : '' }}">Cancelled</a>
            </div>
        </div>
    </form>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <h2 class="sa-card-title">All Orders</h2>
    </div>
    <div class="sa-card-body is-flush">
        @if($orders->count() > 0)
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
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
                        @php
                            $status = $orderItem->status;
                            $statusClass = match($status) {
                                'pending' => 'sa-badge-order-new',
                                'accepted' => 'sa-badge-order-preparing',
                                'processing' => 'sa-badge-order-preparing',
                                'completed' => 'sa-badge-order-completed',
                                'cancelled' => 'sa-badge-order-cancelled',
                                default => 'sa-badge-order-new',
                            };
                            $statusText = match($status) {
                                'pending' => 'Pending',
                                'accepted' => 'Diterima',
                                'processing' => 'Diproses',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                default => 'Pending',
                            };
                        @endphp
                        <tr>
                            <td><strong class="order-id">{{ $orderItem->order->order_number }}</strong></td>
                            <td>{{ $orderItem->order->customer_name }}</td>
                            <td>
                                <span class="sa-badge is-plain">
                                    <img src="{{ asset('icons/Table.svg') }}" alt="Table" width="12" height="12" style="margin-right: 4px;">
                                    {{ $orderItem->order->table_number }}
                                </span>
                            </td>
                            <td>{{ $orderItem->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $orderItem->menu_name }} ({{ $orderItem->quantity }}x)</td>
                            <td class="amount">Rp {{ number_format($orderItem->subtotal, 0, ',', '.') }}</td>
                            <td><span class="sa-badge {{ $statusClass }}">{{ $statusText }}</span></td>
                            <td>
                                @if($status == 'pending')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Terima</button>
                                </form>
                                @elseif($status == 'accepted')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Proses</button>
                                </form>
                                @elseif($status == 'processing')
                                <form action="{{ route('merchant.orders.update-status', $orderItem->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Selesai</button>
                                </form>
                                @else
                                <span style="color: var(--sa-muted);">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sa-pagination">
            {{ $orders->links() }}
        </div>
        @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <img src="{{ asset('icons/Order-List.svg') }}" alt="No orders" width="26" height="26">
            </span>
            <strong>No orders yet</strong>
            <p>Orders will appear here when customers place them.</p>
        </div>
        @endif
    </div>
</div>
@endsection