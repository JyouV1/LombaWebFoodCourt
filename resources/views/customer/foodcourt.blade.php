@extends('layouts.app')

@section('title', $foodcourt->name . ' - Court Order')

@push('styles')
<style>
    .header-bar {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: var(--color-white);
        padding: 1.5rem 0;
    }

    .header-bar .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-title {
        font-size: 2rem;
        font-weight: bold;
    }

    .back-btn {
        background: rgba(255,255,255,0.2);
        color: var(--color-white);
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .back-btn:hover {
        background: rgba(255,255,255,0.3);
    }

    .merchants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
    }

    .merchant-card {
        background: var(--color-white);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        color: var(--color-dark);
    }

    .merchant-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .merchant-logo {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--color-tertiary) 0%, var(--color-light) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }

    .merchant-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .merchant-info {
        padding: 1.5rem;
    }

    .merchant-name {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: var(--color-primary);
    }

    .merchant-desc {
        color: #666;
        font-size: 0.9rem;
    }

    .cart-float {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: var(--color-secondary);
        color: var(--color-white);
        padding: 1rem 2rem;
        border-radius: 50px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: all 0.3s;
        z-index: 1000;
        display: none;
    }

    .cart-float:hover {
        background: var(--color-primary);
        transform: scale(1.05);
    }

    .cart-count {
        background: var(--color-danger);
        color: var(--color-white);
        border-radius: 50%;
        padding: 0.25rem 0.6rem;
        font-size: 0.9rem;
        margin-left: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="header-bar">
    <div class="container">
        <h1 class="header-title">{{ $foodcourt->name }}</h1>
        <a href="{{ route('home') }}" class="back-btn">
            <img src="{{ asset('icons/Back-Button.svg') }}" alt="Back" width="20" height="20" style="margin-right: 8px;">
            Back
        </a>
    </div>
</div>

<div class="container">
    <h2 style="margin-top: 2rem; color: var(--color-primary);">Choose Your Restaurant</h2>
    
    <div class="merchants-grid">
        @forelse($foodcourt->merchants as $merchant)
        <a href="{{ route('customer.merchant', [$foodcourt->id, $merchant->id]) }}" class="merchant-card">
            <div class="merchant-logo">
                @if($merchant->logo)
                    <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}">
                @else
                    <img src="{{ asset('icons/Restaurant.svg') }}" alt="Restaurant" width="80" height="80" style="opacity: 0.5;">
                @endif
            </div>
            <div class="merchant-info">
                <div class="merchant-name">{{ $merchant->name }}</div>
                @if($merchant->description)
                    <div class="merchant-desc">{{ Str::limit($merchant->description, 80) }}</div>
                @endif
            </div>
        </a>
        @empty
        <div class="card">
            <p>No restaurants available in this food court yet.</p>
        </div>
        @endforelse
    </div>
</div>

<div class="cart-float" id="cartFloat" onclick="goToCheckout()">
    🛒 View Cart <span class="cart-count" id="cartCount">0</span>
</div>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};

    function updateCartDisplay() {
        const cart = JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
        const cartFloat = document.getElementById('cartFloat');
        const cartCount = document.getElementById('cartCount');
        
        if (cart.length > 0) {
            cartFloat.style.display = 'block';
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        } else {
            cartFloat.style.display = 'none';
        }
    }

    function goToCheckout() {
        window.location.href = '{{ route("customer.checkout") }}?foodcourt_id=' + foodcourtId;
    }

    // Update cart display on page load
    updateCartDisplay();
</script>
@endpush
@endsection
