@extends('layouts.dashboard')

@section('title', 'Account Settings - Merchant Dashboard')

@section('sidebar-icon', '🍽️')

@section('sidebar-nav')
<a href="{{ route('merchant.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('merchant.orders') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Order-List.svg') }}" alt="Orders" width="20" height="20">
    </span>
    <span>Order</span>
</a>
<a href="{{ route('merchant.menu.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Menu-List.svg') }}" alt="Menu" width="20" height="20">
    </span>
    <span>Menu</span>
</a>
<a href="{{ route('merchant.account') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/User-Account.svg') }}" alt="Account" width="20" height="20">
    </span>
    <span>Account</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Account Settings</h1>
    <div class="header-actions">
        <div class="user-info" style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
            <span class="user-name" style="font-weight: 600; color: var(--text-primary);">{{ Auth::user()->name }}</span>
            <span class="user-role" style="font-size: 12px; color: var(--text-muted);">Merchant Manager</span>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any() && ! $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']))
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 1.5rem;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Profile Information</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('merchant.account.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <h3 style="color: var(--primary-dark); margin-bottom: 1rem; margin-top: 1rem;">User Information</h3>
            
            <div class="form-group">
                <label for="name">Your Name *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/></svg>
                    <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <hr style="margin: 2rem 0; border: none; border-top: 1px solid var(--border-light);">

            <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Restaurant Information</h3>

            <div class="form-group">
                <label for="merchant_name">Restaurant Name *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    <input type="text" id="merchant_name" name="merchant_name" value="{{ old('merchant_name', $merchant->name) }}" required style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="merchant_description">Description</label>
                <textarea id="merchant_description" name="merchant_description" rows="4">{{ old('merchant_description', $merchant->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="merchant_logo">Restaurant Icon / Logo</label>
                <p style="color: var(--text-secondary); font-size: 13px; margin-bottom: 0.5rem;">
                    Drag the photo to set which part shows on the restaurant banner.
                </p>

                <div id="logoCropper"
                     role="img"
                     tabindex="0"
                     aria-label="Logo preview, drag or use arrow keys to reposition"
                     style="position: relative; width: 100%; max-width: 460px; aspect-ratio: 2 / 1; overflow: hidden; border-radius: var(--radius-md); background: var(--color-bg-tertiary); box-shadow: var(--shadow-sm); cursor: grab; touch-action: none; {{ $merchant->logo ? '' : 'display: none;' }}">
                    <img id="logoCropperImage"
                         src="{{ $merchant->logo ? asset('storage/' . $merchant->logo) : '' }}"
                         alt="{{ $merchant->name }} logo"
                         style="width: 100%; height: 100%; object-fit: cover; object-position: {{ $merchant->logo_position ?? '50% 50%' }}; transform: translate({{ $merchant->logo_offset ?? '0% 0%' }}) scale({{ ($merchant->logo_zoom ?? 100) / 100 }}); pointer-events: none; user-select: none; -webkit-user-drag: none;">
                </div>

                <div id="logoZoomWrapper" style="display: {{ $merchant->logo ? 'flex' : 'none' }}; align-items: center; gap: 0.75rem; max-width: 460px; margin-top: 0.75rem;">
                    <label for="logoZoom" style="margin: 0; font-size: 13px; color: var(--text-secondary); white-space: nowrap;">Zoom</label>
                    <input type="range" id="logoZoom" name="logo_zoom" min="100" max="300" step="5" value="{{ old('logo_zoom', $merchant->logo_zoom ?? 100) }}" style="flex: 1; padding: 0;">
                    <span id="logoZoomValue" style="font-size: 13px; color: var(--text-secondary); min-width: 44px; text-align: right;">{{ old('logo_zoom', $merchant->logo_zoom ?? 100) }}%</span>
                </div>

                <input type="hidden" name="logo_position" id="logoPosition" value="{{ old('logo_position', $merchant->logo_position ?? '50% 50%') }}">
                <input type="hidden" name="logo_offset" id="logoOffset" value="{{ old('logo_offset', $merchant->logo_offset ?? '0% 0%') }}">
                <input type="file" id="merchant_logo" name="merchant_logo" accept="image/*,.svg">
                <small>Max 2MB. Formats: JPG, PNG, GIF, SVG. Drag to reposition, use the slider to zoom. The crop you set here also applies to the restaurant card.</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Change Password</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('merchant.account.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="current_password" name="current_password" required class="@error('current_password') input-error @enderror" style="padding-left: 44px;">
                </div>
            </div>

            <div class="form-group">
                <label for="new_password">New Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="new_password" name="new_password" required minlength="8" class="@error('new_password') input-error @enderror" style="padding-left: 44px;">
                </div>
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password *</label>
                <div class="search-wrapper" style="position: relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" class="@error('new_password') input-error @enderror" style="padding-left: 44px;">
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Password</button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%); border-color: var(--color-error);">
    <div class="card-header" style="border-color: var(--color-error);">
        <h2 class="card-title" style="color: var(--color-error);">Logout</h2>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">Click the button below to logout from your account.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Keluar</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const cropper = document.getElementById('logoCropper');
        const image = document.getElementById('logoCropperImage');
        const positionInput = document.getElementById('logoPosition');
        const offsetInput = document.getElementById('logoOffset');
        const zoomInput = document.getElementById('logoZoom');
        const zoomValue = document.getElementById('logoZoomValue');
        const zoomWrapper = document.getElementById('logoZoomWrapper');
        const fileInput = document.getElementById('merchant_logo');

        if (!cropper) {
            return;
        }

        const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

        const readPosition = () => {
            const [x, y] = String(positionInput.value).trim().split(' ').map(parseFloat);

            return {
                x: Number.isFinite(x) ? clamp(x, 0, 100) : 50,
                y: Number.isFinite(y) ? clamp(y, 0, 100) : 50,
            };
        };

        const readOffset = () => {
            const [x, y] = String(offsetInput.value).trim().split(' ').map(parseFloat);

            return {
                x: Number.isFinite(x) ? x : 0,
                y: Number.isFinite(y) ? y : 0,
            };
        };

        let position = readPosition();
        let offset = readOffset();
        let zoom = clamp(parseInt(zoomInput.value, 10) || 100, 100, 300);
        let dragStart = null;

        // Zooming scales the image around its center; translate range is half the extra size.
        const maxOffset = () => 50 * (zoom / 100 - 1);

        const applyCrop = () => {
            const limit = maxOffset();
            offset.x = clamp(offset.x, -limit, limit);
            offset.y = clamp(offset.y, -limit, limit);

            image.style.objectPosition = `${Math.round(position.x)}% ${Math.round(position.y)}%`;
            image.style.transform = `translate(${offset.x}% ${offset.y}%) scale(${zoom / 100})`;

            positionInput.value = `${Math.round(position.x)}% ${Math.round(position.y)}%`;
            offsetInput.value = `${Math.round(offset.x)}% ${Math.round(offset.y)}%`;
            zoomInput.value = zoom;
            zoomValue.textContent = `${zoom}%`;
        };

        // Cover-fit overflow in pixels; a percentage of it equals one percent of object-position.
        const overflow = () => {
            const box = cropper.getBoundingClientRect();
            const naturalWidth = image.naturalWidth || 0;
            const naturalHeight = image.naturalHeight || 0;
            const scale = Math.max(box.width / (naturalWidth || 1), box.height / (naturalHeight || 1));

            return {
                x: naturalWidth * scale - box.width,
                y: naturalHeight * scale - box.height,
            };
        };

        const nudge = (dx, dy) => {
            if (zoom > 100) {
                const limit = maxOffset();
                offset.x = clamp(offset.x + dx, -limit, limit);
                offset.y = clamp(offset.y + dy, -limit, limit);
            } else {
                const limit = overflow();
                if (limit.x > 0) {
                    position.x = clamp(position.x + dx, 0, 100);
                }
                if (limit.y > 0) {
                    position.y = clamp(position.y + dy, 0, 100);
                }
            }
            applyCrop();
        };

        applyCrop();

        zoomInput.addEventListener('input', () => {
            zoom = clamp(parseInt(zoomInput.value, 10) || 100, 100, 300);
            applyCrop();
        });

        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (!file) {
                return;
            }

            position = { x: 50, y: 50 };
            offset = { x: 0, y: 0 };
            zoom = 100;
            image.src = URL.createObjectURL(file);
            cropper.style.display = 'block';
            zoomWrapper.style.display = 'flex';
            applyCrop();
        });

        cropper.addEventListener('pointerdown', (event) => {
            if (!image.src) {
                return;
            }
            dragStart = {
                x: event.clientX,
                y: event.clientY,
                position: { ...position },
                offset: { ...offset },
                box: cropper.getBoundingClientRect(),
            };
            cropper.setPointerCapture(event.pointerId);
            cropper.style.cursor = 'grabbing';
        });

        cropper.addEventListener('pointermove', (event) => {
            if (!dragStart) {
                return;
            }

            if (zoom > 100) {
                const limit = maxOffset();
                offset.x = clamp(dragStart.offset.x - ((event.clientX - dragStart.x) / dragStart.box.width) * 100, -limit, limit);
                offset.y = clamp(dragStart.offset.y - ((event.clientY - dragStart.y) / dragStart.box.height) * 100, -limit, limit);
            } else {
                const limit = overflow();
                if (limit.x > 0) {
                    position.x = clamp(dragStart.position.x - ((event.clientX - dragStart.x) / limit.x) * 100, 0, 100);
                }
                if (limit.y > 0) {
                    position.y = clamp(dragStart.position.y - ((event.clientY - dragStart.y) / limit.y) * 100, 0, 100);
                }
            }
            applyCrop();
        });

        ['pointerup', 'pointercancel'].forEach((eventName) => {
            cropper.addEventListener(eventName, () => {
                dragStart = null;
                cropper.style.cursor = 'grab';
            });
        });

        cropper.addEventListener('keydown', (event) => {
            const steps = {
                ArrowLeft: [-2, 0],
                ArrowRight: [2, 0],
                ArrowUp: [0, -2],
                ArrowDown: [0, 2],
            };
            const step = steps[event.key];

            if (step) {
                event.preventDefault();
                nudge(step[0], step[1]);
            }
        });
    })();
</script>
@endpush