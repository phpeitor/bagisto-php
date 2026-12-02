<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.customers.login-form.page-title')"/>

    <meta name="keywords" content="@lang('shop::app.customers.login-form.page-title')"/>
@endPush

@php
    $socialLinks = trim((string) view_render_event('bagisto.shop.customers.login_form_controls.after'));
@endphp

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.login-form.page-title')
    </x-slot>

    {!! view_render_event('bagisto.shop.customers.login.logo.before') !!}

    {!! view_render_event('bagisto.shop.customers.login.logo.after') !!}

    <x-shop::auth.shell
        mode="login"
        :success-redirect="$successRedirect ?? null"
        :success-provider="$successProvider ?? null"
        :success-avatar="$successAvatar ?? null"
        :success-customer="$successCustomer ?? null"
    >
        <h1 data-ux-kicker="@lang('shop::app.ux.auth.kicker-login')">@lang('shop::app.customers.login-form.page-title')</h1>

        <p class="auth-lead">
            @lang('shop::app.customers.login-form.form-login-text')
        </p>

        {!! view_render_event('bagisto.shop.customers.login.before') !!}

        <div class="mt-8">
            <x-shop::form
                :action="route('shop.customer.session.create')"
                data-auth-ajax
            >
                <div class="auth-stagger">
                    {!! view_render_event('bagisto.shop.customers.login_form_controls.before') !!}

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
                            value=""
                            :label="trans('shop::app.customers.login-form.email')"
                            placeholder="email@example.com"
                            :aria-label="trans('shop::app.customers.login-form.email')"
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
                            @lang('shop::app.customers.login-form.password')
                        </x-shop::form.control-group.label>

                        <div class="auth-pass">
                            <x-shop::form.control-group.control
                                type="password"
                                id="password"
                                name="password"
                                rules="required|min:6"
                                value=""
                                :label="trans('shop::app.customers.login-form.password')"
                                :placeholder="trans('shop::app.customers.login-form.password')"
                                :aria-label="trans('shop::app.customers.login-form.password')"
                                aria-required="true"
                                autocomplete="current-password"
                                data-auth-caps
                            />

                            @include('shop::customers.partials.password-toggle', ['target' => 'password'])
                        </div>

                        @include('shop::customers.partials.caps-hint', ['target' => 'password'])

                        <x-shop::form.control-group.error control-name="password" />
                    </x-shop::form.control-group>

                    <div class="mb-6 flex justify-end">
                        <a
                            href="{{ route('shop.customers.forgot_password.create') }}"
                            class="auth-link"
                        >
                            @lang('shop::app.customers.login-form.forgot-pass')
                        </a>
                    </div>

                    <!-- Captcha -->
                    @if (core()->getConfigData('customer.captcha.credentials.status'))
                        <x-shop::form.control-group class="mb-6">
                            {!! \Webkul\Customer\Facades\Captcha::render() !!}

                            <x-shop::form.control-group.error control-name="g-recaptcha-response" />
                        </x-shop::form.control-group>
                    @endif

                    <!-- Login error (filled by components/auth/shell; stays until the user types again) -->
                    <p
                        class="auth-error"
                        role="alert"
                        aria-live="assertive"
                        data-auth-error
                        @if (! session('customer_login_social_error')) hidden @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4M12 16h.01"/>
                        </svg>

                        <span data-text>{{ session('customer_login_social_error') ? trans('shop::app.customers.auth.social.error', ['provider' => trans('shop::app.customers.auth.social.providers.'.session('customer_login_social_error'))]) : '' }}</span>
                    </p>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="auth-submit"
                        data-auth-submit
                        data-idle="@lang('shop::app.customers.login-form.button-title')"
                        data-loading="@lang('shop::app.customers.auth.login.loading')"
                        data-success="@lang('shop::app.customers.auth.login.success')"
                        data-error="@lang('shop::app.customers.login-form.invalid-credentials')"
                    >
                        <span class="auth-spinner" aria-hidden="true"></span>

                        <span data-label>@lang('shop::app.customers.login-form.button-title')</span>
                    </button>

                    @if ($socialLinks !== '')
                        <div>
                            <div class="auth-divider">@lang('shop::app.customers.auth.or-continue')</div>

                            <div class="auth-social">
                                {!! $socialLinks !!}
                            </div>
                        </div>
                    @endif
                </div>
            </x-shop::form>
        </div>

        {!! view_render_event('bagisto.shop.customers.login.after') !!}

        <p class="auth-switch">
            @lang('shop::app.customers.login-form.new-customer')

            <a href="{{ route('shop.customers.register.index') }}">
                @lang('shop::app.customers.login-form.create-your-account')
            </a>
        </p>
    </x-shop::auth.shell>

    @push('scripts')
        {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}
    @endpush
</x-shop::layouts>
