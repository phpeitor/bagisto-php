{{-- Show / hide button for a password input (handled in components/auth/shell). --}}
<button
    type="button"
    class="auth-eye"
    data-auth-toggle="{{ $target }}"
    aria-controls="{{ $target }}"
    aria-pressed="false"
    aria-label="@lang('shop::app.customers.auth.show-password')"
    data-label-show="@lang('shop::app.customers.auth.show-password')"
    data-label-hide="@lang('shop::app.customers.auth.hide-password')"
>
    <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>

    <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9.9 4.24A9.1 9.1 0 0 1 12 4c6.4 0 10 8 10 8a17.6 17.6 0 0 1-2.16 3.19M6.6 6.6C3.9 8.4 2 12 2 12s3.6 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/>
        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
        <path d="m2 2 20 20"/>
    </svg>
</button>
