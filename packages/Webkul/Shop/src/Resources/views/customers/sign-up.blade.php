<!-- SEO Meta Content -->
@push('meta')
    <meta
        name="description"
        content="@lang('shop::app.customers.signup-form.page-title')"
    />

    <meta
        name="keywords"
        content="@lang('shop::app.customers.signup-form.page-title')"
    />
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
        @lang('shop::app.customers.signup-form.page-title')
    </x-slot>

    {!! view_render_event('bagisto.shop.customers.sign-up.logo.before') !!}

    <x-shop::auth.shell mode="register">
        <h1 data-ux-kicker="@lang('shop::app.ux.auth.kicker-signup')">@lang('shop::app.customers.signup-form.page-title')</h1>

        <p class="auth-lead">
            @lang('shop::app.customers.signup-form.form-signup-text')
        </p>

        <div class="mt-8">
            <x-shop::form :action="route('shop.customers.register.store')">
                <div class="auth-stagger">
                    {!! view_render_event('bagisto.shop.customers.signup_form_controls.before') !!}

                    <div class="auth-grid-2">
                        <!-- First Name -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('shop::app.customers.signup-form.first-name')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                id="first_name"
                                name="first_name"
                                rules="required"
                                :value="old('first_name')"
                                :label="trans('shop::app.customers.signup-form.first-name')"
                                :placeholder="trans('shop::app.customers.signup-form.first-name')"
                                :aria-label="trans('shop::app.customers.signup-form.first-name')"
                                aria-required="true"
                                autocomplete="given-name"
                            />

                            <x-shop::form.control-group.error control-name="first_name" />
                        </x-shop::form.control-group>

                        {!! view_render_event('bagisto.shop.customers.signup_form.first_name.after') !!}

                        <!-- Last Name -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('shop::app.customers.signup-form.last-name')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                id="last_name"
                                name="last_name"
                                rules="required"
                                :value="old('last_name')"
                                :label="trans('shop::app.customers.signup-form.last-name')"
                                :placeholder="trans('shop::app.customers.signup-form.last-name')"
                                :aria-label="trans('shop::app.customers.signup-form.last-name')"
                                aria-required="true"
                                autocomplete="family-name"
                            />

                            <x-shop::form.control-group.error control-name="last_name" />
                        </x-shop::form.control-group>
                    </div>

                    {!! view_render_event('bagisto.shop.customers.signup_form.last_name.after') !!}

                    <!-- Email -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('shop::app.customers.signup-form.email')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="email"
                            id="email"
                            name="email"
                            rules="required|email"
                            :value="old('email')"
                            :label="trans('shop::app.customers.signup-form.email')"
                            placeholder="email@example.com"
                            :aria-label="trans('shop::app.customers.signup-form.email')"
                            aria-required="true"
                            autocomplete="email"
                            autocapitalize="none"
                            spellcheck="false"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    {!! view_render_event('bagisto.shop.customers.signup_form.email.after') !!}

                    <!-- Password -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('shop::app.customers.signup-form.password')
                        </x-shop::form.control-group.label>

                        <div class="auth-pass">
                            <x-shop::form.control-group.control
                                type="password"
                                id="password"
                                name="password"
                                rules="required|strong_password"
                                :value="old('password')"
                                :label="trans('shop::app.customers.signup-form.password')"
                                :placeholder="trans('shop::app.customers.signup-form.password')"
                                ref="password"
                                :aria-label="trans('shop::app.customers.signup-form.password')"
                                aria-required="true"
                                aria-describedby="password-meter"
                                autocomplete="new-password"
                                data-auth-caps
                            />

                            @include('shop::customers.partials.password-toggle', ['target' => 'password'])
                        </div>

                        @include('shop::customers.partials.caps-hint', ['target' => 'password'])

                        @include('shop::customers.partials.password-rule')

                        <!-- Strength meter -->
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
                                <span>@lang('shop::app.customers.auth.strength-hint')</span>

                                <span class="auth-meter__label" aria-live="polite"></span>
                            </div>
                        </div>

                        <x-shop::form.control-group.error control-name="password" />
                    </x-shop::form.control-group>

                    {!! view_render_event('bagisto.shop.customers.signup_form.password.after') !!}

                    <!-- Confirm Password -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label>
                            @lang('shop::app.customers.signup-form.confirm-pass')
                        </x-shop::form.control-group.label>

                        <div class="auth-pass">
                            <x-shop::form.control-group.control
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                rules="confirmed:@password"
                                value=""
                                :label="trans('shop::app.customers.signup-form.password')"
                                :placeholder="trans('shop::app.customers.signup-form.confirm-pass')"
                                :aria-label="trans('shop::app.customers.signup-form.confirm-pass')"
                                aria-required="true"
                                autocomplete="new-password"
                                data-auth-caps
                            />

                            @include('shop::customers.partials.password-toggle', ['target' => 'password_confirmation'])
                        </div>

                        @include('shop::customers.partials.caps-hint', ['target' => 'password_confirmation'])

                        <!-- Live match feedback -->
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

                    {!! view_render_event('bagisto.shop.customers.signup_form.password_confirmation.after') !!}

                    <!-- Captcha -->
                    @if (core()->getConfigData('customer.captcha.credentials.status'))
                        <x-shop::form.control-group>
                            {!! \Webkul\Customer\Facades\Captcha::render() !!}

                            <x-shop::form.control-group.error control-name="g-recaptcha-response" />
                        </x-shop::form.control-group>
                    @endif

                    <!-- Subscribed Button -->
                    @if (core()->getConfigData('customer.settings.create_new_account_options.news_letter'))
                        <div class="mb-5 flex select-none items-center gap-1.5">
                            <input
                                type="checkbox"
                                name="is_subscribed"
                                id="is-subscribed"
                                class="peer hidden"
                            />

                            <label
                                class="icon-uncheck peer-checked:icon-check-box cursor-pointer text-2xl text-navyBlue peer-checked:text-navyBlue"
                                for="is-subscribed"
                            ></label>

                            <label
                                class="cursor-pointer select-none text-base text-zinc-500 max-sm:text-sm ltr:pl-0 rtl:pr-0"
                                for="is-subscribed"
                            >
                                @lang('shop::app.customers.signup-form.subscribe-to-newsletter')
                            </label>
                        </div>
                    @endif

                    {!! view_render_event('bagisto.shop.customers.signup_form.newsletter_subscription.after') !!}

                    @if(
                        core()->getConfigData('general.gdpr.settings.enabled')
                        && core()->getConfigData('general.gdpr.agreement.enabled')
                    )
                        <div>
                            <div class="mb-2 flex select-none items-center gap-1.5">
                                <x-shop::form.control-group.control
                                    type="checkbox"
                                    name="agreement"
                                    id="agreement"
                                    value="0"
                                    rules="required"
                                    for="agreement"
                                />

                                <label
                                    class="cursor-pointer select-none text-base text-zinc-500 max-sm:text-sm"
                                    for="agreement"
                                    v-pre
                                >
                                    {{ core()->getConfigData('general.gdpr.agreement.agreement_label') }}
                                </label>

                                @if (core()->getConfigData('general.gdpr.agreement.agreement_content'))
                                    <span
                                        class="cursor-pointer text-base text-navyBlue max-sm:text-sm"
                                        @click="$refs.termsModal.open()"
                                    >
                                        @lang('shop::app.customers.signup-form.click-here')
                                    </span>
                                @endif
                            </div>

                            <x-shop::form.control-group.error control-name="agreement" />
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="auth-submit mt-6"
                        data-auth-submit
                        data-idle="@lang('shop::app.customers.signup-form.button-title')"
                        data-loading="@lang('shop::app.customers.auth.register.loading')"
                    >
                        <span class="auth-spinner" aria-hidden="true"></span>

                        <span data-label>@lang('shop::app.customers.signup-form.button-title')</span>
                    </button>

                    @if ($socialLinks !== '')
                        <div>
                            <div class="auth-divider">@lang('shop::app.customers.auth.or-continue')</div>

                            <div class="auth-social">
                                {!! $socialLinks !!}
                            </div>
                        </div>
                    @endif

                    {!! view_render_event('bagisto.shop.customers.signup_form_controls.after') !!}
                </div>
            </x-shop::form>
        </div>

        <p class="auth-switch">
            @lang('shop::app.customers.signup-form.account-exists')

            <a href="{{ route('shop.customer.session.index') }}">
                @lang('shop::app.customers.signup-form.sign-in-button')
            </a>
        </p>
    </x-shop::auth.shell>

    @push('scripts')
        {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}
    @endpush

    <!-- Terms & Conditions Modal -->
    <x-shop::modal ref="termsModal">
        <x-slot:toggle></x-slot>

        <x-slot:header class="!p-5">
            <p>@lang('shop::app.customers.signup-form.terms-conditions')</p>
        </x-slot>

        <x-slot:content class="!p-5">
            <div class="max-h-[500px] overflow-auto">
                {!! core()->getConfigData('general.gdpr.agreement.agreement_content') !!}
            </div>
        </x-slot>
    </x-admin::modal>
</x-shop::layouts>
