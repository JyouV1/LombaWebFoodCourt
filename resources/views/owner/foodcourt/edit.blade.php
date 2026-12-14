@extends('layouts.dashboard')

@section('title', 'Edit Food Court - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Restaurant.svg') }}" alt="Merchants" width="20" height="20">
    </span>
    <span>Merchants</span>
</a>
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/edit.svg') }}" alt="Settings" width="20" height="20">
    </span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Food Court</h1>
    <div class="header-actions">
        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline">← Back to Dashboard</a>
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
        <h2 class="card-title">Food Court Information</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('owner.foodcourt.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Food Court Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $foodcourt->name) }}" required>
            </div>

            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" id="location" name="location" value="{{ old('location', $foodcourt->location) }}" required>
                <small>e.g., Jakarta, Jogja, Surabaya</small>
            </div>

            <div class="form-group">
                <label for="address">Full Address</label>
                <textarea id="address" name="address" rows="4">{{ old('address', $foodcourt->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $foodcourt->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="banner_image">Food Court Photo</label>
                <p style="color: var(--text-secondary); font-size: 13px; margin-bottom: 0.5rem;">
                    Drag to position, pinch or scroll to zoom, then save.
                </p>

                <div id="bannerCropper"
                     role="img"
                     tabindex="0"
                     aria-label="Food court photo preview, drag to reposition and scroll to zoom"
                     style="position: relative; width: 100%; max-width: 460px; aspect-ratio: 4 / 3; overflow: hidden; border-radius: var(--radius-md); background: var(--color-bg-tertiary); box-shadow: var(--shadow-sm); cursor: grab; touch-action: none; user-select: none; {{ $foodcourt->banner_image ? '' : 'display: none;' }}">
                    <img id="bannerCropperImage"
                         src="{{ $foodcourt->banner_image ? asset('storage/' . $foodcourt->banner_image) : '' }}"
                         alt="{{ $foodcourt->name }} photo"
                         draggable="false"
                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; pointer-events: none; user-select: none; -webkit-user-drag: none;">
                </div>

                <div id="bannerZoomWrapper" style="display: {{ $foodcourt->banner_image ? 'flex' : 'none' }}; align-items: center; gap: 0.75rem; max-width: 460px; margin-top: 0.75rem;">
                    <label for="bannerZoom" style="margin: 0; font-size: 13px; color: var(--text-secondary); white-space: nowrap;">Zoom</label>
                    <input type="range" id="bannerZoom" min="100" max="300" step="5" value="100"
                           style="flex: 1; padding: 0; border: none; background: transparent; box-shadow: none; height: auto; cursor: pointer; accent-color: var(--color-primary-medium);">
                    <span id="bannerZoomValue" style="font-size: 13px; color: var(--text-secondary); min-width: 44px; text-align: right;">100%</span>
                </div>

                <input type="file" id="banner_image" name="banner_image" accept="image/*">
                <small>Max 2MB, formats: JPG, PNG, GIF. The cropped photo is saved when you click Update Food Court.</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Food Court</button>
                <a href="{{ route('owner.dashboard') }}" class="btn btn-outline" style="flex: 1;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h2 class="card-title">Change Password</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('owner.account.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="@error('current_password') input-error @enderror">
            </div>

            <div class="form-group">
                <label for="new_password">New Password *</label>
                <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password" class="@error('new_password') input-error @enderror">
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password *</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" autocomplete="new-password" class="@error('new_password') input-error @enderror">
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
        const cropper = document.getElementById('bannerCropper');
        const image = document.getElementById('bannerCropperImage');
        const zoomInput = document.getElementById('bannerZoom');
        const zoomValue = document.getElementById('bannerZoomValue');
        const zoomWrapper = document.getElementById('bannerZoomWrapper');
        const fileInput = document.getElementById('banner_image');
        const form = fileInput ? fileInput.form : null;

        if (!cropper || !image || !form) {
            return;
        }

        const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
        const viewSize = () => {
            const box = cropper.getBoundingClientRect();

            return { width: box.width, height: box.height };
        };

        // Image box in preview pixels: baseW/baseH is the cover size, left/top its top-left.
        const state = { zoom: 1, left: 0, top: 0, baseW: 0, baseH: 0 };
        const pointers = new Map();
        let drag = null;
        let pinch = null;
        let resetOnLoad = false;
        let dirty = false;
        let submitting = false;
        let objectUrl = null;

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

        const setup = () => {
            const naturalWidth = image.naturalWidth || 1;
            const naturalHeight = image.naturalHeight || 1;
            const { width, height } = viewSize();
            const cover = Math.max(width / naturalWidth, height / naturalHeight);

            state.baseW = naturalWidth * cover;
            state.baseH = naturalHeight * cover;
            state.zoom = 1;
            state.left = (width - state.baseW) / 2;
            state.top = (height - state.baseH) / 2;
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
            setup();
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
            image.src = objectUrl;
            cropper.style.display = 'block';
            zoomWrapper.style.display = 'flex';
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

        // Replace the upload with the exact 4:3 crop shown in the preview.
        form.addEventListener('submit', (event) => {
            if (!dirty || submitting || !image.naturalWidth || !state.baseW) {
                return;
            }

            event.preventDefault();
            submitting = true;

            const { width, height } = viewSize();
            const displayScale = (state.baseW * state.zoom) / image.naturalWidth;
            const sourceX = clamp(-state.left / displayScale, 0, image.naturalWidth);
            const sourceY = clamp(-state.top / displayScale, 0, image.naturalHeight);
            const sourceWidth = Math.min(width / displayScale, image.naturalWidth - sourceX);
            const sourceHeight = Math.min(height / displayScale, image.naturalHeight - sourceY);
            let isPng = fileInput.files[0]
                ? fileInput.files[0].type === 'image/png'
                : /\.(png|gif)(\?|$)/i.test(image.src);
            const canvas = document.createElement('canvas');

            canvas.width = Math.max(1, Math.min(1200, Math.round(sourceWidth)));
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
                transfer.items.add(new File([blob], png ? 'foodcourt-crop.png' : 'foodcourt-crop.jpg', { type: blob.type }));

                try {
                    fileInput.files = transfer.files;
                } catch (error) {
                    submitForm();

                    return;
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