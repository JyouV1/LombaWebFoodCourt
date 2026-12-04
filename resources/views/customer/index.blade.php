@extends('layouts.app')

@section('title', 'Court Order - Choose Your Food Court')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: var(--color-white);
        padding: 2rem 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .hero-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .hero-title {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }

    .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
    }

    .hero-btn {
        padding: 0.75rem 1.5rem;
        background: rgba(255,255,255,0.2);
        color: white;
        border: 2px solid white;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s;
        backdrop-filter: blur(10px);
    }

    .hero-btn:hover {
        background: white;
        color: var(--color-primary);
        transform: translateY(-2px);
    }

    .discover-section {
        background: #666;
        background-size: cover;
        background-position: center;
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-white);
        margin: 2rem 0;
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }

    .discover-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);
    }

    .discover-content {
        position: relative;
        z-index: 1;
        text-align: center;
        animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .discover-title {
        font-size: 5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        letter-spacing: 2px;
    }

    .discover-subtitle {
        font-size: 1.5rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }

    .discover-dots {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .dot:hover {
        background: rgba(255,255,255,0.8);
    }

    .dot.active {
        background: var(--color-white);
        transform: scale(1.4);
        border-color: var(--color-secondary);
        box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .section-title {
        font-size: 2rem;
        color: var(--color-primary);
        margin: 3rem 0 2rem;
        text-align: center;
        font-weight: bold;
    }

    .foodcourt-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        margin: 2rem 0 4rem;
    }

    .foodcourt-card {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: var(--color-white);
        border-radius: 20px;
        padding: 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }

    .foodcourt-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--color-secondary) 0%, var(--color-primary) 100%);
    }

    .foodcourt-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    }

    .foodcourt-card:hover .foodcourt-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .foodcourt-info {
        flex: 1;
    }

    .foodcourt-name {
        font-size: 1.75rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .foodcourt-location {
        font-size: 0.95rem;
        opacity: 0.8;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .foodcourt-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff4444 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(255,68,68,0.4);
    }

    .footer-nav {
        background: var(--color-tertiary);
        padding: 2rem 0;
        margin-top: 4rem;
    }

    .footer-nav .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .footer-nav a {
        color: var(--color-dark);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
        padding: 0.5rem 1rem;
        border-radius: 8px;
    }

    .footer-nav a:hover {
        color: var(--color-primary);
        background: rgba(0,105,137,0.1);
    }

    @media (max-width: 768px) {
        .hero-content {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }

        .discover-title {
            font-size: 3rem;
        }

        .foodcourt-list {
            grid-template-columns: 1fr;
        }

        .footer-nav .container {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div>
                <h1 class="hero-title">🍽️ Court Order</h1>
                <p class="hero-subtitle">Order from your favorite restaurants in one place</p>
            </div>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="hero-btn">🔐 Management Login</a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="discover-section" id="discoverSection">
        <div class="discover-content">
            <h2 class="discover-title">Discover</h2>
            <p class="discover-subtitle">Explore amazing food courts near you</p>
            <div class="discover-dots" id="discoverDots"></div>
        </div>
    </div>

    <h2 class="section-title">📍 Choose Your Food Court</h2>

    <div class="foodcourt-list">
        @forelse($foodcourts as $foodcourt)
        <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="foodcourt-card">
            <div class="foodcourt-info">
                <div class="foodcourt-name">{{ $foodcourt->name }}</div>
                <div class="foodcourt-location">
                    <span>📍</span>
                    <span>{{ $foodcourt->location }}</span>
                </div>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($foodcourt->address ?? $foodcourt->location) }}" 
               target="_blank" 
               class="foodcourt-icon"
               onclick="event.stopPropagation();"
               title="Open in Google Maps">
                🗺️
            </a>
        </a>
        @empty
        <div class="card" style="grid-column: 1/-1; text-align: center; padding: 3rem;">
            <p style="font-size: 1.2rem; color: #666;">No food courts available at the moment.</p>
        </div>
        @endforelse
    </div>
</div>

<div class="footer-nav">
    <div class="container">
        <a href="{{ route('login') }}">🔐 Login</a>
        <span style="color: #666;">Copyright © 2024 Court Order</span>
        <a href="#contact">📧 Contact us</a>
    </div>
</div>

@push('scripts')
<script>
    // Carousel for discover section
    const foodcourts = @json($foodcourts);
    const discoverSection = document.getElementById('discoverSection');
    const dotsContainer = document.getElementById('discoverDots');
    let currentIndex = 0;

    if (foodcourts.length > 0) {
        // Create dots
        foodcourts.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'dot' + (index === 0 ? ' active' : '');
            dot.onclick = () => changeSlide(index);
            dotsContainer.appendChild(dot);
        });

        // Update background
        function updateBackground() {
            const foodcourt = foodcourts[currentIndex];
            if (foodcourt.banner_image) {
                discoverSection.style.backgroundImage = `url(/storage/${foodcourt.banner_image})`;
            }
        }

        function changeSlide(index) {
            currentIndex = index;
            updateBackground();
            
            // Update dots
            const dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        // Auto slide
        setInterval(() => {
            currentIndex = (currentIndex + 1) % foodcourts.length;
            changeSlide(currentIndex);
        }, 5000);

        updateBackground();
    }
</script>
@endpush
@endsection
