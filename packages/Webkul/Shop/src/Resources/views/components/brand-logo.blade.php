@props([
    'height' => 26,
])

@php
    // 944 wide: the wordmark (908) plus the orange dot after the R.
    $ratio = 944 / 108;

    $width = (int) round($height * $ratio);

    $uid = 'phpeitor-wordmark-'.\Illuminate\Support\Str::random(8);
@endphp

<svg
    {{ $attributes->merge(['class' => 'phpeitor-brand-header block']) }}
    width="{{ $width }}"
    height="{{ $height }}"
    viewBox="-6 -4 944 108"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="PHPEITOR"
    v-pre
>
    <defs>
        <path
            id="{{ $uid }}"
            d="M16.607 27.510L22.994 0.000L108.175 0.000L93.484 63.272L36.697 63.272L28.394 99.035L0.000 99.035L14.690 35.763L71.478 35.763L73.394 27.510Z M124.175 0.000H152.175L129.182 99.035H101.182Z M196.175 0.000H224.175L201.182 99.035H173.182Z M115.929 35.517H215.929L209.428 63.517H109.428Z M256.782 27.510L263.169 0.000L348.350 0.000L333.659 63.272L276.872 63.272L268.569 99.035L240.175 99.035L254.865 35.763L311.653 35.763L313.569 27.510Z M472.525 0.000L387.344 0.000L380.957 27.510L466.138 27.510Z M447.185 35.763L379.040 35.763L372.653 63.273L440.798 63.273Z M455.919 71.525L370.737 71.525L364.350 99.035L449.531 99.035Z M488.525 0.000H516.525L493.532 99.035H465.532Z M532.525 0.000H632.525L626.024 28.000H526.024Z M568.525 0.000H596.525L573.532 99.035H545.532Z M648.525 0.000H764.525L758.024 28.000H642.024Z M632.033 71.035H748.033L741.532 99.035H625.532Z M648.525 0.000H676.525L653.532 99.035H625.532Z M736.525 0.000H764.525L741.532 99.035H713.532Z M797.132 27.510L803.519 0.000L888.700 0.000L874.009 63.272L817.222 63.272L808.919 99.035L780.525 99.035L795.215 35.763L852.003 35.763L853.919 27.510Z M840.525 50.000L868.525 50.000L896.525 99.035L868.525 99.035Z"
        />
        {{-- Black = the letters: the neon stroke only shows OUTSIDE them, so the
             seams between the pieces of each letter are not drawn. --}}
        {{-- Band of light that sweeps left to right (started by public/ux/phpeitor-ux.js). --}}
        <linearGradient id="{{ $uid }}-sweep" gradientUnits="userSpaceOnUse" x1="-260" y1="0" x2="0" y2="0">
            <stop offset="0" stop-color="#F43F5E" stop-opacity="0" />
            <stop offset=".55" stop-color="#F43F5E" />
            <stop offset=".8" stop-color="#FFE4E6" />
            <stop offset="1" stop-color="#F43F5E" stop-opacity="0" />
            <animateTransform attributeName="gradientTransform" type="translate" from="0 0" to="1180 0" dur="3.2s" begin="indefinite" fill="freeze" calcMode="spline" keyTimes="0;1" keySplines=".45 .05 .25 1" />
        </linearGradient>

        <mask id="{{ $uid }}-outside" maskUnits="userSpaceOnUse" x="-20" y="-20" width="940" height="150">
            <rect x="-20" y="-20" width="940" height="150" fill="#fff" />
            <use href="#{{ $uid }}" fill="#000" />
        </mask>
    </defs>

    <use href="#{{ $uid }}" fill="#26251E" />

    {{-- Brand dot, same accent orange as the store (like "amvsoft.tech●") --}}
    <circle class="phpeitor-dot" cx="922" cy="86" r="13" fill="#F54E00" />
    {{-- Neon outline lit by the sweep once on load and on hover (public/ux/phpeitor-ux.js). --}}
    <use href="#{{ $uid }}" class="phpeitor-trace" style="stroke: url(#{{ $uid }}-sweep)" mask="url(#{{ $uid }}-outside)" />
</svg>
