{{-- Caps Lock warning under a password input (handled in components/auth/shell). --}}
<p
    id="{{ $target }}-caps"
    class="auth-hint auth-hint--warn"
    role="status"
    aria-live="polite"
    hidden
>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3 4 11h4v5h8v-5h4l-8-8Z"/>
        <path d="M8 20h8"/>
    </svg>

    @lang('shop::app.customers.auth.caps-lock')
</p>
