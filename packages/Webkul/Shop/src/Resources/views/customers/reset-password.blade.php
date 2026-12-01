<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.customers.reset-password.title')"/>

    <meta name="keywords" content="@lang('shop::app.customers.reset-password.title')"/>
@endPush

@php
    $t = 'shop::app.customers.auth.reset.';

    // The email link carries ?email= (emails/customers/forgot-password): prefill it.
    $resetEmail = old('email', request()->query('email'));

    $failure = session()->pull('error');
@endphp

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.reset-password.title')
    </x-slot>

    {!! view_render_event('bagisto.shop.customers.reset_password.logo.before') !!}

    {!! view_render_event('bagisto.shop.customers.reset_password.logo.after') !!}

    <x-shop::auth.shell mode="reset">
        <!-- Padlock: the shackle closes when the password is strong and confirmed -->
        <div
            class="rp-lock"
            data-rp-lock
            role="img"
            aria-label="@lang($t.'locked')"
            data-label-open="@lang($t.'locked')"
            data-label-closed="@lang($t.'unlocked')"
        >
            <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <path class="rp-lock__shackle" d="M15 21v-6a9 9 0 0 1 18 0v6" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
                <rect class="rp-lock__body" x="9" y="21" width="30" height="21" rx="6" fill="currentColor"/>
                <circle class="rp-lock__hole" cx="24" cy="30.5" r="2.6" fill="#fff"/>
                <path class="rp-lock__hole" d="M24 32v4" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/>
                <path class="rp-lock__check" d="m18 31.5 4.2 4.2 8-8.4" stroke="#15803D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <span class="rp-lock__spark" aria-hidden="true"></span>
        </div>

        <h1 data-ux-kicker="@lang('shop::app.ux.auth.kicker-reset')">@lang($t.'heading')</h1>

        <p class="auth-lead">
            @lang($t.'lead')
        </p>

        {!! view_render_event('bagisto.shop.customers.reset_password.before') !!}

        <div class="mt-8">
            <x-shop::form :action="route('shop.customers.reset_password.store')">
                <div class="auth-stagger">
                    <x-shop::form.control-group.control
                        type="hidden"
                        name="token"
                        :value="$token"
                    />

                    {!! view_render_event('bagisto.shop.customers.reset_password_form_controls.before') !!}

                    <!-- Email -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('shop::app.customers.reset-password.email')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="email"
                            id="email"
                            name="email"
                            rules="required|email"
                            :value="$resetEmail"
                            :label="trans('shop::app.customers.reset-password.email')"
                            placeholder="email@example.com"
                            :aria-label="trans('shop::app.customers.reset-password.email')"
                            aria-required="true"
                            autocomplete="email"
                            autocapitalize="none"
                            spellcheck="false"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    <!-- Password -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('shop::app.customers.reset-password.password')
                        </x-shop::form.control-group.label>

                        <div class="auth-pass">
                            <x-shop::form.control-group.control
                                type="password"
                                id="password"
                                name="password"
                                rules="required|strong_password"
                                value=""
                                :label="trans('shop::app.customers.reset-password.password')"
                                :placeholder="trans('shop::app.customers.reset-password.password')"
                                ref="password"
                                :aria-label="trans('shop::app.customers.reset-password.password')"
                                aria-required="true"
                                aria-describedby="password-meter password-rules"
                                autocomplete="new-password"
                                data-auth-caps
                                :autofocus="(bool) $resetEmail"
                            />

                            @include('shop::customers.partials.password-toggle', ['target' => 'password'])
                        </div>

                        @include('shop::customers.partials.caps-hint', ['target' => 'password'])

                        @include('shop::customers.partials.password-rule')

                        <!-- Strength meter (driven by components/auth/shell) -->
                        <div
                            id="password-meter"
                            class="auth-meter"
                            data-auth-meter
                            data-score="0"
                            data-labels='@json(trans('shop::app.customers.auth.strength'))'
                        >
                            <div class="auth-meter__bars" aria-hidden="true">
                                <span></span><span></span><span></span><span></span>
                            </div>

                            <div class="auth-meter__text">
                                <span>@lang($t.'rules')</span>

                                <span class="auth-meter__label" aria-live="polite"></span>
                            </div>
                        </div>

                        <!-- Live checklist -->
                        <ul
                            id="password-rules"
                            class="rp-rules"
                            data-rp-rules
                        >
                            @foreach (['len', 'case', 'num', 'sym'] as $rule)
                                <li data-rule="{{ $rule }}">
                                    <span class="rp-rules__tick" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                    </span>

                                    @lang($t.'rule-'.$rule)
                                </li>
                            @endforeach
                        </ul>

                        <x-shop::form.control-group.error control-name="password" />
                    </x-shop::form.control-group>

                    <!-- Confirm Password -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('shop::app.customers.reset-password.confirm-password')
                        </x-shop::form.control-group.label>

                        <div class="auth-pass">
                            <x-shop::form.control-group.control
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                rules="required|confirmed:@password"
                                value=""
                                :label="trans('shop::app.customers.reset-password.confirm-password')"
                                :placeholder="trans('shop::app.customers.reset-password.confirm-password')"
                                :aria-label="trans('shop::app.customers.reset-password.confirm-password')"
                                aria-required="true"
                                autocomplete="new-password"
                                data-auth-caps
                            />

                            @include('shop::customers.partials.password-toggle', ['target' => 'password_confirmation'])
                        </div>

                        @include('shop::customers.partials.caps-hint', ['target' => 'password_confirmation'])

                        <!-- Live match feedback (components/auth/shell) -->
                        <p
                            id="password_confirmation-match"
                            class="auth-hint"
                            role="status"
                            aria-live="polite"
                            data-ok="@lang('shop::app.customers.auth.match-ok')"
                            data-bad="@lang('shop::app.customers.auth.match-bad')"
                            hidden
                        >
                            <svg class="ok" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>

                            <svg class="bad" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>

                            <span data-text></span>
                        </p>

                        <x-shop::form.control-group.error control-name="password_confirmation" />
                    </x-shop::form.control-group>

                    {!! view_render_event('bagisto.shop.customers.reset_password_form_controls.after') !!}

                    @if ($failure)
                        <p class="auth-error is-in" role="alert" v-pre>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4M12 16h.01"/>
                            </svg>

                            <span>{{ $failure }}</span>
                        </p>
                    @endif

                    {!! view_render_event('bagisto.shop.customers.reset_password.submit_button.before') !!}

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

                    {!! view_render_event('bagisto.shop.customers.reset_password.submit_button.after') !!}
                </div>
            </x-shop::form>
        </div>

        {!! view_render_event('bagisto.shop.customers.reset_password.after') !!}

        <p class="auth-switch">
            @lang($t.'back')

            <a href="{{ route('shop.customer.session.index') }}">
                @lang($t.'sign-in')
            </a>
        </p>

        <p class="rp-expired">
            <a href="{{ route('shop.customers.forgot_password.create') }}" class="auth-link">
                @lang($t.'expired')
            </a>
        </p>
    </x-shop::auth.shell>

    @push('styles')
        <style>
            /* Padlock over the heading */
            .rp-lock {
                position: relative;
                display: grid;
                place-items: center;
                width: 64px;
                height: 64px;
                margin-bottom: 18px;
                border-radius: 18px;
                color: #26251E;
                background: #F7F7F4;
                box-shadow: inset 0 0 0 1px #E6E5E0;
                transition: background-color .35s ease, color .35s ease, box-shadow .35s ease;
            }

            .rp-lock svg { width: 38px; height: 38px; overflow: visible; }

            .rp-lock__shackle {
                transform-box: fill-box;
                transform-origin: 100% 100%;
                transform: translateY(-4px) rotate(-28deg);
                transition: transform .5s cubic-bezier(.34, 1.56, .64, 1);
            }

            .rp-lock__check { stroke-dasharray: 22; stroke-dashoffset: 22; transition: stroke-dashoffset .4s .25s ease; }
            .rp-lock__hole { transition: opacity .2s ease; }

            /* Half-way: wiggles while the password gets stronger */
            .rp-lock[data-level="2"] .rp-lock__shackle { transform: translateY(-2px) rotate(-12deg); }
            .rp-lock[data-level="1"] svg,
            .rp-lock[data-level="2"] svg { animation: rp-wiggle .45s ease; }

            .rp-lock.is-closed { color: #fff; background: #15803D; box-shadow: 0 12px 28px -14px rgba(21, 128, 61, .8); }
            .rp-lock.is-closed .rp-lock__shackle { transform: none; }
            .rp-lock.is-closed .rp-lock__hole { opacity: 0; }
            .rp-lock.is-closed .rp-lock__check { stroke-dashoffset: 0; }
            .rp-lock.is-closed svg { animation: rp-snap .5s cubic-bezier(.34, 1.56, .64, 1); }

            .rp-lock__spark {
                position: absolute;
                inset: -6px;
                border: 2px solid #15803D;
                border-radius: 22px;
                opacity: 0;
                pointer-events: none;
            }

            .rp-lock.is-closed .rp-lock__spark { animation: rp-ring .7s ease-out; }

            @keyframes rp-wiggle { 25% { transform: rotate(-7deg); } 60% { transform: rotate(5deg); } }
            @keyframes rp-snap { 0% { transform: scale(1); } 40% { transform: scale(1.18) translateY(2px); } 100% { transform: none; } }
            @keyframes rp-ring { from { opacity: .9; transform: scale(.85); } to { opacity: 0; transform: scale(1.25); } }

            /* Live checklist */
            .rp-rules { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 14px; margin: 10px 0 2px; }

            .rp-rules li {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                line-height: 1.35;
                color: #807D72;
                transition: color .25s ease;
            }

            .rp-rules__tick {
                display: grid;
                place-items: center;
                flex: none;
                width: 18px;
                height: 18px;
                border: 1.5px solid #CFCDC4;
                border-radius: 999px;
                color: transparent;
                transition: background-color .25s ease, border-color .25s ease, color .25s ease;
            }

            .rp-rules__tick svg { width: 11px; height: 11px; }
            .rp-rules li.is-ok { color: #26251E; }
            .rp-rules li.is-ok .rp-rules__tick { color: #fff; border-color: #15803D; background: #15803D; animation: rp-tick .38s cubic-bezier(.34, 1.56, .64, 1); }

            @keyframes rp-tick { from { transform: scale(.4); } to { transform: none; } }

            @media (max-width: 420px) {
                .rp-rules { grid-template-columns: minmax(0, 1fr); }
            }

            .rp-expired { margin-top: 10px; text-align: center; }

            @media (prefers-reduced-motion: reduce) {
                .rp-lock svg, .rp-lock__shackle, .rp-lock__spark, .rp-rules__tick { animation: none !important; transition: none !important; }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            /* Checklist + padlock. Elements are looked up on every input because Vue
               replaces #app on mount. */
            (function () {
                var rules = {
                    len: function (v) { return v.length >= 8; },
                    case: function (v) { return /[a-z]/.test(v) && /[A-Z]/.test(v); },
                    num: function (v) { return /\d/.test(v); },
                    sym: function (v) { return /[^A-Za-z0-9]/.test(v); },
                };

                var wasClosed = false;

                function update() {
                    var password = document.getElementById('password');
                    var confirmation = document.getElementById('password_confirmation');
                    var list = document.querySelector('[data-rp-rules]');
                    var lock = document.querySelector('[data-rp-lock]');

                    if (! password || ! list || ! lock) {
                        return;
                    }

                    var value = password.value;
                    var passed = 0;

                    list.querySelectorAll('li').forEach(function (item) {
                        var ok = rules[item.dataset.rule](value);

                        item.classList.toggle('is-ok', ok);

                        if (ok) {
                            passed++;
                        }
                    });

                    var level = passed >= 3 ? 2 : (passed ? 1 : 0);
                    var closed = passed >= 3 && rules.len(value) && confirmation && confirmation.value === value;

                    if (String(level) !== lock.dataset.level) {
                        lock.dataset.level = level;
                    }

                    lock.classList.toggle('is-closed', closed);
                    lock.setAttribute('aria-label', closed ? lock.dataset.labelClosed : lock.dataset.labelOpen);

                    wasClosed = closed;
                }

                document.addEventListener('input', function (event) {
                    if (event.target && (event.target.id === 'password' || event.target.id === 'password_confirmation')) {
                        update();
                    }
                });
            })();
        </script>
    @endpush
</x-shop::layouts>
