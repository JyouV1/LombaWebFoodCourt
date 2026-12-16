@extends('layouts.app')

@section('title', 'Login - FoodCourt Management')

@push('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-medium) 50%, var(--color-primary-light) 100%);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .login-container {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-xl);
        padding: 48px;
        max-width: 1000px;
        width: 90%;
        box-shadow: var(--shadow-xl);
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 32px;
    }

    .back-arrow {
        background: var(--color-bg-tertiary);
        width: 48px;
        height: 48px;
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        color: var(--color-text-secondary);
        transition: all var(--transition-fast);
        font-size: 1.5rem;
    }

    .back-arrow:hover {
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        color: var(--color-text-on-primary);
        transform: translateX(-4px);
    }

    .login-title {
        font-size: 24px;
        color: var(--color-text-primary);
        font-weight: 700;
    }

    .login-content {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 48px;
        align-items: start;
    }

    .role-selector {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .role-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 24px;
        border: 3px solid var(--color-border-light);
        border-radius: var(--radius-xl);
        cursor: pointer;
        transition: all var(--transition-base);
        background: var(--color-bg-tertiary);
        position: relative;
        overflow: hidden;
    }

    .role-option::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(1, 167, 194, 0.1), transparent);
        transition: left 0.5s;
    }

    .role-option:hover::before {
        left: 100%;
    }

    .role-option:hover {
        border-color: var(--color-primary-light);
        transform: translateY(-4px) scale(1.02);
        box-shadow: var(--shadow-lg);
    }

    .role-option.active {
        border-color: var(--color-primary-medium);
        background: linear-gradient(135deg, #E0F4F9 0%, rgba(1, 167, 194, 0.15) 100%);
        box-shadow: var(--shadow-md);
        transform: scale(1.03);
    }

    .role-icon {
        width: 80px;
        height: 80px;
        background: var(--color-bg-secondary);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 12px;
        transition: all var(--transition-base);
        box-shadow: var(--shadow-sm);
        color: var(--color-primary-medium);
    }

    .role-option:hover .role-icon {
        transform: rotate(8deg) scale(1.1);
    }

    .role-option.active .role-icon {
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        color: var(--color-text-on-primary);
        transform: scale(1.15);
        box-shadow: 0 8px 25px rgba(1, 167, 194, 0.3);
    }

    .role-name {
        font-weight: 700;
        font-size: 15px;
        color: var(--color-text-primary);
        transition: all var(--transition-fast);
        margin-bottom: 4px;
    }

    .role-option.active .role-name {
        color: var(--color-primary-medium);
    }

    .role-desc {
        font-size: 12px;
        color: var(--color-text-muted);
        text-align: center;
    }

    .login-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: var(--color-text-secondary);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group input {
        padding: 14px 18px;
        font-size: 15px;
        color: var(--color-text-primary);
        background: var(--color-bg-tertiary);
        border: 2px solid var(--color-border);
        border-radius: var(--radius-full);
        transition: all var(--transition-fast);
    }

    .form-group input::placeholder {
        color: var(--color-text-muted);
    }

    .form-group input:hover {
        border-color: var(--color-secondary);
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--color-primary-light);
        background: var(--color-bg-secondary);
        box-shadow: 0 0 0 3px #E0F4F9;
        transform: translateY(-2px);
    }

    .form-group input.error {
        border-color: var(--color-error);
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 50px;
        width: 100%;
    }

    .password-toggle {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        color: var(--color-text-muted);
        border-radius: var(--radius-md);
        transition: color var(--transition-fast), background var(--transition-fast);
    }

    .password-toggle:hover {
        color: var(--color-primary-medium);
        background: #E0F4F9;
    }

    .login-button {
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        color: var(--color-text-on-primary);
        padding: 16px 32px;
        border: none;
        border-radius: var(--radius-full);
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all var(--transition-fast);
        margin-top: 8px;
        box-shadow: 0 6px 20px rgba(1, 167, 194, 0.3);
    }

    .login-button:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(1, 167, 194, 0.4);
    }

    .login-button:active:not(:disabled) {
        transform: translateY(-1px);
    }

    .login-button:disabled {
        background: var(--color-secondary);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .error-message {
        background: #FEF2F2;
        color: #991B1B;
        padding: 16px 20px;
        border-radius: var(--radius-lg);
        border: 2px solid #FECACA;
        margin-bottom: 24px;
        animation: shake 0.5s;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }

    .error-icon {
        flex-shrink: 0;
    }

    .info-box {
        background: #E0F4F9;
        border: 1px solid #B3E5FC;
        border-radius: var(--radius-lg);
        padding: 20px;
        margin-top: 24px;
    }

    .info-box-title {
        font-weight: 700;
        color: var(--color-primary-medium);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-box-list {
        font-size: 13px;
        color: var(--color-text-secondary);
        line-height: 1.8;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .info-box-list li {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-box-list li::before {
        content: '';
        width: 6px;
        height: 6px;
        background: var(--color-primary-light);
        border-radius: 50%;
        flex-shrink: 0;
    }

    @media (max-width: 968px) {
        .login-content {
            grid-template-columns: 1fr;
        }
        
        .role-selector {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .role-option {
            min-width: 140px;
        }
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 32px 24px;
        }
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="login-header">
        <a href="{{ route('home') }}" class="back-arrow" aria-label="Kembali ke beranda">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="login-title">Masuk ke FoodCourt Management</div>
    </div>

    @if($errors->any())
    <div class="error-message">
        <svg class="error-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <div>
            <strong>Login Gagal!</strong><br>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" id="loginForm">
        @csrf
        <div class="login-content">
            <div class="role-selector">
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'merchant') }}">
                
                <div class="role-option {{ old('role', 'merchant') == 'merchant' ? 'active' : '' }}" onclick="selectRole('merchant')" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectRole('merchant')}">
                    <div class="role-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c1.918 0 3.52 1.35 3.91 3.151a4 4 0 0 1 2.09 7.723l0 7.126h-12v-7.126a4 4 0 1 1 2.092 -7.723a4 4 0 0 1 3.908 -3.151"/><path d="M6.161 17.009l11.839 -.009"/></svg>
                    </div>
                    <div class="role-name">Foodstall</div>
                    <div class="role-desc">Kelola menu, pesanan, dan laporan penjualan</div>
                </div>

                <div class="role-option {{ old('role') == 'owner' ? 'active' : '' }}" onclick="selectRole('owner')" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectRole('owner')}">
                    <div class="role-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    </div>
                    <div class="role-name">Food Court</div>
                    <div class="role-desc">Kelola merchant, meja, dan pengaturan food court</div>
                </div>

                <div class="role-option {{ old('role') == 'superadmin' ? 'active' : '' }}" onclick="selectRole('superadmin')" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectRole('superadmin')}">
                    <div class="role-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h2.5"/><path d="M17.001 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19.001 15.5v1.5"/><path d="M19.001 21v1.5"/><path d="M22.032 17.25l-1.299 .75"/><path d="M17.27 20l-1.3 .75"/><path d="M15.97 17.25l1.3 .75"/><path d="M20.733 20l1.3 .75"/></svg>
                    </div>
                    <div class="role-name">Administrator</div>
                    <div class="role-desc">Akses penuh ke semua data dan pengaturan sistem</div>
                </div>
            </div>

            <div class="login-form">
                <div class="form-group">
                    <label for="email">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/></svg>
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="admin@foodcourt.com"
                        required 
                        autofocus
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>
                        Password
                    </label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" id="togglePassword" class="password-toggle" aria-label="Tampilkan password">
                            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M21 12c-2.4 4-6.6 7-11 7c-4.4 0-8.6-3-11-7c2.4-4 6.6-7 11-7c1.5 0 3 .3 4.3.8"/></svg>
                            <svg id="eyeClosed" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M21 12c-2.4 4-6.6 7-11 7c-4.4 0-8.6-3-11-7c2.4-4 6.6-7 11-7c1.5 0 3 .3 4.3.8"/><path d="M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>

                <div style="text-align: right; margin-top: -12px;">
                    <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 600; color: var(--color-primary-medium); text-decoration: none;">Lupa password?</a>
                </div>

                @if (session('status'))
                    <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: var(--radius-lg); font-size: 13px;">
                        {{ session('status') }}
                    </div>
                @endif

                <button type="submit" class="login-button">Masuk Sekarang</button>
            </div>
        </div>
    </form>

    <div class="info-box">
        <div class="info-box-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
            Informasi Akun
        </div>
        <ul class="info-box-list">
            <li>Customer tidak perlu login untuk memesan makanan</li>
            <li>Akun Foodstall & Food Court hanya bisa dibuat oleh Administrator</li>
            <li>Akun Administrator sudah tersedia di database (tidak bisa didaftarkan)</li>
            <li>Gunakan kredensial demo di bawah untuk testing</li>
        </ul>
    </div>

    <div class="info-box" style="margin-top: 16px; background: #FFF8E1; border-color: #FFE082;">
        <div class="info-box-title" style="color: var(--color-warning);">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Kredensial Demo (password: password)
        </div>
        <ul class="info-box-list">
            <li><strong>Superadmin:</strong> admin@courtorder.com</li>
            <li><strong>Owner Jakarta:</strong> owner.jakarta@courtorder.com</li>
            <li><strong>Owner Jogja:</strong> owner.jogja@courtorder.com</li>
            <li><strong>Merchant KFC:</strong> kfc@courtorder.com</li>
            <li><strong>Merchant Truffle:</strong> truffle@courtorder.com</li>
            <li><strong>Merchant Padang:</strong> padang@courtorder.com</li>
            <li><strong>Merchant Bakso:</strong> bakso@courtorder.com</li>
            <li><strong>Merchant Sate:</strong> sate@courtorder.com</li>
        </ul>
    </div>
</div>

@push('scripts')
<script>
    function selectRole(role) {
        // Update hidden input
        document.getElementById('roleInput').value = role;
        
        // Update visual selection
        document.querySelectorAll('.role-option').forEach(option => {
            option.classList.remove('active');
        });
        event.currentTarget.classList.add('active');
    }

    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (togglePassword) {
        togglePassword.addEventListener('click', () => {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            eyeOpen.style.display = isVisible ? 'block' : 'none';
            eyeClosed.style.display = isVisible ? 'none' : 'block';
        });
    }

    // Form validation feedback
    const form = document.getElementById('loginForm');
    const inputs = form.querySelectorAll('input[name="email"], input[name="password"]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', () => {
            if (input.value.trim() === '') {
                input.classList.add('error');
            } else {
                input.classList.remove('error');
            }
        });
        
        input.addEventListener('input', () => {
            if (input.classList.contains('error') && input.value.trim() !== '') {
                input.classList.remove('error');
            }
        });
    });
</script>
@endpush
@endsection