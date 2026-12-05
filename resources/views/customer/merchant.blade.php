@extends('layouts.app')

@section('title', $merchant->name . ' - Court Order')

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
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .back-btn:hover {
        background: rgba(255,255,255,0.3);
    }

    .menu-section {
        margin: 2rem 0;
    }

    .section-title {
        color: var(--color-primary);
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .menu-item {
        background: var(--color-white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .menu-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .menu-image {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, var(--color-tertiary) 0%, var(--color-light) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-details {
        padding: 1rem;
    }

    .menu-name {
        font-size: 1.1rem;
        font-weight: bold;
        color: var(--color-primary);
        margin-bottom: 0.5rem;
    }

    .menu-desc {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 0.75rem;
        height: 2.4em;
        overflow: hidden;
    }

    .menu-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .menu-price {
        font-size: 1.25rem;
        font-weight: bold;
        color: var(--color-secondary);
    }

    .add-to-cart {
        background: var(--color-primary);
        color: var(--color-white);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .add-to-cart:hover {
        background: var(--color-secondary);
    }

    .bestseller-badge {
        background: var(--color-warning);
        color: var(--color-white);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        position: absolute;
        top: 1rem;
        right: 1rem;
    }

    .menu-item {
        position: relative;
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
        text-decoration: none;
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
        <h1 class="header-title">
            @if($merchant->logo)
                <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }}" style="height: 40px; width: 40px; border-radius: 8px; margin-right: 12px; vertical-align: middle;">
            @else
                <img src="{{ asset('icons/Restaurant.svg') }}" alt="Restaurant" width="40" height="40" style="margin-right: 12px; vertical-align: middle;">
            @endif
            {{ $merchant->name }}
        </h1>
        <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="back-btn">
            <img src="{{ asset('icons/Back-Button.svg') }}" alt="Back" width="20" height="20">
            Back
        </a>
    </div>
</div>

<div class="container">
    @if($merchant->description)
    <p style="margin-top: 2rem; color: #666;">{{ $merchant->description }}</p>
    @endif

    <div class="menu-section">
        <h2 class="section-title">
            <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="24" height="24">
            Best Sellers & Menu
        </h2>
        
        <div class="menu-grid">
            @forelse($merchant->menuItems as $item)
            <div class="menu-item">
                @if($item->is_bestseller)
                    <span class="bestseller-badge">★ Bestseller</span>
                @endif
                
                <div class="menu-image">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                    @else
                        <img src="{{ asset('icons/Restaurant.svg') }}" alt="Menu" width="60" height="60" style="opacity: 0.5;">
                    @endif
                </div>
                
                <div class="menu-details">
                    <div class="menu-name">{{ $item->name }}</div>
                    @if($item->description)
                        <div class="menu-desc">{{ $item->description }}</div>
                    @endif
                    <div class="menu-footer">
                        <div class="menu-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        <button class="add-to-cart" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }}, {{ $merchant->id }})">
                            + Add
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="card">
                <p>No menu items available yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<a href="{{ route('customer.checkout') }}?foodcourt_id={{ $foodcourt->id }}" class="cart-float" id="cartFloat">
    🛒 View Cart <span class="cart-count" id="cartCount">0</span>
</a>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};
    const merchantId = {{ $merchant->id }};

    function getCart() {
        return JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cart_' + foodcourtId, JSON.stringify(cart));
        updateCartDisplay();
    }

    function addToCart(itemId, itemName, itemPrice, merchantId) {
        let cart = getCart();
        
        // Check if item already in cart
        const existingItem = cart.find(item => item.id === itemId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: itemId,
                name: itemName,
                price: itemPrice,
                merchant_id: merchantId,
                quantity: 1
            });
        }
        
        saveCart(cart);
        
        // Show feedback
        alert('Added to cart! ' + itemName);
    }

    function updateCartDisplay() {
        const cart = getCart();
        const cartFloat = document.getElementById('cartFloat');
        const cartCount = document.getElementById('cartCount');
        
        if (cart.length > 0) {
            cartFloat.style.display = 'block';
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        } else {
            cartFloat.style.display = 'none';
        }
    }

    // Update cart display on page load
    updateCartDisplay();
</script>
@endpush
@endsection
