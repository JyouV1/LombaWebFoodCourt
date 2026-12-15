@extends('layouts.app')

@section('title', 'Track Order - Court Order')

@push('styles')
<style>
    body {
        background: #FDFEFD;
        padding-top: 64px;
    }

    .order-container {
        max-width: 800px;
        margin: 2rem auto;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 1.5rem;
    }

    .success-message {
        background: var(--color-success);
        color: var(--color-white);
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 2rem;
        font-size: 1.2rem;
    }

    .invoice-card {
        background: #FFFFFF;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        margin-bottom: 2rem;
    }

    .invoice-header {
        border-bottom: 2px solid var(--color-primary);
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }

    .invoice-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--color-primary);
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--color-light);
    }

    .info-label {
        font-weight: 600;
        color: #666;
    }

    .order-items {
        margin: 1.5rem 0;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem;
        background: var(--color-light);
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 0.25rem;
    }

    .item-merchant {
        font-size: 0.9rem;
        color: #666;
    }

    .item-price {
        text-align: right;
    }

    .item-qty {
        font-size: 0.9rem;
        color: #666;
    }

    .item-subtotal {
        font-weight: bold;
        color: var(--color-secondary);
    }

    .total-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--color-primary);
        text-align: right;
    }

    .total-amount {
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--color-primary);
    }

    .status-card {
        background: #FFFFFF;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        border-radius: 20px;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .status-pending {
        background: var(--color-warning);
        color: var(--color-white);
    }

    .status-accepted {
        background: #3498db;
        color: var(--color-white);
    }

    .status-processing {
        background: #9b59b6;
        color: var(--color-white);
    }

    .status-completed {
        background: var(--color-success);
        color: var(--color-white);
    }

    .merchant-orders {
        margin-top: 1.5rem;
    }

    .merchant-order-card {
        background: var(--color-light);
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .merchant-name-header {
        font-weight: bold;
        color: var(--color-primary);
        margin-bottom: 0.5rem;
    }

    .item-status-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: #666;
        padding: 0.5rem 0;
        border-top: 1px solid var(--color-white);
    }

    .item-status-row .status-badge {
        margin-bottom: 0;
        padding: 0.3rem 0.9rem;
        font-size: 0.85rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="container">
    <div class="order-container">
        <h1 class="page-title">Order Confirmation</h1>
        @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
        @endif

        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-number">Invoice #{{ $order->order_number }}</div>
                <div style="color: #666; font-size: 0.9rem;">{{ $order->created_at->format('d F Y, H:i') }}</div>
            </div>

            <div class="info-row">
                <span class="info-label">Customer Name:</span>
                <span>{{ $order->customer_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Table Number:</span>
                <span>{{ $order->table_number }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Phone Number:</span>
                <span>{{ $order->phone_number }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Food Court:</span>
                <span>{{ $order->foodcourt->name }}</span>
            </div>

            <div class="order-items">
                <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Order Items</h3>
                
                @foreach($order->orderItems as $item)
                <div class="order-item">
                    <div class="item-details">
                        <div class="item-name">{{ $item->menu_name }}</div>
                        <div class="item-merchant">{{ $item->merchant->name }}</div>
                    </div>
                    <div class="item-price">
                        <div class="item-qty">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        <div class="item-subtotal">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="total-section">
                <div style="color: #666; margin-bottom: 0.5rem;">Total Amount</div>
                <div class="total-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-light);">
                <div class="info-row">
                    <span class="info-label">Payment Status:</span>
                    <span style="color: var(--color-success); font-weight: bold;">✓ PAID</span>
                </div>
            </div>
        </div>

        <div class="status-card">
            <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Order Status</h3>
            
            <div class="merchant-orders">
                @php
                    $groupedItems = $order->orderItems->groupBy('merchant_id');
                @endphp
                
                @foreach($groupedItems as $merchantId => $items)
                    @php
                        $merchant = $items->first()->merchant;
                    @endphp
                    
                    <div class="merchant-order-card">
                        <div class="merchant-name-header">{{ $merchant->name }}</div>
                        
                        @foreach($items as $item)
                            <div class="item-status-row">
                                <div>• {{ $item->menu_name }} ({{ $item->quantity }}x)</div>
                                <span class="status-badge status-{{ $item->status }}">
                                    @if($item->status == 'pending')
                                        ⏳ Waiting for confirmation
                                    @elseif($item->status == 'accepted')
                                        ✓ Order Accepted
                                    @elseif($item->status == 'processing')
                                        👨‍🍳 Being Prepared
                                    @elseif($item->status == 'completed')
                                        ✓ Ready to Serve
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('home') }}" class="btn btn-primary" style="flex: 1;">← Back to Home</a>
            <button onclick="window.print()" class="btn btn-secondary" style="flex: 1;">🖨 Print Invoice</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Clear the cart only on the redirect right after checkout, never on later status refreshes.
    @if(session('success'))
    const foodcourtId = {{ $order->foodcourt_id }};
    localStorage.removeItem('cart_' + foodcourtId);
    @endif

    // Track every order still in progress, newest first.
    const orderNumber = '{{ $order->order_number }}';
    const activeOrderNumbers = JSON.parse(localStorage.getItem('active_order_numbers') || '[]')
        .filter(number => number !== orderNumber);
    activeOrderNumbers.unshift(orderNumber);
    localStorage.setItem('active_order_numbers', JSON.stringify(activeOrderNumbers.slice(0, 20)));
    localStorage.removeItem('active_order_number');

    // Refresh status while the order is still in progress, then stop so an open tab cannot wipe a new cart.
    setTimeout(() => {
        fetch('{{ route('customer.order.status', $order->order_number) }}')
            .then(response => response.ok ? response.json() : { active: false })
            .then(data => {
                if (data.active) {
                    location.reload();
                }
            })
            .catch(() => {});
    }, 10000);
</script>
@endpush
@endsection
