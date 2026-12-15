@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Menu Management')
@section('page-title', 'Menu Management')
@section('breadcrumb', 'Menu')

@section('content')
<div class="sa-page-head">
    <h2 class="sa-page-title">Menu Management</h2>
    <div class="sa-actions">
        <a href="{{ route('merchant.menu.create') }}" class="sa-btn sa-btn-primary">
            <img src="{{ asset('icons/Menu-List.svg') }}" alt="Add Menu" width="18" height="18">
            + Add New Menu
        </a>
    </div>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <h2 class="sa-card-title">Menu Items</h2>
    </div>
    <div class="sa-card-body is-flush">
        @if($menuItems->count() > 0)
        <div class="fc-menu-grid" style="padding: 24px;">
            @foreach($menuItems as $item)
            <div class="fc-menu-card">
                <div class="fc-menu-image">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy">
                    @else
                        <img src="{{ asset('icons/photo.svg') }}" alt="Menu photo" width="48" height="48" style="opacity: 0.35;">
                    @endif
                    
                    @if($item->is_bestseller)
                        <span class="sa-badge sa-badge-order-new" style="position: absolute; top: 12px; right: 12px;">
                            <img src="{{ asset('icons/Star.svg') }}" alt="Bestseller" width="12" height="12" style="margin-right: 4px;">
                            Terlaris
                        </span>
                    @endif
                </div>
                
                <div class="fc-menu-content">
                    <div class="fc-menu-header">
                        <div class="fc-menu-title">{{ $item->name }}</div>
                        <span class="fc-menu-category category-{{ strtolower($item->category ?? 'makanan') }}">
                            {{ ucfirst($item->category ?? 'makanan') }}
                        </span>
                    </div>
                    
                    @if($item->description)
                        <p class="fc-menu-desc">{{ $item->description }}</p>
                    @endif
                    
                    <div class="fc-menu-footer">
                        <span class="fc-menu-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        <label class="sa-checkbox-row fc-active-check" style="cursor: pointer;">
                            <input type="hidden" name="is_available" value="0">
                            <input
                                type="checkbox"
                                class="sa-switch"
                                {{ $item->is_available ? 'checked' : '' }}
                                data-url="{{ route('merchant.menu.toggle-availability', $item->id) }}"
                                aria-label="{{ $item->is_available ? 'Mark as sold out' : 'Mark as available' }} {{ $item->name }}"
                            >
                        </label>
                    </div>
                    
                    <div class="fc-menu-actions">
                        <a href="{{ route('merchant.menu.edit', $item->id) }}" class="fc-menu-action-btn" aria-label="Edit {{ $item->name }}">
                            <img src="{{ asset('icons/edit.svg') }}" alt="Edit" width="18" height="18">
                        </a>
                        <form action="{{ route('merchant.menu.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="fc-menu-action-btn delete" aria-label="Delete {{ $item->name }}">
                                <img src="{{ asset('icons/Trash.svg') }}" alt="Delete" width="18" height="18">
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <img src="{{ asset('icons/Menu-List.svg') }}" alt="No menu" width="26" height="26">
            </span>
            <strong>No menu items yet</strong>
            <p>Add your first menu item to start selling.</p>
            <div style="margin-top: 16px;">
                <a href="{{ route('merchant.menu.create') }}" class="sa-btn sa-btn-primary">
                    <img src="{{ asset('icons/Menu-List.svg') }}" alt="Add Menu" width="18" height="18">
                    + Add New Menu
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.sa-switch[data-url]').forEach(toggle => {
        toggle.addEventListener('change', async (e) => {
            const url = e.target.dataset.url;
            const isOn = e.target.checked;
            
            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ is_available: isOn })
                });
                
                if (!response.ok) {
                    throw new Error('Failed to update availability');
                }
            } catch (error) {
                e.target.checked = !isOn;
                alert('Failed to update availability. Please try again.');
            }
        });
    });
</script>
@endpush
@endsection