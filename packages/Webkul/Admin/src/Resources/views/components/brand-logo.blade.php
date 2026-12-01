{{--
    AMV admin logo, redrawn as SVG from the old 312x132 PNG (same coordinates):
    outlined bands in blue + red "circuit" traces ending in pads.

    Same effect as the store's PHPEITOR wordmark: a band of neon light sweeps
    left to right over the strokes once on load and again on hover / focus.
    Colours, hover and the sweep trigger live in public/ux/admin-ux.css / admin-ux.js.
    Usage: <x-admin::brand-logo :height="34" />
--}}
@props([
    'height' => 34,
])

@php
    $ratio = 268 / 116;

    $width = (int) round($height * $ratio);

    $uid = 'amv-logo-'.\Illuminate\Support\Str::random(8);

    // Shared geometry: drawn once in its colours, once more as the neon pass.
    $bands = 'M31.7 26H58.3L128.3 113.3H101.7Z M45 26L115 113.3 M101.7 26H128.3L173.3 80.7L160 96.7Z M115 26L166.7 88.7 M191.7 26H218.3V113.3H191.7Z M205 26V113.3';

    $traces = 'M31.7 26V121.7 M44.3 41.7V125 M57.3 57.8V121.7 M101.7 80.3V26 M115 96.7V42.2 M127.7 113.3V57.6 M160 64.6L191.7 26.6 M166.7 72.7L191.7 43 M173.3 80.7L191.7 58.8 M218.3 80.7L261.7 27V17.6 M218.3 97.3L275 26.6V15.3 M218.3 112.7L287.3 27.3V17.6';

    $pads = [[31.7, 121.7], [44.3, 125], [57.3, 121.7], [261.7, 17.6], [275, 15.3], [287.3, 17.6]];
@endphp

<svg
    {{ $attributes->merge(['class' => 'amv-logo block']) }}
    width="{{ $width }}"
    height="{{ $height }}"
    viewBox="25 11 268 116"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="AMV"
    v-pre
>
    <defs>
        <linearGradient id="{{ $uid }}-sweep" gradientUnits="userSpaceOnUse" x1="-70" y1="0" x2="0" y2="0">
            <stop offset="0" stop-color="#F43F5E" stop-opacity="0" />
            <stop offset=".55" stop-color="#F43F5E" />
            <stop offset=".8" stop-color="#FFE4E6" />
            <stop offset="1" stop-color="#F43F5E" stop-opacity="0" />
            <animateTransform attributeName="gradientTransform" type="translate" from="0 0" to="380 0" dur="2.6s" begin="indefinite" fill="freeze" calcMode="spline" keyTimes="0;1" keySplines=".45 .05 .25 1" />
        </linearGradient>
    </defs>

    <g fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path class="amv-logo__traces" d="{{ $traces }}" stroke-width="2.4" />
        <path class="amv-logo__bands" d="{{ $bands }}" stroke-width="2.8" />
    </g>

    <g class="amv-logo__pads">
        @foreach ($pads as [$cx, $cy])
            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3" />
        @endforeach
    </g>

    {{-- Neon pass (lit only while the gradient sweeps across) --}}
    <g class="amv-logo__trace" fill="none" stroke="url(#{{ $uid }}-sweep)" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round">
        <path d="{{ $traces }}" />
        <path d="{{ $bands }}" />
    </g>
</svg>
