@props([
    'hasHeader'  => true,
    'hasFeature' => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>

<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
>
    <head>

        {!! view_render_event('bagisto.shop.layout.head.before') !!}

        {{-- Every tab reads "<page> · Metadatape Store"; the home title already is the brand. --}}
        @php
            $uxBrand = 'Metadatape Store';
            // Slots arrive already escaped ("What&#039;s New"): decode before {{ }} escapes once more,
            // otherwise the tab showed "What&amp;#039;s New".
            $uxTitle = html_entity_decode(strip_tags((string) ($title ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');

            // Drop a brand already typed in the SEO title ("Metadatape Store - SaaS") to avoid doubling it.
            $uxTitle = trim(preg_replace('/\s*[-–—|·:]?\s*'.preg_quote($uxBrand, '/').'\s*[-–—|·:]?\s*/iu', ' ', $uxTitle));

            // Same for the short brand at either end ("What's New - Metadatape"), never in the middle.
            $uxTitle = trim(preg_replace('/^\s*Metadatape\s*[-–—|·:]\s*|\s*[-–—|·:]\s*Metadatape\s*$/iu', '', $uxTitle));
        @endphp

        <title>{{ $uxTitle === '' ? $uxBrand : $uxTitle.' · '.$uxBrand }}</title>

        <meta charset="UTF-8">

        <meta
            http-equiv="X-UA-Compatible"
            content="IE=edge"
        >
        <meta
            http-equiv="content-language"
            content="{{ app()->getLocale() }}"
        >

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta
            name="base-url"
            content="{{ url()->to('/') }}"
        >
        <meta
            name="currency"
            content="{{ core()->getCurrentCurrency()->toJson() }}"
        >
        <meta 
            name="generator" 
            content="Bagisto"
        >

        @stack('meta')

        @php($uxFavicon = core()->getCurrentChannel()->favicon_url ?? bagisto_asset('images/favicon.ico'))

        <link
            rel="icon"
            type="image/png"
            sizes="80x80"
            href="{{ $uxFavicon }}"
        />

        <link
            rel="apple-touch-icon"
            href="{{ $uxFavicon }}"
        />

        <meta
            name="theme-color"
            content="#F7F7F4"
        >

        @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
            crossorigin
        />

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        />

        <link
            rel="preload" as="style"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        @stack('styles')

        {{-- PHPEITOR UX layer (amvsoft.tech look): Geist type, logo sweep, toasts, scroll reveal, header (public/ux) --}}
        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Geist:wght@300..700&family=Geist+Mono:wght@400;500&display=swap"
        />

        <link
            rel="stylesheet"
            href="{{ asset('ux/phpeitor-ux.css') }}?v={{ @filemtime(public_path('ux/phpeitor-ux.css')) }}"
        />

        <link
            rel="stylesheet"
            href="{{ asset('ux/combo-select.css') }}?v={{ @filemtime(public_path('ux/combo-select.css')) }}"
        />

        <style>
            {!! core()->getConfigData('general.content.custom_scripts.custom_css') !!}
        </style>

        @if(core()->getConfigData('general.content.speculation_rules.enabled'))
            <script type="speculationrules">
                @json(core()->getSpeculationRules(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            </script>
        @endif

        {!! view_render_event('bagisto.shop.layout.head.after') !!}

    </head>

    <body>
        {!! view_render_event('bagisto.shop.layout.body.before') !!}

        <a
            href="#main"
            class="skip-to-main-content-link"
        >
            Skip to main content
        </a>

        <!-- Built With Bagisto -->
        <div id="app">
            <!-- Flash Message Blade Component -->
            <x-shop::flash-group />

            <!-- Confirm Modal Blade Component -->
            <x-shop::modal.confirm />

            <!-- Page Header Blade Component -->
            @if ($hasHeader)
                <x-shop::layouts.header />
            @endif

            @if(
                core()->getConfigData('general.gdpr.settings.enabled')
                && core()->getConfigData('general.gdpr.cookie.enabled')
            )
                <x-shop::layouts.cookie />
            @endif

            {!! view_render_event('bagisto.shop.layout.content.before') !!}

            <!-- Page Content Blade Component -->
            <main id="main" class="bg-white">
                {{ $slot }}
            </main>

            {!! view_render_event('bagisto.shop.layout.content.after') !!}


            <!-- Page Services Blade Component -->
            @if ($hasFeature)
                <x-shop::layouts.services />
            @endif

            <!-- Page Footer Blade Component -->
            @if ($hasFooter)
                <x-shop::layouts.footer />
            @endif
        </div>

        {!! view_render_event('bagisto.shop.layout.body.after') !!}

        @stack('scripts')

        {!! view_render_event('bagisto.shop.layout.vue-app-mount.before') !!}
        <script>
            /**
             * Load event, the purpose of using the event is to mount the application
             * after all of our `Vue` components which is present in blade file have
             * been registered in the app. No matter what `app.mount()` should be
             * called in the last.
             */
            window.addEventListener("load", function (event) {
                app.mount("#app");
            });
        </script>

        {!! view_render_event('bagisto.shop.layout.vue-app-mount.after') !!}

        {{-- data-ai3d: 3D brain module, loaded by phpeitor-ux.js only when its section is near --}}
        <script
            src="{{ asset('ux/phpeitor-ux.js') }}?v={{ @filemtime(public_path('ux/phpeitor-ux.js')) }}"
            data-ai3d="{{ asset('ux/ai-brain-3d.js') }}?v={{ @filemtime(public_path('ux/ai-brain-3d.js')) }}"
            defer
        ></script>

        {{-- Searchable country / state selects (select[data-combo]) --}}
        <script
            src="{{ asset('ux/combo-select.js') }}?v={{ @filemtime(public_path('ux/combo-select.js')) }}"
            data-search="@lang('shop::app.ux.combo.search')"
            data-empty="@lang('shop::app.ux.combo.empty')"
            defer
        ></script>

        {{-- Peru: department / province / district pickers on address forms (public/ux/ubigeo-pe.*) --}}
        <script
            src="{{ asset('ux/ubigeo-pe.js') }}?v={{ @filemtime(public_path('ux/ubigeo-pe.js')) }}"
            data-src="{{ asset('ux/ubigeo-pe.json') }}?v={{ @filemtime(public_path('ux/ubigeo-pe.json')) }}"
            data-department="@lang('shop::app.ux.ubigeo.department')"
            data-province="@lang('shop::app.ux.ubigeo.province')"
            data-district="@lang('shop::app.ux.ubigeo.district')"
            data-label="@lang('shop::app.ux.ubigeo.label')"
            data-tax="{{ json_encode(trans('shop::app.ux.tax-id'), JSON_UNESCAPED_UNICODE) }}"
            defer
        ></script>

        <script type="text/javascript">
            {!! core()->getConfigData('general.content.custom_scripts.custom_javascript') !!}
        </script>
    </body>
</html>
