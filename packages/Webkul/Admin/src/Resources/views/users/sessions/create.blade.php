<x-admin::layouts.anonymous>
    <!-- Page Title -->
    <x-slot:title>
        @lang('admin::app.users.sessions.title')
    </x-slot>

    <div class="adm-login">
        <div class="adm-login__glow" aria-hidden="true"></div>

        <div class="adm-login__card">
            @include('admin::users.partials.auth-stage')

            <!-- Form -->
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

                <h1 data-kicker="@lang('admin::app.users.sessions.kicker-login')" class="adm-login__title">
                    @lang('admin::app.users.sessions.title')
                </h1>

                <x-admin::form
                    :action="route('admin.session.store')"
                    data-adm-ajax
                >
                    <!-- Email -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('admin::app.users.sessions.email')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="email"
                            class="w-full"
                            id="email"
                            name="email"
                            rules="required|email"
                            :label="trans('admin::app.users.sessions.email')"
                            :placeholder="trans('admin::app.users.sessions.email')"
                            autocomplete="username"
                        />

                        <x-admin::form.control-group.error control-name="email" />
                    </x-admin::form.control-group>

                    <!-- Password -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('admin::app.users.sessions.password')
                        </x-admin::form.control-group.label>

                        <div class="relative">
                            <x-admin::form.control-group.control
                                type="password"
                                class="w-full ltr:pr-10 rtl:pl-10"
                                id="password"
                                name="password"
                                rules="required|min:6"
                                :label="trans('admin::app.users.sessions.password')"
                                :placeholder="trans('admin::app.users.sessions.password')"
                                autocomplete="current-password"
                            />

                            <span
                                class="icon-view absolute top-1/2 -translate-y-1/2 cursor-pointer text-2xl ltr:right-2 rtl:left-2"
                                onclick="switchVisibility()"
                                id="visibilityIcon"
                                role="presentation"
                                tabindex="0"
                            >
                            </span>
                        </div>

                        <x-admin::form.control-group.error control-name="password" />
                    </x-admin::form.control-group>

                    <!-- Login error: stays until the user types again (the toasts vanish after 1 s) -->
                    <p
                        class="adm-error"
                        role="alert"
                        data-adm-error
                        hidden
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4M12 16h.01"/>
                        </svg>

                        <span data-text></span>
                    </p>

                    <div class="adm-login__actions">
                        <a
                            class="text-xs font-semibold leading-6 text-blue-600"
                            href="{{ route('admin.forget_password.create') }}"
                        >
                            @lang('admin::app.users.sessions.forget-password-link')
                        </a>

                        <button
                            class="adm-submit"
                            data-adm-submit
                            data-idle="@lang('admin::app.users.sessions.submit-btn')"
                            data-loading="@lang('admin::app.users.sessions.loading')"
                            data-success="@lang('admin::app.users.sessions.success')"
                            data-error="@lang('admin::app.settings.users.login-error')"
                            aria-label="{{ trans('admin::app.users.sessions.submit-btn') }}"
                        >
                            <span class="adm-spinner" aria-hidden="true"></span>

                            <span data-label>@lang('admin::app.users.sessions.submit-btn')</span>
                        </button>
                    </div>
                </x-admin::form>
            </div>
        </div>

        <!-- Powered By -->
        <div class="adm-login__powered">
            @lang('admin::app.users.sessions.powered-by-description', [
                'bagisto' => '<a class="text-blue-600 hover:underline" href="https://bagisto.com/en/">Bagisto</a>',
                'webkul' => '<a class="text-blue-600 hover:underline" href="https://webkul.com/">Webkul</a>',
            ])
        </div>
    </div>

    @include('admin::users.partials.auth-kit')

    @push('scripts')
        <script>
            function switchVisibility() {
                let passwordField = document.getElementById("password");
                let visibilityIcon = document.getElementById("visibilityIcon");

                passwordField.type = passwordField.type === "password" ? "text" : "password";
                visibilityIcon.classList.toggle("icon-view-close");
            }

            (function () {
                var kit = window.admAuth;
                var mascot = kit.mascot;
                var showError = kit.showError;
                var setButton = kit.setButton;
                var shake = kit.shake;

                function failed(button, message) {
                    setButton(button, 'idle');
                    showError(message || button.dataset.error);
                    shake();
                    mascot.fail();

                    var password = document.getElementById('password');

                    if (password) {
                        password.focus();
                        password.select();
                    }
                }

                function ajaxLogin(form, button) {
                    if (form.dataset.sending) {
                        return;
                    }

                    form.dataset.sending = '1';

                    showError('');
                    setButton(button, 'loading');

                    fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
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
                            // Expired session token: reload to get a fresh one.
                            if (result.status === 419) {
                                return void window.location.reload();
                            }

                            if (result.ok && result.json.redirect) {
                                setButton(button, 'ok');

                                return mascot.success().then(function () {
                                    window.location.assign(result.json.redirect);
                                });
                            }

                            delete form.dataset.sending;

                            var errors = result.json.errors || {};
                            var first = Object.keys(errors).length ? [].concat(errors[Object.keys(errors)[0]])[0] : '';

                            failed(button, first || result.json.message);
                        })
                        .catch(function () {
                            // Network or script problem: fall back to the classic POST.
                            HTMLFormElement.prototype.submit.call(form);
                        });
                }

                document.addEventListener('click', function (event) {
                    var button = event.target.closest('[data-adm-submit]');

                    if (! button) {
                        return;
                    }

                    var form = button.closest('form');

                    if (! form) {
                        return;
                    }

                    // VeeValidate calls form.submit() once the fields are valid.
                    form.submit = function () { ajaxLogin(form, button); };

                    // Invalid fields: VeeValidate does not submit, so react here.
                    setTimeout(function () {
                        if (! form.dataset.sending && form.querySelector('.\\!border-red-600')) {
                            shake();
                            mascot.fail();
                        }
                    }, 180);
                });
            })();
        </script>
    @endpush
</x-admin::layouts.anonymous>
