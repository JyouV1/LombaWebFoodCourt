@extends('layouts.merchant')

@php
    $activeTab = request()->segment(3) ?? 'profile';
    $isProfile = $activeTab === 'profile';
    $isInfo = $activeTab === 'info';
    $isPassword = $activeTab === 'password';
@endphp

@section('title', 'Admin Foodstall - ' . ($isProfile ? 'Profile' : ($isInfo ? 'Foodstall Information' : 'Password')))
@section('page-title', $isProfile ? 'Profile' : ($isInfo ? 'Foodstall Information' : 'Password'))
@section('breadcrumb', 'Account / ' . ($isProfile ? 'Profile' : ($isInfo ? 'Foodstall Information' : 'Password')))

@section('content')
<div class="sa-page-head">
    <h2 class="sa-page-title">{{ $isProfile ? 'Profile' : ($isInfo ? 'Foodstall Information' : 'Password') }}</h2>
</div>

@if(session('success'))
<div class="sa-alert sa-alert-success" role="status">
    {{ session('success') }}
</div>
@endif

@if($errors->any() && !$isPassword)
<div class="sa-alert sa-alert-error" role="alert">
    <ul style="margin: 0; padding-left: 18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($isProfile)
<!-- Profile Tab -->
<div class="sa-card" style="max-width: 600px;">
    <div class="sa-card-header">
        <h2 class="sa-card-title">Profile Information</h2>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="sa-field" style="text-align: center; margin-bottom: 24px;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0, 105, 137, 0.1); color: var(--sa-primary); display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; margin: 0 auto 12px;">{{ strtoupper(auth()->user()->name[0]) }}</div>
                <strong style="font-size: 16px; color: var(--sa-text);">{{ auth()->user()->name }}</strong>
                <div style="margin-top: 4px; font-size: 13px; color: var(--sa-muted);">Admin Foodstall</div>
                <div style="margin-top: 2px; font-size: 12px; color: var(--sa-muted);">{{ auth()->user()->email }}</div>
            </div>

            <hr style="margin: 16px 0; border: none; border-top: 1px solid var(--sa-border-soft);">

            <div class="sa-field">
                <label for="name">Full Name <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/User-Account.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required class="sa-input" placeholder="Full name" style="padding-left: 40px;">
                </div>
                @error('name')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-field">
                <label for="email">Email <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/Email.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="sa-input" placeholder="email@foodstall.com" style="padding-left: 40px;">
                </div>
                @error('email')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

<<<<<<< HEAD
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
=======
            <div class="sa-form-actions">
                <button type="submit" class="sa-btn sa-btn-primary" style="flex: 1;">
                    <img src="{{ asset('icons/Save.svg') }}" alt="Save" width="17" height="17">
                    Save Profile
                </button>
>>>>>>> 73885c3 (fix bug)
            </div>
        </form>
    </div>
</div>
@elseif($isInfo)
<!-- Foodstall Information Tab -->
<div class="sa-card" style="max-width: 800px;">
    <div class="sa-card-header">
        <h2 class="sa-card-title">Foodstall Information</h2>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.info.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <section style="margin-bottom: 32px;">
                <h3 style="font-size: 14px; font-weight: 600; color: var(--sa-text); margin-bottom: 16px;">Foodstall Identity</h3>
                
                <div class="sa-field">
                    <label for="merchant_name">Foodstall Name <span style="color: var(--sa-danger);">*</span></label>
                    <div style="position: relative;">
                        <img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                        <input type="text" id="merchant_name" name="merchant_name" value="{{ old('merchant_name', $merchant->name) }}" required class="sa-input" placeholder="e.g., Warung Makmur" style="padding-left: 40px;">
                    </div>
                    @error('merchant_name')
                        <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sa-field">
                    <label for="merchant_description">Description</label>
                    <textarea id="merchant_description" name="merchant_description" class="sa-textarea" placeholder="Describe your foodstall, specialties, or unique selling points...">{{ old('merchant_description', $merchant->description) }}</textarea>
                </div>

                <div class="sa-field">
                    <label for="merchant_logo">Foodstall Logo / Banner</label>
                    @include('partials.image-cropper', [
                        'cropperId' => 'merchantLogoCropper',
                        'inputId' => 'merchant_logo',
                        'inputName' => 'merchant_logo',
                        'imageUrl' => $merchant->logo ? asset('storage/' . $merchant->logo) : null,
                        'alt' => $merchant->name . ' logo',
                        'aspect' => '2 / 1',
                        'maxWidth' => 1200,
                        'filePrefix' => 'merchant',
                        'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                    ])
                    <span class="sa-hint">Max 2MB, formats: JPG, PNG, GIF, SVG. The cropped result is saved when you click Save Changes.</span>
                </div>
            </section>

            <hr style="margin: 16px 0; border: none; border-top: 1px solid var(--sa-border-soft);">

            <section style="margin-bottom: 32px;">
                <h3 style="font-size: 14px; font-weight: 600; color: var(--sa-text); margin-bottom: 16px;">Location & Booth</h3>
                
                <div class="sa-form-grid">
                    <div class="sa-field">
                        <label for="location">Location / Area</label>
                        <div style="position: relative;">
                            <img src="{{ asset('icons/Location.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                            <input type="text" id="location" name="location" value="{{ old('location', $merchant->location ?? '') }}" class="sa-input" placeholder="e.g., Blok A, Lantai 1" style="padding-left: 40px;">
                        </div>
                    </div>

                    <div class="sa-field">
                        <label for="booth_number">Booth / Stall Number</label>
                        <div style="position: relative;">
                            <img src="{{ asset('icons/Table.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                            <input type="text" id="booth_number" name="booth_number" value="{{ old('booth_number', $merchant->booth_number ?? '') }}" class="sa-input" placeholder="e.g., A-12" style="padding-left: 40px;">
                        </div>
                    </div>
                </div>

                <div class="sa-field">
                    <label for="address">Full Address</label>
                    <textarea id="address" name="address" class="sa-textarea" rows="3" placeholder="Complete address including landmarks...">{{ old('address', $merchant->address ?? '') }}</textarea>
                </div>
            </section>

            <hr style="margin: 16px 0; border: none; border-top: 1px solid var(--sa-border-soft);">

            <section>
                <h3 style="font-size: 14px; font-weight: 600; color: var(--sa-text); margin-bottom: 16px;">Operating Hours</h3>
                
                <div class="sa-form-grid">
                    <div class="sa-field">
                        <label for="open_time">Open Time</label>
                        <div style="position: relative;">
                            <img src="{{ asset('icons/Time.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                            <input type="time" id="open_time" name="open_time" value="{{ old('open_time', $merchant->open_time ? substr($merchant->open_time, 0, 5) : '') }}" class="sa-input" style="padding-left: 40px;">
                        </div>
                    </div>

                    <div class="sa-field">
                        <label for="close_time">Close Time</label>
                        <div style="position: relative;">
                            <img src="{{ asset('icons/Time.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                            <input type="time" id="close_time" name="close_time" value="{{ old('close_time', $merchant->close_time ? substr($merchant->close_time, 0, 5) : '') }}" class="sa-input" style="padding-left: 40px;">
                        </div>
                    </div>
                </div>

                <div class="sa-field">
                    <label class="sa-checkbox-row" style="cursor: pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $merchant->is_active ?? true) ? 'checked' : '' }} style="width: auto; margin-right: 8px;">
                        Foodstall is active and accepting orders
                    </label>
                </div>
            </section>

            <div class="sa-form-actions" style="margin-top: 24px;">
                <button type="submit" class="sa-btn sa-btn-primary" style="flex: 1;">
                    <img src="{{ asset('icons/Save.svg') }}" alt="Save" width="17" height="17">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@else
<!-- Password Tab -->
<div class="sa-card" style="max-width: 480px;">
    <div class="sa-card-header">
        <div style="display: flex; align-items: center; gap: 10px; justify-content: center; margin-bottom: 8px;">
            <img src="{{ asset('icons/Password.svg') }}" alt="Password" width="26" height="26" style="color: var(--sa-primary);">
        </div>
        <h2 class="sa-card-title" style="text-align: center;">Change Password</h2>
        <p class="sa-card-subtitle" style="text-align: center;">Update the sign-in password for your Admin Foodstall account.</p>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            @if($errors->any())
            <div class="sa-alert sa-alert-error" role="alert" style="margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="sa-field">
                <label for="current_password">Current Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/Password.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="password" id="current_password" name="current_password" required class="sa-input @error('current_password') input-error @enderror" placeholder="Enter current password" style="padding-left: 40px;" autocomplete="current-password">
                </div>
                @error('current_password')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-field">
                <label for="new_password">New Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/Password.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="password" id="new_password" name="new_password" required minlength="8" class="sa-input @error('new_password') input-error @enderror" placeholder="Minimum 8 characters" style="padding-left: 40px;" autocomplete="new-password">
                </div>
                @error('new_password')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
                <span class="sa-hint">Minimum 8 characters</span>
            </div>

            <div class="sa-field">
                <label for="new_password_confirmation">Confirm New Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <img src="{{ asset('icons/Password.svg') }}" alt="" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--sa-muted); pointer-events: none;">
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" class="sa-input @error('new_password') input-error @enderror" placeholder="Re-enter new password" style="padding-left: 40px;" autocomplete="new-password">
                </div>
                @error('new_password_confirmation')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-form-actions" style="margin-top: 24px;">
                <button type="submit" class="sa-btn sa-btn-primary" style="flex: 1;">
                    <img src="{{ asset('icons/Password.svg') }}" alt="Update" width="17" height="17">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
<<<<<<< HEAD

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
=======
@endif
@endsection
>>>>>>> 73885c3 (fix bug)
