@extends('layouts.foodcourt')

@section('title', 'Password - Admin Food Court')
@section('page-title', 'Password')
@section('breadcrumb', 'Password')
@section('search-placeholder', 'Search settings...')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Change Password</h2>
        <p>Update the sign-in password for your Food Court Admin account.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('owner.foodcourt.edit') }}" class="sa-btn sa-btn-secondary">
            <x-foodcourt.icon name="Back-Button" :size="17" />
            Back to Food Court Information
        </a>
    </div>
</div>

<div class="fc-password-wrap">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Account Security</h3>
                <p class="sa-card-subtitle">Signed in as {{ auth()->user()->email }}</p>
            </div>
            <span class="fc-result-chip">
                <x-foodcourt.icon name="Administrator" :size="14" />
                Food Court Admin
            </span>
        </div>

        <div class="sa-card-body">
            <span class="fc-password-icon">
                <x-foodcourt.icon name="Password" :size="26" />
            </span>

            <form action="{{ route('owner.account.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="sa-field">
                    <label for="current_password">Current Password <span class="fc-required">*</span></label>
                    <div class="fc-input-icon">
                        <x-foodcourt.icon name="Password" :size="17" />
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="sa-input"
                            placeholder="Enter your current password"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    @error('current_password')
                        <span class="fc-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sa-field">
                    <label for="new_password">New Password <span class="fc-required">*</span></label>
                    <div class="fc-input-icon">
                        <x-foodcourt.icon name="Password" :size="17" />
                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            class="sa-input"
                            placeholder="Minimum 8 characters"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>
                    @error('new_password')
                        <span class="fc-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sa-field">
                    <label for="new_password_confirmation">Confirm New Password <span class="fc-required">*</span></label>
                    <div class="fc-input-icon">
                        <x-foodcourt.icon name="Password" :size="17" />
                        <input
                            type="password"
                            id="new_password_confirmation"
                            name="new_password_confirmation"
                            class="sa-input"
                            placeholder="Re-enter the new password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>
                </div>

                <div class="fc-requirement-list">
                    <span>
                        <x-foodcourt.icon name="Password" :size="13" />
                        Use at least 8 characters for your new password.
                    </span>
                    <span>
                        <x-foodcourt.icon name="Password" :size="13" />
                        Confirm the new password before saving.
                    </span>
                </div>

                <div class="sa-form-actions">
                    <button type="submit" class="sa-btn sa-btn-primary">
                        <x-foodcourt.icon name="Password" :size="17" />
                        Update Password
                    </button>
                    <a href="{{ route('owner.foodcourt.edit') }}" class="sa-btn sa-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="sa-card" style="margin-top: 22px;">
        <div class="sa-card-body">
            <div class="fc-section-title" style="margin-bottom: 12px;">
                <span class="fc-section-icon">
                    <x-foodcourt.icon name="Administrator" :size="19" />
                </span>
                <div>
                    <h3>Password safety tips</h3>
                    <p>Simple habits that keep your food court dashboard secure.</p>
                </div>
            </div>

            <div class="fc-check-list">
                <div class="fc-check-item">
                    <x-foodcourt.icon name="Password" :size="15" />
                    <span>Use a unique password that is not shared with other accounts.</span>
                </div>
                <div class="fc-check-item">
                    <x-foodcourt.icon name="Password" :size="15" />
                    <span>Sign out after using a shared or public device.</span>
                </div>
                <div class="fc-check-item">
                    <x-foodcourt.icon name="Password" :size="15" />
                    <span>Change the initial password provided by the platform administrator.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
