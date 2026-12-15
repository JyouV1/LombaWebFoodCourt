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
                    Drag to position, pinch or scroll to zoom, then save.
                </p>

                <div id="logoCropper"
                     role="img"
                     tabindex="0"
                     aria-label="Logo preview, drag to reposition and scroll to zoom"
                     style="position: relative; width: 100%; max-width: 460px; aspect-ratio: 2 / 1; overflow: hidden; border-radius: var(--radius-md); background: var(--color-bg-tertiary); box-shadow: var(--shadow-sm); cursor: grab; touch-action: none; user-select: none; {{ ($merchant->logo_original ?: $merchant->logo) ? '' : 'display: none;' }}">
                    <img id="logoCropperImage"
                         src="{{ ($merchant->logo_original ?: $merchant->logo) ? asset('storage/' . ($merchant->logo_original ?: $merchant->logo)) : '' }}"
                         alt="{{ $merchant->name }} logo"
                         draggable="false"
                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; pointer-events: none; user-select: none; -webkit-user-drag: none;">
                </div>

                <div id="logoZoomWrapper" style="display: {{ ($merchant->logo_original ?: $merchant->logo) ? 'flex' : 'none' }}; align-items: center; gap: 0.75rem; max-width: 460px; margin-top: 0.75rem;">
                    <label for="logoZoom" style="margin: 0; font-size: 13px; color: var(--text-secondary); white-space: nowrap;">Zoom</label>
                    <input type="range" id="logoZoom" min="100" max="300" step="5" value="{{ old('logo_crop_zoom', $merchant->logo_crop_zoom ?? 100) }}"
                           style="flex: 1; padding: 0; border: none; background: transparent; box-shadow: none; height: auto; cursor: pointer; accent-color: var(--color-primary-medium);">
                    <span id="logoZoomValue" style="font-size: 13px; color: var(--text-secondary); min-width: 44px; text-align: right;">{{ old('logo_crop_zoom', $merchant->logo_crop_zoom ?? 100) }}%</span>
                </div>

                <input type="hidden" name="logo_position" id="logoPosition" value="{{ old('logo_position', $merchant->logo_position ?? '50% 50%') }}">
                <input type="hidden" name="logo_offset" id="logoOffset" value="{{ old('logo_offset', $merchant->logo_offset ?? '0% 0%') }}">
                <input type="hidden" name="logo_zoom" id="logoZoomDisplay" value="{{ old('logo_zoom', $merchant->logo_zoom ?? 100) }}">
                <input type="hidden" name="logo_crop_zoom" id="logoCropZoom" value="{{ old('logo_crop_zoom', $merchant->logo_crop_zoom ?? 100) }}">
                <input type="hidden" name="logo_crop_x" id="logoCropX" value="{{ old('logo_crop_x', $merchant->logo_crop_x ?? 50) }}">
                <input type="hidden" name="logo_crop_y" id="logoCropY" value="{{ old('logo_crop_y', $merchant->logo_crop_y ?? 50) }}">
                <input type="file" id="merchant_logo" name="merchant_logo" accept="image/*,.svg">
                <input type="file" id="merchant_logo_original" name="logo_original" accept="image/*,.svg" hidden>
                <small>Max 2MB. Formats: JPG, PNG, GIF, SVG. The cropped result is saved when you click Save Changes.</small>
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

@endsection

@push('scripts')
<script>
    (() => {
        const cropper = document.getElementById('logoCropper');
        const image = document.getElementById('logoCropperImage');
        const positionInput = document.getElementById('logoPosition');
        const offsetInput = document.getElementById('logoOffset');
        const displayZoomInput = document.getElementById('logoZoomDisplay');
        const cropZoomInput = document.getElementById('logoCropZoom');
        const cropXInput = document.getElementById('logoCropX');
        const cropYInput = document.getElementById('logoCropY');
        const zoomInput = document.getElementById('logoZoom');
        const zoomValue = document.getElementById('logoZoomValue');
        const zoomWrapper = document.getElementById('logoZoomWrapper');
        const fileInput = document.getElementById('merchant_logo');
        const originalInput = document.getElementById('merchant_logo_original');
        const form = fileInput ? fileInput.form : null;

        if (!cropper || !image || !form) {
            return;
        }

        const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
        const viewSize = () => {
            const box = cropper.getBoundingClientRect();

            return { width: box.width, height: box.height };
        };

        // Image box in preview pixels: baseW/baseH is the cover size, L/T its top-left.
        const state = { zoom: 1, left: 0, top: 0, baseW: 0, baseH: 0 };
        const pointers = new Map();
        let drag = null;
        let pinch = null;
        let resetOnLoad = false;
        let dirty = false;
        let submitting = false;
        let objectUrl = null;

        const readStoredCrop = () => {
            const px = parseFloat(cropXInput?.value);
            const py = parseFloat(cropYInput?.value);

            return {
                x: clamp(Number.isFinite(px) ? px : 50, 0, 100),
                y: clamp(Number.isFinite(py) ? py : 50, 0, 100),
                zoom: clamp(parseInt(cropZoomInput?.value, 10) || 100, 100, 300) / 100,
            };
        };

        const clampState = () => {
            const { width, height } = viewSize();

            state.left = clamp(state.left, width - state.baseW * state.zoom, 0);
            state.top = clamp(state.top, height - state.baseH * state.zoom, 0);
        };

        const render = () => {
            image.style.width = `${state.baseW * state.zoom}px`;
            image.style.height = `${state.baseH * state.zoom}px`;
            image.style.left = `${state.left}px`;
            image.style.top = `${state.top}px`;

            const percent = Math.round(state.zoom * 100);
            zoomInput.value = percent;
            zoomValue.textContent = `${percent}%`;
        };

        const markDirty = () => {
            dirty = true;
        };

        const writeCropFields = () => {
            if (!cropZoomInput || !cropXInput || !cropYInput || !state.baseW) {
                return;
            }

            const { width, height } = viewSize();
            const zoom = state.zoom;
            const focusX = clamp(((width / 2 - state.left) / (state.baseW * zoom)) * 100, 0, 100);
            const focusY = clamp(((height / 2 - state.top) / (state.baseH * zoom)) * 100, 0, 100);

            cropZoomInput.value = String(Math.round(zoom * 100));
            cropXInput.value = String(Math.round(focusX * 100) / 100);
            cropYInput.value = String(Math.round(focusY * 100) / 100);
        };

        const setup = (reset) => {
            const naturalWidth = image.naturalWidth || 1;
            const naturalHeight = image.naturalHeight || 1;
            const { width, height } = viewSize();
            const cover = Math.max(width / naturalWidth, height / naturalHeight);

            state.baseW = naturalWidth * cover;
            state.baseH = naturalHeight * cover;

            if (reset) {
                state.zoom = 1;
                state.left = (width - state.baseW) / 2;
                state.top = (height - state.baseH) / 2;
            } else {
                const crop = readStoredCrop();
                state.zoom = crop.zoom;
                state.left = width / 2 - (crop.x / 100) * state.baseW * state.zoom;
                state.top = height / 2 - (crop.y / 100) * state.baseH * state.zoom;
            }

            clampState();
            render();
        };

        // Keep the content under the focal point in place while zooming.
        const setZoom = (nextZoom, focalX, focalY) => {
            const { width, height } = viewSize();
            nextZoom = clamp(nextZoom, 1, 3);
            focalX = focalX === undefined ? width / 2 : focalX;
            focalY = focalY === undefined ? height / 2 : focalY;

            if (Math.abs(nextZoom - state.zoom) < 0.0001) {
                render();

                return;
            }

            const pointX = (focalX - state.left) / state.zoom;
            const pointY = (focalY - state.top) / state.zoom;
            state.zoom = nextZoom;
            state.left = focalX - pointX * nextZoom;
            state.top = focalY - pointY * nextZoom;
            clampState();
            render();
            markDirty();
        };

        const onImageReady = () => {
            if (!image.naturalWidth) {
                return;
            }

            const wasNewFile = resetOnLoad;
            setup(resetOnLoad);
            resetOnLoad = false;
            dirty = wasNewFile;
        };

        image.addEventListener('load', onImageReady);
        cropper.addEventListener('dragstart', (event) => event.preventDefault());

        if (image.complete && image.naturalWidth) {
            onImageReady();
        }

        zoomInput.addEventListener('input', () => {
            setZoom((parseInt(zoomInput.value, 10) || 100) / 100);
        });

        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];

            if (!file) {
                return;
            }

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            objectUrl = URL.createObjectURL(file);
            resetOnLoad = true;
            dirty = true;
            positionInput.value = '50% 50%';
            offsetInput.value = '0% 0%';
            image.src = objectUrl;
            cropper.style.display = 'block';
            zoomWrapper.style.display = 'flex';

            if (originalInput && typeof DataTransfer !== 'undefined') {
                const transfer = new DataTransfer();
                transfer.items.add(file);

                try {
                    originalInput.files = transfer.files;
                } catch (error) {
                    // Leave the original field empty; the server keeps the previous original.
                }
            }
        });

        const startDrag = (pointerId, x, y) => {
            drag = { id: pointerId, x, y, left: state.left, top: state.top };
        };

        cropper.addEventListener('pointerdown', (event) => {
            if (!image.naturalWidth) {
                return;
            }

            event.preventDefault();
            cropper.setPointerCapture(event.pointerId);
            pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
            cropper.style.cursor = 'grabbing';

            if (pointers.size === 1) {
                startDrag(event.pointerId, event.clientX, event.clientY);

                return;
            }

            drag = null;
            const [first, second] = [...pointers.values()];
            const box = cropper.getBoundingClientRect();
            const midX = (first.x + second.x) / 2 - box.left;
            const midY = (first.y + second.y) / 2 - box.top;

            pinch = {
                distance: Math.hypot(first.x - second.x, first.y - second.y) || 1,
                zoom: state.zoom,
                pointX: (midX - state.left) / state.zoom,
                pointY: (midY - state.top) / state.zoom,
            };
        });

        cropper.addEventListener('pointermove', (event) => {
            if (!pointers.has(event.pointerId)) {
                return;
            }

            pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

            if (pointers.size >= 2 && pinch) {
                const [first, second] = [...pointers.values()];
                const distance = Math.hypot(first.x - second.x, first.y - second.y) || 1;
                const box = cropper.getBoundingClientRect();
                const midX = (first.x + second.x) / 2 - box.left;
                const midY = (first.y + second.y) / 2 - box.top;

                state.zoom = clamp(pinch.zoom * (distance / pinch.distance), 1, 3);
                state.left = midX - pinch.pointX * state.zoom;
                state.top = midY - pinch.pointY * state.zoom;
                clampState();
                render();
                markDirty();

                return;
            }

            if (drag && drag.id === event.pointerId) {
                state.left = drag.left + (event.clientX - drag.x);
                state.top = drag.top + (event.clientY - drag.y);
                clampState();
                render();
                markDirty();
            }
        });

        const endPointer = (event) => {
            pointers.delete(event.pointerId);

            if (pointers.size < 2) {
                pinch = null;
            }

            if (pointers.size === 0) {
                drag = null;
                cropper.style.cursor = 'grab';
            } else if (pointers.size === 1) {
                const [pointerId, point] = [...pointers.entries()][0];
                startDrag(pointerId, point.x, point.y);
            }
        };

        ['pointerup', 'pointercancel'].forEach((eventName) => {
            cropper.addEventListener(eventName, endPointer);
        });

        cropper.addEventListener('wheel', (event) => {
            if (!image.naturalWidth) {
                return;
            }

            event.preventDefault();
            const box = cropper.getBoundingClientRect();
            const factor = Math.exp(-event.deltaY * 0.0015);
            setZoom(state.zoom * factor, event.clientX - box.left, event.clientY - box.top);
        }, { passive: false });

        cropper.addEventListener('keydown', (event) => {
            const steps = {
                ArrowLeft: [10, 0],
                ArrowRight: [-10, 0],
                ArrowUp: [0, 10],
                ArrowDown: [0, -10],
            };
            const step = steps[event.key];

            if (!step) {
                return;
            }

            event.preventDefault();
            state.left += step[0];
            state.top += step[1];
            clampState();
            render();
            markDirty();
        });

        // Replace the upload with the exact 2:1 crop shown in the preview.
        form.addEventListener('submit', (event) => {
            if (!dirty || submitting || !image.naturalWidth || !state.baseW) {
                return;
            }

            event.preventDefault();
            submitting = true;
            writeCropFields();

            const { width, height } = viewSize();
            const displayScale = (state.baseW * state.zoom) / image.naturalWidth;
            const sourceX = clamp(-state.left / displayScale, 0, image.naturalWidth);
            const sourceY = clamp(-state.top / displayScale, 0, image.naturalHeight);
            const sourceWidth = Math.min(width / displayScale, image.naturalWidth - sourceX);
            const sourceHeight = Math.min(height / displayScale, image.naturalHeight - sourceY);
            let isPng = fileInput.files[0]
                ? fileInput.files[0].type === 'image/png'
                : /\.(png|gif|svg)(\?|$)/i.test(image.src);
            const maxWidth = isPng ? 1200 : 1600;
            const canvas = document.createElement('canvas');

            canvas.width = Math.max(1, Math.min(maxWidth, Math.round(sourceWidth)));
            canvas.height = Math.max(1, Math.round(canvas.width * (height / width)));

            const context = canvas.getContext('2d');

            if (!isPng) {
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
            }

            context.drawImage(image, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);

            const submitForm = () => form.submit();

            const finish = (blob) => {
                if (!blob || typeof DataTransfer === 'undefined') {
                    submitForm();

                    return;
                }

                const png = blob.type === 'image/png';
                const transfer = new DataTransfer();
                transfer.items.add(new File([blob], png ? 'logo-crop.png' : 'logo-crop.jpg', { type: blob.type }));

                try {
                    fileInput.files = transfer.files;
                } catch (error) {
                    submitForm();

                    return;
                }

                // The uploaded file is already cropped, so remove the old CSS offset.
                positionInput.value = '50% 50%';
                offsetInput.value = '0% 0%';
                zoomInput.value = 100;
                if (displayZoomInput) {
                    displayZoomInput.value = '100';
                }
                submitForm();
            };

            canvas.toBlob((blob) => {
                if (blob && blob.size > 1.9 * 1024 * 1024) {
                    // Keep the upload under the server's 2MB limit.
                    context.globalCompositeOperation = 'destination-over';
                    context.fillStyle = '#ffffff';
                    context.fillRect(0, 0, canvas.width, canvas.height);
                    isPng = false;
                    canvas.toBlob(finish, 'image/jpeg', 0.85);

                    return;
                }

                finish(blob);
            }, isPng ? 'image/png' : 'image/jpeg', 0.92);
        });
    })();
</script>
@endpush