{{--
    Sad elephant on the kart (403 / 404), shared by the store and admin error pages.
    404: public/media/errores/fallo.* — loop cut from 404.mp4 (7.0-9.3 s: calm → sad with red X → calm).
    403: public/media/errores/normal.webp — still frame of the calm elephant (1.0 s of 404.mp4).
    Same look as the static nginx pages in public/errores/.
--}}
<figure class="ux-kart ux-kart--{{ $errorCode }}">
    @if ($errorCode === 403)
        {{-- 403: calm elephant, still frame (1.0 s of 404.mp4) --}}
        <img
            class="ux-kart__video"
            src="{{ asset('media/errores/normal.webp') }}"
            alt=""
            width="600"
            height="600"
        >
    @else
    <video
        class="ux-kart__video"
        poster="{{ asset('media/errores/fallo.webp') }}"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        aria-hidden="true"
        tabindex="-1"
    >
        <source src="{{ asset('media/errores/fallo.webm') }}" type="video/webm">
        <source src="{{ asset('media/errores/fallo.mp4') }}" type="video/mp4">
    </video>
    @endif

    <figcaption class="ux-kart__tag">
        <span class="ux-kart__dot" aria-hidden="true"></span>
        {{ $errorCode }} · @lang('shop::app.ux.error.kart-' . $errorCode)
    </figcaption>
</figure>

@pushOnce('styles')
    <style>
        .ux-kart {
            position: relative;
            width: clamp(220px, 26vw, 240px);
            aspect-ratio: 1;
            margin: 0 0 22px;
            overflow: hidden;
            border: 1px solid #E6E5E0;
            border-radius: 28px;
            background: #D9D5CF url("{{ asset('media/errores/fallo.webp') }}") center / cover no-repeat;
            box-shadow: 0 1px 0 rgba(255, 255, 255, .7) inset, 0 18px 40px -18px rgba(38, 37, 30, .35);
            animation: ux-kart-in .5s cubic-bezier(.22, 1, .36, 1) both;
        }

        .ux-kart--403 { background-image: url("{{ asset('media/errores/normal.webp') }}"); }

        .ux-kart__video { display: block; width: 100%; height: 100%; object-fit: cover; }

        .ux-kart__tag {
            position: absolute;
            left: 50%;
            bottom: 10px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border: 1px solid rgba(38, 37, 30, .1);
            border-radius: 999px;
            font: 500 10.5px/1.4 "Geist Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            letter-spacing: .02em;
            white-space: nowrap;
            color: #26251E;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            transform: translateX(-50%);
        }

        .ux-kart__dot { width: 6px; height: 6px; border-radius: 50%; background: #E5484D; animation: ux-kart-blink 1.15s ease-in-out infinite; }

        @keyframes ux-kart-in { from { opacity: 0; transform: translateY(8px) scale(.97); } }
        @keyframes ux-kart-blink { 50% { opacity: .25; } }

        @media (prefers-reduced-motion: reduce) {
            .ux-kart, .ux-kart__dot { animation: none; }
            .ux-kart__video { display: none; }
        }
    </style>
@endPushOnce
