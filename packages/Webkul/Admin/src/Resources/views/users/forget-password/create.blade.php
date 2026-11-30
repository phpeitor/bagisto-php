@php
    $sentTo = $sentTo ?? null;

    // "Si :email pertenece…" split around the placeholder so the email can be filled in by JS too.
    $sentText = explode(':email', trans('admin::app.users.forget-password.create.sent-text'), 2) + ['', ''];
@endphp

<x-admin::layouts.anonymous>
    <!-- Page Title -->
    <x-slot:title>
        @lang('admin::app.users.forget-password.create.page-title')
    </x-slot>

    <div class="adm-login">
        <div class="adm-login__glow" aria-hidden="true"></div>

        <div class="adm-login__card">
            @include('admin::users.partials.auth-stage')

            <div class="adm-login__form" data-adm-card>
                @if ($logo = core()->getConfigData('general.design.admin_logo.logo_image'))
                    <img
                        class="adm-login__logo h-10 w-[110px]"
                        src="{{ Storage::url($logo) }}"
                        alt="{{ config('app.name') }}"
                    />
                @else
                    <img
                        class="adm-login__logo w-max"
                        src="{{ bagisto_asset('images/logo.svg') }}"
                        alt="{{ config('app.name') }}"
                    />
                @endif

                <!-- Step 1: ask for the email -->
                <div
                    class="adm-step"
                    data-fp-step="form"
                    @if ($sentTo) hidden @endif
                >
                    <h1 data-kicker="@lang('admin::app.users.sessions.kicker-forgot')" class="adm-login__title !mb-2">
                        @lang('admin::app.users.forget-password.create.title')
                    </h1>

                    <p class="adm-lead">
                        @lang('admin::app.users.forget-password.create.subtitle')
                    </p>

                    <x-admin::form
                        :action="route('admin.forget_password.store')"
                        data-adm-ajax
                    >
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.users.forget-password.create.email')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="email"
                                class="w-full"
                                id="email"
                                name="email"
                                rules="required|email"
                                :value="old('email')"
                                :label="trans('admin::app.users.forget-password.create.email')"
                                placeholder="admin@example.com"
                                autocomplete="username"
                            />

                            <x-admin::form.control-group.error control-name="email" />
                        </x-admin::form.control-group>

                        <!-- Error: stays until the user types again (toasts vanish after 1 s) -->
                        <p
                            class="adm-error"
                            role="alert"
                            data-adm-error
                            @if (! session('error')) hidden @endif
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4M12 16h.01"/>
                            </svg>

                            <span data-text>{{ session('error') }}</span>
                        </p>

                        <button
                            class="adm-submit adm-submit--block"
                            data-adm-submit
                            data-idle="@lang('admin::app.users.forget-password.create.submit-btn')"
                            data-loading="@lang('admin::app.users.forget-password.create.loading')"
                            data-success="@lang('admin::app.users.forget-password.create.submit-btn')"
                            data-error="@lang('admin::app.users.forget-password.create.send-failed')"
                        >
                            <span class="adm-spinner" aria-hidden="true"></span>

                            <span data-label>@lang('admin::app.users.forget-password.create.submit-btn')</span>
                        </button>

                        <p class="adm-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="11" width="16" height="10" rx="2"/>
                                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                            </svg>

                            @lang('admin::app.users.forget-password.create.expires-note')
                        </p>
                    </x-admin::form>
                </div>

                <!-- Step 2: link sent -->
                <div
                    class="adm-step adm-sent"
                    data-fp-step="sent"
                    role="status"
                    aria-live="polite"
                    tabindex="-1"
                    v-pre
                    @if (! $sentTo) hidden @endif
                >
                    <div class="adm-sent__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <span class="adm-sent__check">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                    </div>

                    <h1 data-kicker="@lang('admin::app.users.sessions.kicker-forgot')" class="adm-login__title !mb-2">
                        @lang('admin::app.users.forget-password.create.sent-title')
                    </h1>

                    <p class="adm-lead">
                        {{ $sentText[0] }}<strong data-fp-email>{{ $sentTo }}</strong>{{ $sentText[1] }}
                    </p>

                    <p class="adm-note !mt-0 !mb-5">
                        @lang('admin::app.users.forget-password.create.sent-spam')
                    </p>

                    <div class="adm-sent__actions">
                        <a
                            class="adm-submit adm-submit--block"
                            href="{{ route('admin.session.create') }}"
                        >
                            @lang('admin::app.users.forget-password.create.back-to-login')
                        </a>

                        <button
                            type="button"
                            class="adm-ghost"
                            data-fp-resend
                            data-label-resend="@lang('admin::app.users.forget-password.create.resend')"
                            data-label-wait="@lang('admin::app.users.forget-password.create.resend-in')"
                            data-label-change="@lang('admin::app.users.forget-password.create.change-email')"
                        >
                            @lang('admin::app.users.forget-password.create.change-email')
                        </button>
                    </div>
                </div>

                <a
                    class="adm-back"
                    href="{{ route('admin.session.create') }}"
                    data-fp-back
                    @if ($sentTo) hidden @endif
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>

                    @lang('admin::app.users.forget-password.create.back-to-login')
                </a>
            </div>
        </div>

        <!-- Powered By -->
        <div class="adm-login__powered">
            @lang('admin::app.users.forget-password.create.powered-by-description', [
                'bagisto' => '<a class="text-blue-600 hover:underline" href="https://bagisto.com/en/">Bagisto</a>',
                'webkul' => '<a class="text-blue-600 hover:underline" href="https://webkul.com/">Webkul</a>',
            ])
        </div>
    </div>

    @include('admin::users.partials.auth-kit')

    @push('styles')
        <style>
            .adm-lead { margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #4B5563; }
            .adm-lead strong { color: #111827; font-weight: 600; word-break: break-all; }

            .adm-submit--block { display: flex; width: 100%; margin-top: 4px; text-decoration: none; }

            .adm-note {
                display: flex;
                align-items: center;
                gap: 6px;
                margin-top: 14px;
                font-size: 12px;
                color: #6B7280;
            }

            .adm-note svg { flex: none; width: 14px; height: 14px; }

            .adm-back {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                align-self: flex-start;
                margin-top: 18px;
                font-size: 13px;
                font-weight: 600;
                color: #2563EB;
            }

            .adm-back:hover { text-decoration: underline; }
            .adm-back svg { width: 16px; height: 16px; transition: transform .2s ease; }
            .adm-back:hover svg { transform: translateX(-3px); }
            .adm-back[hidden], .adm-step[hidden] { display: none; }

            .adm-step:not([hidden]) { animation: adm-rise .35s cubic-bezier(.22, 1, .36, 1) both; }
            .adm-sent:focus { outline: none; }

            .adm-sent__icon {
                position: relative;
                display: grid;
                width: 60px;
                height: 60px;
                margin-bottom: 16px;
                place-items: center;
                border-radius: 18px;
                color: #2563EB;
                background: #EFF6FF;
            }

            .adm-sent__icon > svg { width: 30px; height: 30px; }

            .adm-sent__check {
                position: absolute;
                right: -6px;
                bottom: -6px;
                display: grid;
                width: 24px;
                height: 24px;
                place-items: center;
                border: 2px solid #FFF;
                border-radius: 50%;
                color: #FFF;
                background: #15803D;
                animation: adm-pop .45s .25s cubic-bezier(.34, 1.56, .64, 1) both;
            }

            .adm-sent__check svg { width: 13px; height: 13px; }

            .adm-sent__actions { display: flex; flex-direction: column; gap: 8px; }

            .adm-ghost {
                padding: 8px 12px;
                border: 1px solid #E5E7EB;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 600;
                color: #374151;
                background: #FFF;
                cursor: pointer;
                transition: background-color .2s ease, border-color .2s ease;
            }

            .adm-ghost:hover:not([disabled]) { border-color: #CBD5E1; background: #F8FAFC; }
            .adm-ghost:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
            .adm-ghost[disabled] { color: #6B7280; background: #F9FAFB; cursor: default; opacity: 1; }

            @keyframes adm-pop { from { opacity: 0; transform: scale(.4); } to { opacity: 1; transform: none; } }

            @media (prefers-reduced-motion: reduce) {
                .adm-step:not([hidden]), .adm-sent__check { animation: none; }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function () {
                var kit = window.admAuth;
                var lastEmail = '';
                var timer = null;

                function step(name) {
                    document.querySelectorAll('[data-fp-step]').forEach(function (el) {
                        el.hidden = el.getAttribute('data-fp-step') !== name;
                    });

                    var back = document.querySelector('[data-fp-back]');

                    if (back) {
                        back.hidden = name === 'sent';
                    }

                    var target = name === 'sent'
                        ? document.querySelector('[data-fp-step="sent"]')
                        : document.getElementById('email');

                    if (target) {
                        target.focus();
                    }
                }

                // After sending, "Resend" waits 60 s: the password broker ignores a second
                // request for the same address within that time anyway.
                function startCountdown(seconds) {
                    var button = document.querySelector('[data-fp-resend]');

                    if (! button) {
                        return;
                    }

                    clearInterval(timer);

                    if (! lastEmail) {
                        button.disabled = false;
                        button.textContent = button.dataset.labelChange;

                        return;
                    }

                    var left = seconds;

                    var paint = function () {
                        button.disabled = left > 0;
                        button.textContent = left > 0
                            ? button.dataset.labelWait.replace(':seconds', left)
                            : button.dataset.labelResend;
                    };

                    paint();

                    timer = setInterval(function () {
                        left--;
                        paint();

                        if (left <= 0) {
                            clearInterval(timer);
                        }
                    }, 1000);
                }

                function send(form, button, email) {
                    if (form.dataset.sending) {
                        return;
                    }

                    form.dataset.sending = '1';

                    kit.showError('');
                    kit.setButton(button, 'loading');

                    var body = new FormData(form);

                    body.set('email', email);

                    fetch(form.action, {
                        method: 'POST',
                        body: body,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    })
                        .then(function (response) {
                            return response.json()
                                .catch(function () { return {}; })
                                .then(function (json) { return { status: response.status, ok: response.ok, json: json }; });
                        })
                        .then(function (result) {
                            delete form.dataset.sending;
                            kit.setButton(button, 'idle');

                            if (result.status === 419) {
                                return void window.location.reload();
                            }

                            if (result.ok && result.json.sent_to) {
                                lastEmail = email;

                                document.querySelector('[data-fp-email]').textContent = result.json.sent_to;

                                step('sent');
                                startCountdown(60);

                                kit.mascot.success().then(function () {
                                    var stage = document.querySelector('[data-adm-mascot]');

                                    if (stage) {
                                        stage.classList.remove('is-exito');
                                    }
                                });

                                return;
                            }

                            var errors = result.json.errors || {};
                            var keys = Object.keys(errors);

                            step('form');
                            kit.showError((keys.length ? [].concat(errors[keys[0]])[0] : '') || result.json.message || button.dataset.error);
                            kit.shake();
                            kit.mascot.fail();
                        })
                        .catch(function () {
                            HTMLFormElement.prototype.submit.call(form);
                        });
                }

                document.addEventListener('click', function (event) {
                    var submit = event.target.closest('[data-adm-submit]');

                    if (submit && submit.closest('form')) {
                        var form = submit.closest('form');

                        // VeeValidate calls form.submit() once the email is valid.
                        form.submit = function () {
                            send(form, submit, document.getElementById('email').value.trim());
                        };

                        setTimeout(function () {
                            if (! form.dataset.sending && form.querySelector('.\\!border-red-600')) {
                                kit.shake();
                                kit.mascot.fail();
                            }
                        }, 180);

                        return;
                    }

                    var resend = event.target.closest('[data-fp-resend]');

                    if (resend && ! resend.disabled) {
                        var button = document.querySelector('[data-adm-submit]');

                        if (lastEmail && button) {
                            send(button.closest('form'), button, lastEmail);
                        } else {
                            step('form');
                        }
                    }
                });

                window.addEventListener('load', function () {
                    setTimeout(function () {
                        var email = document.getElementById('email');

                        if (email && ! document.querySelector('[data-fp-step="form"]').hidden) {
                            email.focus();
                        }
                    }, 80);

                    // Classic POST came back with the "sent" state: celebrate once.
                    if (! document.querySelector('[data-fp-step="sent"]').hidden) {
                        startCountdown(0);

                        setTimeout(function () {
                            kit.mascot.success().then(function () {
                                document.querySelector('[data-adm-mascot]').classList.remove('is-exito');
                            });
                        }, 120);
                    }
                });
            })();
        </script>
    @endpush
</x-admin::layouts.anonymous>
