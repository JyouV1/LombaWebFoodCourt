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
        padding-left: 2rem;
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
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1.5rem;
        border-radius: 20px;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .status-badge svg {
        width: 1.1em;
        height: 1.1em;
        flex-shrink: 0;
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

    .status-cancelled {
        background: var(--color-error);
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

    .action-buttons .btn {
        flex: 1;
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .order-container {
            margin: 1.25rem auto;
        }

        .page-title {
            font-size: 1.4rem;
            padding-left: 0;
        }

        .success-message {
            padding: 1.25rem;
            font-size: 1.05rem;
        }

        .invoice-card,
        .status-card {
            padding: 1.25rem;
        }

        .invoice-number {
            font-size: 1.2rem;
            overflow-wrap: anywhere;
        }

        .info-row {
            flex-wrap: wrap;
            gap: 0.25rem 1rem;
        }

        .order-item {
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<svg xmlns="http://www.w3.org/2000/svg" style="display:none"><symbol xmlns="http://www.w3.org/2000/svg" fill="currentColor" version="1.1" viewBox="0 0 297 297" xml:space="preserve" id="svgrepo-31001">
<g>
	<path d="M213.102,185.5H189.5v-22.995c0-0.09,0.405-0.177,0.402-0.265c4.652-6.007,8.892-12.613,12.19-19.24   c1.305-0.232,2.721-0.66,4.019-1.28c5.963-2.849,11.425-9.791,14.523-18.571c5.115-14.5,2.081-27.414-7.232-30.705   c-2.195-0.779-4.901-0.904-6.901-0.408V80.109c15-4.4,24.59-15.13,24.59-28.058c0-14.737-11.351-26.466-27.705-29.438   C197.584,9.189,176.408,0,149.32,0c-27.124,0-48.269,9.252-53.934,22.754C79.262,26.057,67.368,37.9,67.368,51.945   c0,12.796,9.132,23.186,23.132,27.659v12.488c-3-0.706-5.196-0.258-6.913,0.35c-9.313,3.293-12.2,16.205-7.087,30.707   c2.068,5.861,5.329,11.061,9.035,14.642c3.059,2.954,6.546,4.74,9.89,5.256c3.53,7.088,7.075,14.145,13.075,20.469V185.5H84.563   c-28.742,0-52.063,23.666-52.063,52.408v26.82c0,2.943,1.67,5.621,4.335,6.871c41.311,19.393,80.245,25.401,112.658,25.4   c17.062,0,32.307-1.666,45.132-3.92c40.39-7.101,65.313-21.14,66.371-21.734c2.392-1.344,3.504-3.874,3.504-6.617v-26.82   C264.5,209.166,241.844,185.5,213.102,185.5z M174.5,196.658l-15.038,15.131L123.5,189.41v-11.222   c7,5.429,15.819,8.807,24.992,8.807c9.579,0,18.008-3.681,26.008-9.542V196.658L174.5,196.658z M82.872,51.945   c0-7.597,8.26-13.973,19.215-14.83c3.798-0.297,6.788-3.366,6.987-7.172c0.314-6.02,16.15-14.762,40.249-14.762   c24.183,0,40.116,8.76,40.463,14.789c0.221,3.855,3.303,6.93,7.158,7.144c10.996,0.608,18.977,6.892,18.977,14.938   c0,6.942-7.228,12.769-18.103,14.502c-3.685,0.587-6.318,3.765-6.318,7.496V88.5h-86V73.633c0-3.688-2.24-6.844-5.873-7.479   C88.877,64.278,82.872,58.966,82.872,51.945z M200.122,103.549c1.561,2.689,4.604,4.211,7.621,3.785   c0.349,1.972,0.36,5.807-1.375,10.725c-2.041,5.785-4.989,8.859-6.334,9.742c-1.571-0.516-3.274-0.5-4.855,0.048   c-1.986,0.688-3.599,2.174-4.452,4.095c-8.172,18.391-24.049,39.867-41.896,39.867c-17.886,0-33.773-21.537-41.945-39.983   c-0.884-1.996-2.585-3.513-4.669-4.167c-1.627-0.51-3.364-0.452-4.938,0.136c-1.362-0.911-4.278-3.964-6.301-9.697   c-1.704-4.833-1.723-8.583-1.394-10.583c3.176,0.619,6.465-1.025,8.077-3.949L200.122,103.549z M47.5,259.858v-21.95   c0-20.371,16.693-36.408,37.063-36.408h28.78l57.156,35.078v44.291C137.5,283.766,94.5,280.888,47.5,259.858z M249.5,260.081   c-8,3.959-29.116,12.938-58.175,18.046c-1.846,0.325-3.825,0.633-5.825,0.929v-46.715c0-2.634-0.974-5.079-3.216-6.461   l-9.474-5.695l19.148-18.685h21.145c20.37,0,36.398,16.037,36.398,36.408V260.081z"/>
	<path d="M150.857,252.5h3.036c4.192,0,7.591-3.307,7.591-7.5s-3.398-7.5-7.591-7.5h-3.036c-4.193,0-7.592,3.307-7.592,7.5   S146.664,252.5,150.857,252.5z"/>
	<path d="M153.893,261.5h-3.036c-4.193,0-7.592,3.807-7.592,8s3.398,8,7.592,8h3.036c4.192,0,7.591-3.807,7.591-8   S158.086,261.5,153.893,261.5z"/>
</g>
</symbol></svg>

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
                    @if($order->payment_status === 'paid')
                        <span style="color: var(--color-success); font-weight: bold;">✓ PAID</span>
                    @elseif($order->payment_status === 'failed')
                        <span style="color: var(--color-error); font-weight: bold;">✕ Pembayaran Gagal</span>
                    @else
                        <span style="color: var(--color-warning); font-weight: bold;">Menunggu Pembayaran</span>
                    @endif
                </div>
                @if($order->payment_status !== 'paid' && $order->order_status !== 'cancelled')
                    <a href="{{ route('customer.order.payment', $order->order_number) }}" class="btn btn-primary" style="display: block; margin-top: 1rem; text-align: center; padding: 12px;">
                        {{ $order->payment_status === 'failed' ? 'Coba Bayar Lagi' : 'Bayar Sekarang' }}
                    </a>
                @endif
            </div>
        </div>

        <div class="status-card">
            <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Order Status</h3>

            @if($order->order_status === 'cancelled')
                <div class="status-badge status-cancelled">✕ Order Cancelled</div>
            @elseif($order->order_status === 'pending')
                <form action="{{ route('customer.order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')" style="margin-bottom: 1rem;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary">Cancel Order</button>
                </form>
            @endif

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
                                <span class="status-badge status-{{ $order->order_status === 'cancelled' ? 'cancelled' : $item->status }}">
                                    @if($order->order_status === 'cancelled')
                                        ✕ Cancelled
                                    @elseif($item->status == 'pending')
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                                        <span>Waiting for confirmation</span>
                                    @elseif($item->status == 'accepted')
                                        ✓ Order Accepted
                                    @elseif($item->status == 'processing')
                                        <svg aria-hidden="true"><use href="#svgrepo-31001" /></svg>
                                        <span>Being Prepared</span>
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
            <a href="{{ route('home') }}" class="btn btn-primary">← Back to Home</a>
            <button onclick="window.print()" class="btn btn-secondary">🖨 Print Invoice</button>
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
