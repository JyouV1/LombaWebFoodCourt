@extends('layouts.foodcourt')

@section('title', 'Food Stall Directory - Admin Food Court')
@section('page-title', 'Food Stall')
@section('breadcrumb', 'Food stall')
@section('search-placeholder', 'Search food stalls...')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Food Stall Directory</h2>
        <p>A read-only monitoring view of every registered food stall inside {{ $foodcourt->name }}.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('owner.merchants.index') }}" class="sa-btn sa-btn-primary">
            <x-foodcourt.icon name="Restaurant" :size="18" />
            Go to Food Stall Management
        </a>
    </div>
</div>

<div class="fc-summary">
    <x-foodcourt.stat-card
        label="Registered Food Stalls"
        :value="number_format($stalls->count())"
        icon="Restaurant"
        tone="primary"
        meta="All tenants in this food court"
    />

    <x-foodcourt.stat-card
        label="Active / Open Stalls"
        :value="number_format($activeStalls)"
        icon="Restaurant"
        tone="accent"
        :meta="number_format($stalls->count() - $activeStalls) . ' currently inactive'"
    />

    <x-foodcourt.stat-card
        label="Menu Items Across Stalls"
        :value="number_format($totalMenuItems)"
        icon="Menu-List"
        tone="primary"
        meta="Listed on stall menus"
    />

    <x-foodcourt.stat-card
        label="Stall Orders Today"
        :value="number_format($ordersToday)"
        icon="Order-List"
        tone="accent"
        meta="Across all food stalls"
    />
</div>

@if($stalls->count() > 0)
    <div class="fc-stall-grid">
        @foreach($stalls as $stall)
            @php
                $todayOrders = (int) $todayOrdersByMerchant->get($stall->id, 0);
            @endphp

            <article class="fc-stall-card" data-search-item>
                <div class="fc-stall-media">
                    @if($stall->logo)
                        <img src="{{ asset('storage/' . $stall->logo) }}" alt="{{ $stall->name }}" style="object-position: {{ $stall->logo_position ?? '50% 50%' }};">
                    @else
                        <span class="fc-stall-fallback">
                            <x-foodcourt.icon name="photo" :size="34" />
                            <span>Stall photo</span>
                        </span>
                    @endif

                    <span class="fc-status-pill {{ $stall->is_active ? 'is-active' : 'is-inactive' }}">
                        {{ $stall->is_active ? 'Open' : 'Closed' }}
                    </span>
                </div>

                <div class="fc-stall-body">
                    <div class="fc-stall-title">
                        <div style="min-width: 0;">
                            <span class="fc-code">STL-{{ str_pad((string) $stall->id, 3, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $stall->name }}</strong>
                        </div>
                    </div>

                    <p class="fc-stall-desc">{{ $stall->description ?: 'No description added for this food stall yet.' }}</p>

                    <div class="fc-stall-stats">
                        <div class="fc-stall-stat">
                            <x-foodcourt.icon name="Menu-List" :size="18" />
                            <span>
                                <small>Menu items</small>
                                <strong>{{ number_format($stall->menu_items_count) }}</strong>
                            </span>
                        </div>

                        <div class="fc-stall-stat">
                            <x-foodcourt.icon name="Order-List" :size="18" />
                            <span>
                                <small>Today's orders</small>
                                <strong>{{ number_format($todayOrders) }}</strong>
                            </span>
                        </div>
                    </div>

                    <div class="fc-stall-footer">
                        <span>Monitoring view</span>
                        <a href="{{ route('owner.merchants.index', ['q' => $stall->name]) }}" class="sa-btn sa-btn-secondary sa-btn-sm">
                            <x-foodcourt.icon name="Restaurant" :size="15" />
                            Manage stall
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="sa-card">
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-foodcourt.icon name="Restaurant" :size="26" />
            </span>
            <strong>No food stalls registered yet</strong>
            <p>Add your first food stall to see it listed in this directory.</p>
            <div style="margin-top: 16px;">
                <a href="{{ route('owner.merchants.index', ['create' => 1]) }}" class="sa-btn sa-btn-primary">
                    <x-foodcourt.icon name="Restaurant" :size="18" />
                    + Add New Food Stall
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
