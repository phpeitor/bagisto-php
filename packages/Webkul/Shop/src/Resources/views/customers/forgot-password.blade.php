<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.customers.forgot-password.title')"/>

    <meta name="keywords" content="@lang('shop::app.customers.forgot-password.title')"/>
@endPush

@php
    $t = 'shop::app.customers.auth.forgot.';

    // The result of the request is shown inside the card, so take the flashes out of the
    // session here (the page body renders before the layout's toast group).
    $sentMessage = session()->pull('success');
    $throttled = session()->pull('warning');
    $failure = session()->pull('error');
    $sentEmail = session()->pull('forgot_email');

    $isSent = $sentMessage || $throttled;

    $expireMinutes = (int) config('auth.passwords.customers.expire', 60);
    $resendSeconds = (int) config('auth.passwords.customers.throttle', 60);
    $hasCaptcha = (bool) core()->getConfigData('customer.captcha.credentials.status');
@endphp

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.forgot-password.title')
    </x-slot>

    {!! view_render_event('bagisto.shop.customers.forget_password.logo.before') !!}

    {!! view_render_event('bagisto.shop.customers.forget_password.logo.after') !!}

    <x-shop::auth.shell mode="forgot">
        @if ($isSent)
            <!-- Step 2: link sent -->
            <div class="fp-sent auth-stagger" role="status" aria-live="polite" v-pre>
                <div class="fp-mail" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                        <path d="m3.5 7 8.5 6 8.5-6"/>
                    </svg>

                    <span class="fp-mail__check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                    </span>
                </div>

                <h1 data-ux-kicker="@lang($t.'sent-kicker')">@lang($t.'sent-title')</h1>

                <p class="auth-lead">
                    @if ($sentEmail)
                        {!! __($t.'sent-text', ['email' => '<strong class="fp-email">'.e($sentEmail).'</strong>']) !!}
                    @else
                        @lang($t.'sent-text-generic')
                    @endif
                </p>

                @if ($throttled)
                    <p class="fp-note fp-note--warn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>

                        <span>@lang($t.'throttled')</span>
                    </p>
                @endif

                <ul class="fp-tips">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>

                        <span>@lang($t.'expires', ['minutes' => $expireMinutes])</span>
                    </li>

                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 12h-6l-2 3h-4l-2-3H2"/>
                            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>
                        </svg>

                        <span>@lang($t.'tip-spam')</span>
                    </li>
                </ul>

                <a
                    href="{{ route('shop.customer.session.index') }}"
                    class="auth-submit"
                >
                    @lang($t.'back')
                </a>

                <div class="fp-actions">
                    @if ($sentEmail && ! $hasCaptcha)
                        <!-- Resend: plain form, enabled once the broker's throttle window has passed -->
                        <form
                            method="POST"
                            action="{{ route('shop.customers.forgot_password.store') }}"
                            data-fp-resend
                        >
                            @csrf

                            <input type="hidden" name="email" value="{{ $sentEmail }}">

                            <button
                                type="submit"
                                class="fp-ghost"
                                data-fp-resend-button
                                data-seconds="{{ $resendSeconds }}"
                                data-label="@lang($t.'resend')"
                                data-wait="@lang($t.'resend-in', ['s' => '__S__'])"
                            >
                                @lang($t.'resend')
                            </button>
                        </form>
                    @endif

                    <a
                        href="{{ route('shop.customers.forgot_password.create') }}"
                        class="fp-ghost"
                    >
                        @lang($t.'other-email')
                    </a>
                </div>
            </div>
        @else
            <!-- Step 1: ask for the email -->
            <h1 data-ux-kicker="@lang('shop::app.ux.auth.kicker-forgot')">@lang($t.'heading')</h1>

            <p class="auth-lead">
                @lang($t.'lead')
            </p>

            {!! view_render_event('bagisto.shop.customers.forget_password.before') !!}

            <div class="mt-8">
                <x-shop::form :action="route('shop.customers.forgot_password.store')">
                    <div class="auth-stagger">
                        {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.before') !!}

                        <!-- Email -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('shop::app.customers.login-form.email')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="email"
                                id="email"
                                name="email"
                                rules="required|email"
                                :value="old('email')"
                                :label="trans('shop::app.customers.login-form.email')"
                                placeholder="email@example.com"
                                :aria-label="trans('shop::app.customers.login-form.email')"
                                aria-required="true"
                                autocomplete="email"
                                autocapitalize="none"
                                spellcheck="false"
                                autofocus
                            />

                            <x-shop::form.control-group.error control-name="email" />
                        </x-shop::form.control-group>

                        {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.email.after') !!}

                        <!-- Captcha -->
                        @if ($hasCaptcha)
                            <x-shop::form.control-group class="mb-6">
                                {!! \Webkul\Customer\Facades\Captcha::render() !!}

                                <x-shop::form.control-group.error control-name="g-recaptcha-response" />
                            </x-shop::form.control-group>
                        @endif

                        <!-- Server error (mail not configured, etc.) -->
                        @if ($failure)
                            <p class="auth-error is-in" role="alert" v-pre>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 8v4M12 16h.01"/>
                                </svg>

                                <span>{{ $failure }}</span>
                            </p>
                        @endif

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="auth-submit"
                            data-auth-submit
                            data-idle="@lang($t.'submit')"
                            data-loading="@lang($t.'loading')"
                            data-success="@lang($t.'submit')"
                        >
                            <span class="auth-spinner" aria-hidden="true"></span>

                            <span data-label>@lang($t.'submit')</span>
                        </button>

                        {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.after') !!}
                    </div>
                </x-shop::form>
            </div>

            {!! view_render_event('bagisto.shop.customers.forget_password.after') !!}

            <p class="auth-switch">
                @lang($t.'remembered')

                <a href="{{ route('shop.customer.session.index') }}">
                    @lang('shop::app.customers.forgot-password.sign-in-button')
                </a>
            </p>
        @endif
    </x-shop::auth.shell>

    @push('styles')
        <style>
            /* "Check your email" step (the rest comes from components/auth/shell) */
            .fp-sent { text-align: center; }
            .fp-sent > * + * { margin-top: 14px; }
            .fp-sent h1 { margin-top: 22px; }
            .fp-sent .auth-lead { max-width: 380px; margin-left: auto; margin-right: auto; }
            .fp-email { color: #060C3B; font-weight: 600; word-break: break-all; }

            .fp-mail {
                position: relative;
                display: grid;
                place-items: center;
                width: 76px;
                height: 76px;
                margin: 0 auto;
                border-radius: 22px;
                color: #3B5BFF;
                background: linear-gradient(145deg, #EEF2FF, #E0F7FB);
                box-shadow: inset 0 0 0 1px rgba(59, 91, 255, .14);
            }

            .fp-mail > svg { width: 36px; height: 36px; animation: fp-float 3.2s ease-in-out .9s infinite; }

            .fp-mail__check {
                position: absolute;
                right: -6px;
                bottom: -6px;
                display: grid;
                place-items: center;
                width: 28px;
                height: 28px;
                border: 3px solid #fff;
                border-radius: 9999px;
                color: #fff;
                background: #15803D;
                animation: fp-pop .45s cubic-bezier(.34, 1.56, .64, 1) .45s both;
            }

            .fp-mail__check svg { width: 14px; height: 14px; }

            @keyframes fp-float { 50% { transform: translateY(-3px); } }
            @keyframes fp-pop { from { opacity: 0; transform: scale(.3); } to { opacity: 1; transform: none; } }

            .fp-note {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                padding: 10px 12px;
                border-radius: 12px;
                font-size: 14px;
                line-height: 1.45;
                text-align: left;
            }

            .fp-note svg { flex: none; width: 18px; height: 18px; margin-top: 1px; }
            .fp-note--warn { border: 1px solid #FDE68A; color: #92400E; background: #FFFBEB; }

            .fp-tips {
                display: grid;
                gap: 8px;
                padding: 14px 16px;
                border: 1px solid #E4E7F0;
                border-radius: 14px;
                text-align: left;
                background: #F8FAFF;
            }

            .fp-tips li { display: flex; align-items: flex-start; gap: 10px; font-size: 14px; line-height: 1.45; color: #475569; }
            .fp-tips svg { flex: none; width: 17px; height: 17px; margin-top: 1px; color: #3B5BFF; }

            .fp-sent .auth-submit { margin-top: 22px; text-decoration: none; }

            .fp-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }

            .fp-ghost {
                display: inline-flex;
                align-items: center;
                min-height: 40px;
                padding: 8px 14px;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 500;
                color: #060C3B;
                background: transparent;
                cursor: pointer;
                transition: background-color .2s ease, color .2s ease;
            }

            .fp-ghost:hover { color: #3B5BFF; background: rgba(59, 91, 255, .08); }
            .fp-ghost:focus-visible { outline: 2px solid #3B5BFF; outline-offset: 2px; }
            .fp-ghost[disabled] { color: #94A3B8; background: transparent; cursor: default; font-variant-numeric: tabular-nums; }

            @media (prefers-reduced-motion: reduce) {
                .fp-mail > svg, .fp-mail__check { animation: none; }
            }
        </style>
    @endpush

    @push('scripts')
        @if ($hasCaptcha && ! $isSent)
            {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}
        @endif

        <script>
            /* Resend countdown: the password broker refuses a new link before the throttle
               window ends, so the button waits that long. Looked up on every tick because
               Vue replaces #app on mount. */
            (function () {
                var button = document.querySelector('[data-fp-resend-button]');

                if (! button) {
                    return;
                }

                var left = parseInt(button.dataset.seconds, 10) || 0;

                function render() {
                    var current = document.querySelector('[data-fp-resend-button]');

                    if (! current) {
                        return;
                    }

                    current.disabled = left > 0;
                    current.textContent = left > 0
                        ? current.dataset.wait.replace('__S__', left)
                        : current.dataset.label;
                }

                render();

                var timer = setInterval(function () {
                    left--;
                    render();

                    if (left <= 0) {
                        clearInterval(timer);
                    }
                }, 1000);

                window.addEventListener('load', function () { setTimeout(render, 0); });

                document.addEventListener('submit', function (event) {
                    if (event.target.matches && event.target.matches('[data-fp-resend]')) {
                        var button = event.target.querySelector('[data-fp-resend-button]');

                        if (button) {
                            button.disabled = true;
                        }
                    }
                });
            })();
        </script>
    @endpush
</x-shop::layouts>
