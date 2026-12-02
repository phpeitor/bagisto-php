<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.components.layouts.cookie.consent.your-cookie-consent-preferences')
    </x-slot>

    {!! view_render_event('bagisto.shop.settings.gdpr.consent.before') !!}

    <v-cookie-consent ref="cookie-consent"></v-cookie-consent>

    {!! view_render_event('bagisto.shop.settings.gdpr.consent.after') !!}

    @push('styles')
        <style>
            .ck { margin-bottom: 72px; color: var(--ux-ink, #26251E); }

            .ck-card {
                max-width: 860px;
                margin: 0 auto;
                padding: clamp(22px, 3.4vw, 40px);
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 22px;
                background: #fff;
                animation: ck-rise .55s var(--ux-ease, ease) both;
            }

            .ck-card > .flex:first-child { align-items: flex-end; }

            .ck-title { font-size: clamp(26px, 3vw, 38px); font-weight: 400; line-height: 1.1; letter-spacing: -.03em; }

            .ck-title::before {
                content: "/ " attr(data-ux-kicker);
                display: block;
                margin-bottom: 12px;
                font: 500 11px/1 var(--ux-mono, ui-monospace, monospace);
                letter-spacing: .1em;
                text-transform: uppercase;
                color: var(--ux-muted, #807D72);
            }

            .ck-lead { max-width: 480px; margin-top: 8px; font-size: 15px; line-height: 1.55; color: var(--ux-body, #5A5852); }

            .ck-save {
                flex: none;
                padding: 12px 22px;
                border-radius: 999px;
                font-size: 15px;
                font-weight: 500;
                color: #fff;
                background: var(--ux-ink, #26251E);
                cursor: pointer;
                transition: background-color .2s ease, transform .2s var(--ux-ease, ease);
            }

            .ck-save:hover { background: #000; transform: translateY(-1px); }

            .ck-list { display: grid; gap: 10px; margin-top: 28px; }

            .ck-row {
                margin: 0 !important;
                padding: 16px 18px;
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 16px;
                transition: border-color .2s ease, background-color .2s ease;
            }

            .ck-row:has(input[type="checkbox"]:checked) { border-color: var(--ux-ink, #26251E); background: var(--ux-canvas-soft, #FAFAF7); }

            .ck-row > label:first-child { font-size: 15.5px; font-weight: 500 !important; }

            /* Description left, switch right */
            .ck-row .flex.items-start { flex-direction: row-reverse; justify-content: space-between; align-items: center; gap: 18px; }
            .ck-row .flex.items-start > label { font-size: 14px; line-height: 1.55; color: var(--ux-body, #5A5852); }

            /* The real input stays sr-only (Bagisto control); its label becomes the switch */
            .ck-row input[type="checkbox"] + label {
                flex: none;
                position: relative;
                width: 44px;
                height: 26px;
                border-radius: 999px;
                font-size: 0 !important;
                background: var(--ux-line-strong, #CFCDC4);
                cursor: pointer;
                transition: background-color .25s ease;
            }

            .ck-row input[type="checkbox"] + label::before {
                content: "" !important;
                position: absolute;
                top: 3px;
                left: 3px;
                width: 20px;
                height: 20px;
                border-radius: 999px;
                background: #fff;
                box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
                transition: transform .3s cubic-bezier(.34, 1.56, .64, 1);
            }

            .ck-row input[type="checkbox"]:checked + label { background: #15803D; }
            .ck-row input[type="checkbox"]:checked + label::before { transform: translateX(18px); }
            .ck-row input[type="checkbox"]:focus-visible + label { outline: 2px solid var(--ux-accent, #F54E00); outline-offset: 2px; }

            /* Switch on the right, description on the left */
            .ck-row .flex.items-start > label:last-child { flex: 1; }

            @keyframes ck-rise { from { opacity: 0; transform: translateY(12px); } }

            @media (prefers-reduced-motion: reduce) {
                .ck-card, .ck-row input[type="checkbox"] + label::before { animation: none; transition: none; }
            }
        </style>
    @endpush

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-cookie-consent-template"
        >
            {!! view_render_event('bagisto.shop.settings.gdpr.consent.form.before') !!}

            <div class="ck container mt-10 px-[60px] max-lg:px-8 max-md:mt-6 max-md:px-4">
                <div class="ck-card">
                    <!-- Header -->
                    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
                        <div>
                            <h1
                                class="ck-title"
                                data-ux-kicker="@lang('shop::app.ux.cookies.kicker')"
                            >
                                @lang('shop::app.components.layouts.cookie.consent.your-cookie-consent-preferences')
                            </h1>

                            <p class="ck-lead">@lang('shop::app.ux.cookies.lead')</p>
                        </div>
            
                        <button 
                            type="submit"
                            class="ck-save"
                            @click="saveCookiePreferences"
                        >
                            @lang('shop::app.components.layouts.cookie.consent.save-and-continue')
                        </button>
                    </div>
                    
                    <div class="ck-list">
                        <!-- Cookie Categories -->
                        @php
                            $cookieConsentKeys = [
                                'basic_interaction'      => 'basic-interactions',
                                'experience_enhancement' => 'experience-enhancement',
                                'measurements'           => 'measurements',
                                'targeting_advertising'  => 'targeting-and-advertising'
                            ];
                        @endphp

                        <!-- Strictly Necessary -->
                        <x-shop::form.control-group class="ck-row">
                            <x-shop::form.control-group.label class="font-semibold">
                                @lang('shop::app.components.layouts.cookie.consent.strictly-necessary')
                            </x-shop::form.control-group.label>

                            <div class="flex items-start gap-2">
                                <x-shop::form.control-group.control
                                    type="checkbox"
                                    name="strictly_necessary"
                                    id="strictly_necessary"
                                    value="1"
                                    for="strictly_necessary"
                                />

                                <label
                                    class="cursor-pointer select-none max-sm:text-sm"
                                    for="strictly_necessary"
                                >
                                    {!! core()->getConfigData('general.gdpr.cookie_consent.strictly_necessary') !!}
                                </label>
                            </div>
                        </x-shop::form.control-group> 
                           
                        @foreach ($cookieConsentKeys as $key => $label)
                            <x-shop::form.control-group class="ck-row">
                                <x-shop::form.control-group.label class="font-semibold">
                                    @lang('shop::app.components.layouts.cookie.consent.' . $label)
                                </x-shop::form.control-group.label>

                                <div class="flex items-start gap-2">
                                    <x-shop::form.control-group.control
                                        type="hidden"
                                        name="{{ $key }}"
                                        value="0"
                                    />
                                    
                                    <x-shop::form.control-group.control
                                        type="checkbox"
                                        name="{{ $key }}"
                                        id="{{ $key }}"
                                        value="1"
                                        rules="required"
                                        for="{{ $key }}"
                                    />
        
                                    <label
                                        class="cursor-pointer select-none max-sm:text-sm"
                                        for="{{ $key }}"
                                    >
                                        {!! core()->getConfigData('general.gdpr.cookie_consent.' . $key) !!}
                                    </label>
                                </div>
                            </x-shop::form.control-group>
                        @endforeach
                    </div>
                </div>
            </div>

            {!! view_render_event('bagisto.shop.settings.gdpr.consent.form.after') !!}
        </script>

        <script type="module">
            const COOKIE_DOMAIN = '{{ config('session.domain') ?? request()->getHost() }}';

            app.component('v-cookie-consent', {
                template: '#v-cookie-consent-template',

                data() {
                    return {
                        cookieKeys: [
                            'strictly_necessary',
                            'basic_interaction',
                            'experience_enhancement',
                            'measurement',
                            'targeting_advertising'
                        ],
                    };
                },

                mounted() {
                    this.loadSavedCookies();
                },

                methods: {
                    loadSavedCookies() {
                        const cookies = document.cookie.split(';').reduce((acc, cookie) => {
                            const [name, value] = cookie.trim().split('=');

                            acc[name] = value;

                            return acc;
                        }, {});

                        this.cookieKeys.forEach(id => {
                            const element = document.getElementById(id);

                            if (element) element.checked = cookies[id] === "true";
                        });
                    },

                    saveCookiePreferences() {
                        this.cookieKeys.forEach(id => {
                            const isChecked = document.getElementById(id)?.checked || false;

                            this.setCookie(id, isChecked, 365 * 20);
                        });

                        window.location.href = '{{ route('shop.home.index') }}';
                    },

                    setCookie(name, value, expirationInDays) {
                        const date = new Date();
                        date.setTime(date.getTime() + expirationInDays * 24 * 60 * 60 * 1000);

                        let cookieString = `${name}=${value};expires=${date.toUTCString()};domain=${COOKIE_DOMAIN};path=/`;

                        if ({{ config('session.secure') ? 'true' : 'false' }}) {
                            cookieString += ';secure';
                        }

                        if ('{{ config('session.same_site') }}') {
                            cookieString += `;samesite={{ config('session.same_site') }}`;
                        }

                        document.cookie = cookieString;
                    }
                }
            });
        </script>
    @endPushOnce
</x-shop::layouts>
