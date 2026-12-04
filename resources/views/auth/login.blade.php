@extends('layouts.app')

@section('title', 'Login - Court Order')

@push('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .login-container {
        background: var(--color-white);
        border-radius: 32px;
        padding: 3rem;
        max-width: 950px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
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
        gap: 1rem;
        margin-bottom: 2.5rem;
    }

    .back-arrow {
        background: var(--color-light);
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        color: var(--color-dark);
        transition: all 0.3s;
        font-size: 1.5rem;
    }

    .back-arrow:hover {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: var(--color-white);
        transform: translateX(-5px);
    }

    .login-title {
        font-size: 1.75rem;
        color: var(--color-dark);
        font-weight: bold;
    }

    .login-content {
        display: grid;
        grid-template-columns: 420px 1fr;
        gap: 3rem;
        align-items: center;
    }

    .role-selector {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .role-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1.75rem;
        border: 3px solid var(--color-light);
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--color-light);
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
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }

    .role-option:hover::before {
        left: 100%;
    }

    .role-option:hover {
        border-color: var(--color-secondary);
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 30px rgba(1,167,194,0.2);
    }

    .role-option.active {
        border-color: var(--color-primary);
        background: linear-gradient(135deg, rgba(0,105,137,0.1) 0%, rgba(1,167,194,0.1) 100%);
        box-shadow: 0 8px 25px rgba(0,105,137,0.25);
        transform: scale(1.05);
    }

    .role-icon {
        width: 90px;
        height: 90px;
        background: var(--color-white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.75rem;
        margin-bottom: 1rem;
        transition: all 0.4s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .role-option:hover .role-icon {
        transform: rotate(10deg) scale(1.1);
    }

    .role-option.active .role-icon {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        transform: scale(1.15);
        box-shadow: 0 8px 25px rgba(0,105,137,0.3);
    }

    .role-name {
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--color-dark);
        transition: all 0.3s;
    }

    .role-option.active .role-name {
        color: var(--color-primary);
    }

    .login-form {
        display: flex;
        flex-direction: column;
        gap: 1.75rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .form-group label {
        font-weight: 700;
        color: var(--color-dark);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group input {
        padding: 1.1rem 1.25rem;
        border: 2px solid var(--color-tertiary);
        border-radius: 50px;
        font-size: 1.05rem;
        transition: all 0.3s;
        background: var(--color-light);
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--color-secondary);
        background: var(--color-white);
        box-shadow: 0 0 0 4px rgba(1,167,194,0.1);
        transform: translateY(-2px);
    }

    .login-button {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: var(--color-white);
        padding: 1.2rem 2.5rem;
        border: none;
        border-radius: 50px;
        font-size: 1.15rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 1rem;
        box-shadow: 0 6px 20px rgba(0,105,137,0.3);
    }

    .login-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,105,137,0.4);
    }

    .login-button:active {
        transform: translateY(-1px);
    }

    .login-button:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .error-message {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        padding: 1.25rem;
        border-radius: 16px;
        border: 2px solid #f5c6cb;
        margin-bottom: 1.5rem;
        animation: shake 0.5s;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }

    @media (max-width: 968px) {
        .login-content {
            grid-template-columns: 1fr;
        }
        
        .role-selector {
            flex-direction: row;
            overflow-x: auto;
        }

        .role-option {
            min-width: 150px;
        }
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="login-header">
        <a href="{{ route('home') }}" class="back-arrow">←</a>
        <div class="login-title">🔐 Masuk ke Management Food Court</div>
    </div>

    @if($errors->any())
    <div class="error-message">
        <strong>⚠️ Login Failed!</strong><br>
        @foreach($errors->all() as $error)
            {{ $error }}<br>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" id="loginForm">
        @csrf
        <div class="login-content">
            <div class="role-selector">
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'merchant') }}">
                
                <div class="role-option {{ old('role', 'merchant') == 'merchant' ? 'active' : '' }}" onclick="selectRole('merchant')">
                    <div class="role-icon">🍽️</div>
                    <div class="role-name">Restoran</div>
                </div>

                <div class="role-option {{ old('role') == 'owner' ? 'active' : '' }}" onclick="selectRole('owner')">
                    <div class="role-icon">🏢</div>
                    <div class="role-name">Food Court</div>
                </div>

                <div class="role-option {{ old('role') == 'superadmin' ? 'active' : '' }}" onclick="selectRole('superadmin')">
                    <div class="role-icon">👤</div>
                    <div class="role-name">Admin</div>
                </div>
            </div>

            <div class="login-form">
                <div class="form-group">
                    <label for="email">📧 Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="your@email.com"
                        required 
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">🔒 Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="login-button">✨ Masuk Sekarang</button>
            </div>
        </div>
    </form>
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
</script>
@endpush
@endsection
