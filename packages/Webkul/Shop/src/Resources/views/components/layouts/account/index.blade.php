<x-shop::layouts :has-feature="false">
    <!-- Page Title -->
    <x-slot:title>
        {{ $title ?? '' }}
    </x-slot>

    @push('styles')
        <link
            rel="stylesheet"
            href="{{ asset('ux/cuenta-ux.css') }}?v={{ @filemtime(public_path('ux/cuenta-ux.css')) }}"
        >
    @endpush

    <!-- Page Content (the account pages keep their markup; public/ux/cuenta-ux.css restyles it under .ac) -->
    <div
        class="ac container px-[60px] max-lg:px-8 max-md:px-4"
        style="--ac-kicker: {{ json_encode(trans('shop::app.ux.account.kicker')) }}"
    >
        <x-shop::layouts.account.breadcrumb />

        <div class="ac-layout mt-8 flex items-start gap-10 max-lg:gap-5 max-md:mt-5 max-md:grid ltr:max-md:gap-0 rtl:max-md:gap-0">
            {{ $slot }}
        </div>
    </div>
</x-shop::layouts>
