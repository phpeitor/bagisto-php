{{--
    Shared shell for the customer sign-in / sign-up / forgot-password pages: animated brand panel
    on the left (hidden on small screens) and the form card on the right.

    Usage: <x-shop::auth.shell mode="login|register|forgot"> ...form... </x-shop::auth.shell>

    All styles are plain CSS scoped under .auth-* (no new Tailwind classes, so
    the theme doesn't need to be rebuilt). Motion respects prefers-reduced-motion.
--}}
@props([
    'mode' => 'login',
    'successRedirect' => null,
    'successProvider' => null,
    'successAvatar' => null,
    'successCustomer' => null,
])

@php
    $prefix = 'shop::app.customers.auth.'.$mode;

    // Real store categories for the chips over the mascot (links, not plain labels).
    $uxCategories = app(\Webkul\Category\Repositories\CategoryRepository::class)
        ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)
        ->take(4);

    // trans() returns the key itself (a string) when a locale lacks these lists.
    $terminalLines = is_array($lines = trans($prefix.'.terminal')) ? $lines : [];

    $benefits = is_array($items = trans($prefix.'.benefits')) ? $items : [];

    // trans() doesn't replace placeholders inside lists: fill :minutes (link lifetime) here.
    $benefits = array_map(
        fn ($item) => str_replace(':minutes', (string) config('auth.passwords.customers.expire', 60), $item),
        $benefits
    );

    // Welcome panel after Google/GitHub (see SocialLogin LoginController + SessionController::index).
    $socialName = $successProvider
        ? trans('shop::app.customers.auth.social.providers.'.$successProvider)
        : null;

    if ($socialName === 'shop::app.customers.auth.social.providers.'.$successProvider) {
        $socialName = ucfirst((string) $successProvider);
    }

    $socialFirstName = trim((string) ($successCustomer->first_name ?? ''));

    $socialInitial = mb_strtoupper(mb_substr($socialFirstName ?: (string) ($successCustomer->email ?? '?'), 0, 1));

    $socialToProfile = $successRedirect
        && rtrim(parse_url($successRedirect, PHP_URL_PATH) ?? '', '/') === rtrim(parse_url(route('shop.customers.account.profile.index'), PHP_URL_PATH) ?? '', '/');
@endphp

<div
    class="auth-shell auth-shell--{{ $mode }}"
    @if ($successRedirect) data-auth-success-redirect="{{ $successRedirect }}" @endif
>
    <!-- Brand panel (decorative + benefits) -->
    <aside class="auth-aside" v-pre>
        <div class="auth-aurora" aria-hidden="true">
            <span class="auth-blob auth-blob--1"></span>
            <span class="auth-blob auth-blob--2"></span>
            <span class="auth-blob auth-blob--3"></span>
        </div>

        <div class="auth-aside__inner">
            <a
                href="{{ route('shop.home.index') }}"
                class="auth-aside__logo"
                aria-label="Metadatape Store"
            >
                <x-shop::brand-logo :height="26" />
            </a>

            <div class="auth-aside__body">
                <h2 class="auth-aside__title">@lang($prefix.'.title')</h2>

                <p class="auth-aside__subtitle">@lang($prefix.'.subtitle')</p>

                @if ($mode === 'login')
                    <!-- Mascot stage: three clips cut from elephpant.mp4, stacked with a short crossfade
                         (idle loop / success / fail), same pattern as the HFC and Outbound portals. -->
                    <div class="auth-stage" data-auth-mascot>
                        <video class="clip-reposo" poster="{{ asset('media/elephpant/reposo.webp') }}" muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1">
                            <source src="{{ asset('media/elephpant/reposo.webm') }}" type="video/webm">
                            <source src="{{ asset('media/elephpant/reposo.mp4') }}" type="video/mp4">
                        </video>

                        <video class="clip-exito" muted playsinline preload="auto" aria-hidden="true" tabindex="-1">
                            <source src="{{ asset('media/elephpant/exito.webm') }}" type="video/webm">
                            <source src="{{ asset('media/elephpant/exito.mp4') }}" type="video/mp4">
                        </video>

                        <video class="clip-fallo" muted playsinline preload="auto" aria-hidden="true" tabindex="-1">
                            <source src="{{ asset('media/elephpant/fallo.webm') }}" type="video/webm">
                            <source src="{{ asset('media/elephpant/fallo.mp4') }}" type="video/mp4">
                        </video>

                        <ul class="auth-chips" aria-label="@lang('shop::app.customers.auth.categories')">
                            @foreach ($uxCategories as $category)
                                <li><a href="{{ $category->url }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @else
                <!-- Typing terminal -->
                <div class="auth-terminal" aria-hidden="true">
                    <div class="auth-terminal__bar">
                        <span></span><span></span><span></span>

                        <em>phpeitor — zsh</em>
                    </div>

                    <pre
                        class="auth-terminal__screen"
                        data-auth-terminal='@json($terminalLines)'
                    ></pre>
                </div>
                @endif

                <ul class="auth-benefits">
                    @foreach ($benefits as $benefit)
                        <li style="--i: {{ $loop->index }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>

                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="auth-aside__foot">@lang('shop::app.customers.auth.secure-note')</p>
        </div>
    </aside>

    <!-- Form side -->
    <main class="auth-main">
        <a
            href="{{ route('shop.home.index') }}"
            class="auth-main__logo"
            aria-label="Metadatape Store"
        >
            <x-shop::brand-logo :height="24" />
        </a>

        <div class="auth-card" data-auth-card>
            {{ $slot }}

            @if ($mode === 'login')
                <!-- Social sign-in veil: "connecting" while leaving for Google/GitHub,
                     "welcome" when coming back signed in. v-pre: customer names are not Vue templates. -->
                @if ($successRedirect)
                    <div
                        class="auth-veil auth-veil--ok"
                        data-auth-veil="ok"
                        role="status"
                        aria-live="polite"
                        hidden
                        v-pre
                    >
                        <div class="auth-veil__who">
                            <span class="auth-veil__avatar" aria-hidden="true">
                                <span>{{ $socialInitial }}</span>

                                @if ($successAvatar)
                                    <img
                                        src="{{ $successAvatar }}"
                                        alt=""
                                        referrerpolicy="no-referrer"
                                        onerror="this.remove()"
                                    >
                                @endif
                            </span>

                            @if ($successProvider && view()->exists('social_login::icons.'.$successProvider))
                                <span class="auth-veil__provider" aria-hidden="true">
                                    @include('social_login::icons.'.$successProvider)
                                </span>
                            @endif

                            <svg class="auth-veil__ring" viewBox="0 0 120 120" aria-hidden="true">
                                <circle cx="60" cy="60" r="56"/>
                            </svg>
                        </div>

                        @if ($socialName)
                            <p class="auth-veil__kicker">
                                @lang('shop::app.customers.auth.social.signed-with', ['provider' => $socialName])
                            </p>
                        @endif

                        <h2 class="auth-veil__title">
                            {{ $socialFirstName
                                ? trans('shop::app.customers.auth.social.hello', ['name' => $socialFirstName])
                                : trans('shop::app.customers.auth.social.hello-guest') }}
                        </h2>

                        <ol class="auth-veil__steps">
                            @if ($socialName)
                                <li style="--i: 0">
                                    <span class="auth-veil__dot"></span>
                                    @lang('shop::app.customers.auth.social.step-verified', ['provider' => $socialName])
                                </li>
                            @endif

                            <li style="--i: 1">
                                <span class="auth-veil__dot"></span>
                                @lang('shop::app.customers.auth.social.step-session')
                            </li>

                            <li style="--i: 2" class="is-going">
                                <span class="auth-veil__dot"></span>
                                @lang($socialToProfile ? 'shop::app.customers.auth.social.step-profile' : 'shop::app.customers.auth.social.step-back')
                            </li>
                        </ol>

                        <div class="auth-veil__bar" aria-hidden="true"><span></span></div>

                        <a href="{{ $successRedirect }}" class="auth-veil__go" data-auth-veil-go>
                            @lang('shop::app.customers.auth.social.go-now')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                @else
                    <div
                        class="auth-veil auth-veil--wait"
                        data-auth-veil="wait"
                        data-title="@lang('shop::app.customers.auth.social.connecting')"
                        data-text="@lang('shop::app.customers.auth.social.connecting-text')"
                        role="status"
                        aria-live="polite"
                        hidden
                        v-pre
                    >
                        <div class="auth-veil__who">
                            <span class="auth-veil__icon" data-veil-icon aria-hidden="true"></span>

                            <svg class="auth-veil__spin" viewBox="0 0 120 120" aria-hidden="true">
                                <circle cx="60" cy="60" r="56"/>
                            </svg>
                        </div>

                        <h2 class="auth-veil__title" data-veil-title></h2>

                        <p class="auth-veil__text" data-veil-text></p>

                        <div class="auth-veil__dots" aria-hidden="true"><i></i><i></i><i></i></div>

                        <p class="auth-veil__slow" data-veil-slow hidden>
                            @lang('shop::app.customers.auth.social.slow')

                            <button type="button" class="auth-link" data-veil-cancel>
                                @lang('shop::app.customers.auth.social.cancel')
                            </button>
                        </p>
                    </div>
                @endif
            @endif
        </div>

        <p class="auth-main__copy">
            @lang('shop::app.customers.login-form.footer', ['current_year' => date('Y')])
        </p>
    </main>
</div>

@pushOnce('styles')
    <style>
        .auth-shell {
            --auth-navy: #060C3B;
            --auth-navy-2: #0B1457;
            --auth-accent: #3B5BFF;
            --auth-cyan: #22D3EE;
            --auth-ok: #15803D;
            --auth-bad: #B91C1C;
            --auth-ease: cubic-bezier(.22, 1, .36, 1);
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            min-height: 100vh;
            min-height: 100dvh;
            background: #F7F8FC;
        }

        @media (min-width: 1024px) {
            .auth-shell { grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr); }
        }

        /* Vue replaces #app on window load: keep the animated parts hidden and still
           until then, so the entrance plays once, on the final DOM, without a flash. */
        #app:not([data-v-app]) .auth-card,
        #app:not([data-v-app]) .auth-aside__body { visibility: hidden; }
        #app:not([data-v-app]) .auth-shell * { animation: none !important; }

        /* ---------- Brand panel ---------- */
        .auth-aside {
            display: none;
            position: relative;
            overflow: hidden;
            color: #E2E8F0;
            background:
                radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px) 0 0 / 22px 22px,
                linear-gradient(160deg, var(--auth-navy) 0%, var(--auth-navy-2) 100%);
        }

        @media (min-width: 1024px) {
            .auth-aside { display: block; }
        }

        .auth-aurora { position: absolute; inset: 0; pointer-events: none; }

        .auth-blob {
            position: absolute;
            border-radius: 9999px;
            filter: blur(70px);
            opacity: .55;
            will-change: transform;
        }

        .auth-blob--1 { width: 420px; height: 420px; left: -120px; top: -80px; background: #3B5BFF; animation: auth-drift-1 18s var(--auth-ease) infinite alternate; }
        .auth-blob--2 { width: 340px; height: 340px; right: -100px; top: 35%; background: #7C3AED; opacity: .4; animation: auth-drift-2 22s var(--auth-ease) infinite alternate; }
        .auth-blob--3 { width: 300px; height: 300px; left: 20%; bottom: -140px; background: #22D3EE; opacity: .3; animation: auth-drift-3 26s var(--auth-ease) infinite alternate; }

        @keyframes auth-drift-1 { to { transform: translate(90px, 70px) scale(1.15); } }
        @keyframes auth-drift-2 { to { transform: translate(-80px, -60px) scale(1.1); } }
        @keyframes auth-drift-3 { to { transform: translate(60px, -50px) scale(1.2); } }

        .auth-aside__inner {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 100dvh;
            padding: 40px clamp(32px, 5vw, 72px);
        }

        .auth-aside__logo img { height: 29px; width: auto; filter: brightness(0) invert(1); }

        .auth-aside__body { margin: auto 0; padding: 40px 0; max-width: 520px; }

        .auth-aside__title {
            font-family: "DM Serif Display", serif;
            font-size: clamp(34px, 3.2vw, 46px);
            line-height: 1.1;
            color: #fff;
            animation: auth-rise .7s var(--auth-ease) both;
        }

        .auth-aside__subtitle {
            margin-top: 14px;
            font-size: 17px;
            line-height: 1.6;
            color: #CBD5E1;
            animation: auth-rise .7s .08s var(--auth-ease) both;
        }

        .auth-terminal {
            margin-top: 32px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 14px;
            background: rgba(3, 7, 30, .72);
            box-shadow: 0 24px 60px -20px rgba(0, 0, 0, .6), inset 0 1px 0 rgba(255, 255, 255, .06);
            backdrop-filter: blur(6px);
            animation: auth-rise .7s .16s var(--auth-ease) both;
        }

        .auth-terminal__bar {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 11px 14px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .auth-terminal__bar span { width: 11px; height: 11px; border-radius: 9999px; background: #FF5F57; }
        .auth-terminal__bar span:nth-child(2) { background: #FEBC2E; }
        .auth-terminal__bar span:nth-child(3) { background: #28C840; }
        .auth-terminal__bar em { margin-left: 8px; font-style: normal; font-size: 12px; color: #94A3B8; }

        .auth-terminal__screen {
            min-height: 112px;
            margin: 0;
            padding: 16px 18px 18px;
            font: 14px/1.75 ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
            color: #E2E8F0;
            white-space: pre-wrap;
        }

        .auth-terminal__screen .t-prompt { color: var(--auth-cyan); }
        .auth-terminal__screen .t-info { color: #94A3B8; }
        .auth-terminal__screen .t-ok { color: #4ADE80; }

        .auth-terminal__cursor {
            display: inline-block;
            width: 8px;
            height: 1.1em;
            margin-left: 2px;
            vertical-align: -3px;
            background: #E2E8F0;
            animation: auth-blink 1.05s steps(1) infinite;
        }

        @keyframes auth-blink { 50% { opacity: 0; } }

        /* Mascot stage (login) */
        .auth-stage {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            margin-bottom: 30px;
            border-radius: 22px;
            background: linear-gradient(#E9D9C2, #D9C3A6);
            box-shadow: 0 30px 70px -28px rgba(0, 0, 0, .7), 0 0 0 1px rgba(255, 255, 255, .1);
            animation: auth-rise .7s var(--auth-ease) both;
        }

        .auth-stage video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: 50% 55%;
            opacity: 0;
            transition: opacity .2s ease-out;
        }

        .auth-stage .clip-reposo { opacity: 1; } /* fallback: idle clip (and its poster) never disappears underneath */
        .auth-stage .clip-exito,
        .auth-stage .clip-fallo { z-index: 1; }
        .auth-stage.is-exito .clip-exito,
        .auth-stage.is-fallo .clip-fallo { opacity: 1; }

        .auth-chips {
            position: absolute;
            top: 14px;
            left: 14px;
            right: 14px;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .auth-chips li {
            padding: 4px 11px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            background: rgba(6, 12, 59, .42);
            backdrop-filter: blur(8px) saturate(140%);
            text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
        }

        .auth-shell--login .auth-aside__body { display: flex; flex-direction: column; padding: 24px 0; }
        .auth-shell--login .auth-stage { order: -1; }
        .auth-shell--login .auth-aside__title { font-size: clamp(30px, 2.6vw, 38px); }
        .auth-shell--login .auth-aside__subtitle { font-size: 16px; }
        .auth-shell--login .auth-benefits { margin-top: 22px; gap: 10px; }

        /* Small screens: the login keeps the elephant as a band above the form */
        @media (max-width: 1023px) {
            .auth-shell--login .auth-aside { display: block; }
            .auth-shell--login .auth-aside__inner { min-height: 0; padding: 16px 16px 0; }
            .auth-shell--login .auth-aside__logo,
            .auth-shell--login .auth-aside__title,
            .auth-shell--login .auth-aside__subtitle,
            .auth-shell--login .auth-benefits,
            .auth-shell--login .auth-aside__foot { display: none; }
            .auth-shell--login .auth-aside__body { width: 100%; padding: 0; max-width: 520px; margin: 0 auto; }
            .auth-shell--login .auth-stage { aspect-ratio: auto; height: 220px; margin-bottom: 16px; border-radius: 18px; }
            .auth-shell--login .auth-chips { display: none; }
            .auth-shell--login .auth-main { padding-top: 8px; }
        }

        .auth-benefits { margin-top: 30px; display: grid; gap: 14px; }

        .auth-benefits li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 15px;
            line-height: 1.5;
            color: #E2E8F0;
            animation: auth-rise .6s calc(.3s + var(--i) * .07s) var(--auth-ease) both;
        }

        .auth-benefits svg {
            flex: none;
            width: 22px;
            height: 22px;
            padding: 3px;
            border-radius: 9999px;
            color: #fff;
            background: rgba(59, 91, 255, .55);
            box-shadow: 0 0 0 1px rgba(255, 255, 255, .14);
        }

        .auth-aside__foot { font-size: 13px; color: #94A3B8; }

        /* ---------- Form side ---------- */
        .auth-main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px 24px;
        }

        .auth-main__logo { margin-bottom: 24px; }
        .auth-main__logo img { height: 29px; width: auto; }

        @media (min-width: 1024px) {
            .auth-main__logo { display: none; }
        }

        .auth-card {
            width: 100%;
            max-width: 520px;
            padding: 40px;
            border: 1px solid #E4E7F0;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(6, 12, 59, .04), 0 18px 48px -24px rgba(6, 12, 59, .22);
            animation: auth-card-in .6s var(--auth-ease) both;
        }

        @media (max-width: 640px) {
            .auth-card { padding: 28px 20px; border-radius: 16px; }
        }

        @keyframes auth-card-in {
            from { opacity: 0; transform: translateY(18px) scale(.985); }
            to { opacity: 1; transform: none; }
        }

        @keyframes auth-rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: none; }
        }

        .auth-card h1 {
            font-family: "DM Serif Display", serif;
            font-size: clamp(28px, 2.6vw, 34px);
            line-height: 1.15;
            color: var(--auth-navy);
        }

        .auth-card .auth-lead { margin-top: 8px; font-size: 15px; line-height: 1.6; color: #64748B; }

        /* Staggered entrance of the form blocks */
        .auth-stagger > * { animation: auth-rise .55s var(--auth-ease) both; }
        .auth-stagger > *:nth-child(1) { animation-delay: .10s; }
        .auth-stagger > *:nth-child(2) { animation-delay: .14s; }
        .auth-stagger > *:nth-child(3) { animation-delay: .18s; }
        .auth-stagger > *:nth-child(4) { animation-delay: .22s; }
        .auth-stagger > *:nth-child(5) { animation-delay: .26s; }
        .auth-stagger > *:nth-child(6) { animation-delay: .30s; }
        .auth-stagger > *:nth-child(7) { animation-delay: .34s; }
        .auth-stagger > *:nth-child(n+8) { animation-delay: .38s; }

        /* Inputs: softer look + animated focus ring */
        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="text"] {
            border-color: #D9DEEA;
            border-radius: 12px;
            padding: 13px 18px;
            background: #FBFCFE;
            color: #0F172A;
            transition: border-color .2s ease, box-shadow .25s var(--auth-ease), background-color .2s ease;
        }

        .auth-card input[type="email"]:focus,
        .auth-card input[type="password"]:focus,
        .auth-card input[type="text"]:focus {
            outline: none;
            border-color: var(--auth-accent);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(59, 91, 255, .16);
        }

        .auth-card label { transition: color .2s ease; }
        .auth-card .mb-4:focus-within > label,
        .auth-card .mb-6:focus-within > label { color: var(--auth-accent); }

        /* Password field: eye toggle */
        .auth-pass { position: relative; }
        .auth-pass input { padding-right: 3.25rem; }

        .auth-eye {
            position: absolute;
            top: 0;
            right: 6px;
            bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            border-radius: 10px;
            color: #64748B;
            cursor: pointer;
            transition: color .2s ease, background-color .2s ease;
        }

        .auth-eye:hover { color: var(--auth-navy); background: rgba(6, 12, 59, .05); }
        .auth-eye:focus-visible { outline: 2px solid var(--auth-accent); outline-offset: 2px; }
        .auth-eye svg { width: 20px; height: 20px; }
        .auth-eye .eye-off { display: none; }
        .auth-eye[aria-pressed="true"] .eye-on { display: none; }
        .auth-eye[aria-pressed="true"] .eye-off { display: block; }

        /* Inline hints (caps lock, password match) */
        .auth-hint {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
            font-size: 13px;
            line-height: 1.4;
        }

        .auth-hint[hidden] { display: none; }
        .auth-hint svg { width: 15px; height: 15px; flex: none; }
        .auth-hint--warn { color: #B45309; }
        .auth-hint--ok { color: var(--auth-ok); }
        .auth-hint--bad { color: var(--auth-bad); }

        /* Password strength meter */
        .auth-meter { margin-top: 4px; }
        .auth-meter__bars { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; }

        .auth-meter__bars span {
            height: 5px;
            border-radius: 9999px;
            background: #E5E7EB;
            transform-origin: left;
            transition: background-color .3s ease, transform .35s var(--auth-ease);
        }

        .auth-meter__bars span.is-on { animation: auth-bar .35s var(--auth-ease); }
        @keyframes auth-bar { from { transform: scaleX(.3); } to { transform: scaleX(1); } }

        .auth-meter[data-score="1"] .is-on { background: #DC2626; }
        .auth-meter[data-score="2"] .is-on { background: #F59E0B; }
        .auth-meter[data-score="3"] .is-on { background: #3B82F6; }
        .auth-meter[data-score="4"] .is-on { background: #16A34A; }

        .auth-meter__text { display: flex; justify-content: space-between; gap: 12px; margin-top: 6px; font-size: 12.5px; color: #64748B; }
        .auth-meter__label { font-weight: 600; color: #334155; white-space: nowrap; }

        /* Two columns for first / last name */
        .auth-grid-2 { display: grid; grid-template-columns: minmax(0, 1fr); column-gap: 16px; }

        @media (min-width: 640px) {
            .auth-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        /* Inline login error */
        .auth-error {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 16px;
            padding: 10px 12px;
            border: 1px solid #FECACA;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.45;
            color: #991B1B;
            background: #FEF2F2;
        }

        .auth-error[hidden] { display: none; }
        .auth-error svg { flex: none; width: 18px; height: 18px; margin-top: 1px; }
        .auth-error.is-in { animation: auth-rise .3s var(--auth-ease) both; }

        /* Primary button: lift, shine and loading state */
        .auth-submit {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 52px;
            padding: 14px 24px;
            overflow: hidden;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 500;
            color: #fff;
            background: var(--auth-navy);
            box-shadow: 0 10px 24px -12px rgba(6, 12, 59, .65);
            cursor: pointer;
            transition: transform .2s var(--auth-ease), box-shadow .25s ease, background-color .2s ease;
        }

        .auth-submit::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(255, 255, 255, .22) 50%, transparent 70%);
            transform: translateX(-120%);
            transition: transform .7s var(--auth-ease);
        }

        .auth-submit:hover { background: #0B1457; transform: translateY(-1px); box-shadow: 0 16px 30px -14px rgba(6, 12, 59, .7); }
        .auth-submit:hover::after { transform: translateX(120%); }
        .auth-submit:active { transform: translateY(0) scale(.985); }
        .auth-submit:focus-visible { outline: 3px solid rgba(59, 91, 255, .55); outline-offset: 3px; }

        .auth-submit .auth-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #fff;
            border-radius: 9999px;
            animation: auth-spin .7s linear infinite;
        }

        .auth-submit.is-loading { cursor: progress; opacity: .92; }
        .auth-submit.is-ok { background: #15803D; box-shadow: 0 10px 24px -12px rgba(21, 128, 61, .7); }
        .auth-submit.is-loading .auth-spinner { display: block; }
        @keyframes auth-spin { to { transform: rotate(360deg); } }

        /* Shake when the form has errors */
        .auth-card.is-shaking { animation: auth-shake .42s cubic-bezier(.36, .07, .19, .97) both; }

        @keyframes auth-shake {
            15%, 85% { transform: translateX(-2px); }
            30%, 70% { transform: translateX(4px); }
            45%, 55% { transform: translateX(-6px); }
        }

        /* "or continue with" divider + social buttons */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 24px 0 16px;
            font-size: 13px;
            color: #94A3B8;
        }

        .auth-divider::before,
        .auth-divider::after { content: ""; flex: 1; height: 1px; background: #E5E7EB; }

        .auth-social > div { justify-content: center; gap: 12px; }

        .auth-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border: 1px solid #E4E7F0;
            border-radius: 14px;
            background: #fff;
            transition: transform .2s var(--auth-ease), box-shadow .25s ease, border-color .2s ease;
        }

        .auth-social a:hover { opacity: 1; transform: translateY(-2px); border-color: #C7CEE0; box-shadow: 0 10px 20px -12px rgba(6, 12, 59, .35); }
        .auth-social a:focus-visible { outline: 2px solid var(--auth-accent); outline-offset: 2px; }

        .auth-switch { margin-top: 22px; text-align: center; font-size: 15px; color: #64748B; }

        .auth-switch a {
            position: relative;
            font-weight: 600;
            color: var(--auth-accent);
        }

        .auth-switch a::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 2px;
            background: currentColor;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform .3s var(--auth-ease);
        }

        .auth-switch a:hover::after { transform: scaleX(1); transform-origin: left; }

        .auth-link { color: var(--auth-navy); font-size: 14px; transition: color .2s ease; }
        .auth-link:hover { color: var(--auth-accent); }

        .auth-main__copy { margin-top: 24px; font-size: 12px; color: #94A3B8; text-align: center; }

        /* ---------- Social sign-in veil (connecting / welcome) ---------- */
        .auth-card { position: relative; }

        .auth-veil {
            position: absolute;
            inset: 0;
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 40px 32px;
            border-radius: inherit;
            text-align: center;
            background:
                radial-gradient(120% 70% at 50% 0%, rgba(59, 91, 255, .08), transparent 60%),
                #fff;
            animation: auth-veil-in .35s var(--auth-ease) both;
        }

        .auth-veil[hidden] { display: none; }
        .auth-card.has-veil > :not(.auth-veil) { visibility: hidden; }

        @keyframes auth-veil-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .auth-veil__who {
            position: relative;
            display: grid;
            place-items: center;
            width: 112px;
            height: 112px;
            margin-bottom: 14px;
        }

        .auth-veil__avatar,
        .auth-veil__icon {
            position: relative;
            display: grid;
            place-items: center;
            width: 88px;
            height: 88px;
            overflow: hidden;
            border-radius: 9999px;
            font-family: "DM Serif Display", serif;
            font-size: 38px;
            color: #fff;
            background: linear-gradient(135deg, var(--auth-accent), var(--auth-navy));
            box-shadow: 0 14px 30px -16px rgba(6, 12, 59, .6);
            animation: auth-pop .55s var(--auth-ease) .1s both;
        }

        .auth-veil__avatar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }

        .auth-veil__icon { background: #fff; border: 1px solid #E4E7F0; box-shadow: 0 10px 24px -14px rgba(6, 12, 59, .45); }
        .auth-veil__icon svg { width: 52px; height: 52px; }

        .auth-veil__provider {
            position: absolute;
            right: 8px;
            bottom: 8px;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            background: #fff;
            box-shadow: 0 4px 12px -4px rgba(6, 12, 59, .35);
            animation: auth-pop .45s var(--auth-ease) .45s both;
        }

        .auth-veil__provider svg { width: 28px; height: 28px; }

        @keyframes auth-pop {
            from { opacity: 0; transform: scale(.6); }
            to { opacity: 1; transform: none; }
        }

        /* Green ring that closes around the avatar (welcome) */
        .auth-veil__ring,
        .auth-veil__spin { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); }

        .auth-veil__ring circle,
        .auth-veil__spin circle { fill: none; stroke-width: 4; stroke-linecap: round; }

        .auth-veil__ring circle {
            stroke: #16A34A;
            stroke-dasharray: 352;
            stroke-dashoffset: 352;
            animation: auth-ring .9s var(--auth-ease) .25s forwards;
        }

        @keyframes auth-ring { to { stroke-dashoffset: 0; } }

        /* Spinning arc (connecting) */
        .auth-veil__spin { animation: auth-spin 1.1s linear infinite; }
        .auth-veil__spin circle { stroke: var(--auth-accent); stroke-dasharray: 90 262; }

        .auth-veil__kicker {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #15803D;
            animation: auth-rise .4s var(--auth-ease) .35s both;
        }

        .auth-card .auth-veil__title {
            font-family: "DM Serif Display", serif;
            font-size: 30px;
            line-height: 1.15;
            color: var(--auth-navy);
            animation: auth-rise .45s var(--auth-ease) .45s both;
        }

        .auth-veil__text {
            max-width: 340px;
            font-size: 15px;
            line-height: 1.5;
            color: #64748B;
            animation: auth-rise .45s var(--auth-ease) .2s both;
        }

        /* Steps: checked one after another, the last one keeps a spinner */
        .auth-veil__steps {
            display: grid;
            gap: 10px;
            margin: 18px 0 20px;
            padding: 0;
            list-style: none;
            text-align: left;
        }

        .auth-veil__steps li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            color: #334155;
            animation: auth-rise .4s var(--auth-ease) calc(.6s + var(--i) * .35s) both;
        }

        .auth-veil__dot {
            position: relative;
            flex: none;
            width: 22px;
            height: 22px;
            border-radius: 9999px;
            background: #DCFCE7;
        }

        .auth-veil__dot::after {
            content: "";
            position: absolute;
            left: 7px;
            top: 4px;
            width: 7px;
            height: 11px;
            border: solid #15803D;
            border-width: 0 2.4px 2.4px 0;
            transform: rotate(45deg);
        }

        .auth-veil__steps li.is-going { font-weight: 600; color: var(--auth-navy); }
        .auth-veil__steps li.is-going .auth-veil__dot { background: none; border: 2.4px solid #DBE2FF; border-top-color: var(--auth-accent); animation: auth-spin .8s linear infinite; }
        .auth-veil__steps li.is-going .auth-veil__dot::after { content: none; }

        .auth-veil__bar {
            width: min(280px, 100%);
            height: 4px;
            overflow: hidden;
            border-radius: 9999px;
            background: #EEF1F8;
        }

        .auth-veil__bar span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--auth-accent), #16A34A);
            transform: scaleX(0);
            transform-origin: left;
        }

        .auth-veil.is-running .auth-veil__bar span { transition: transform var(--veil-ms, 3200ms) linear; transform: scaleX(1); }

        .auth-veil__go {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 16px;
            font-size: 14px;
            font-weight: 600;
            color: var(--auth-accent);
        }

        .auth-veil__go svg { width: 16px; height: 16px; transition: transform .2s var(--auth-ease); }
        .auth-veil__go:hover svg { transform: translateX(3px); }
        .auth-veil__go:focus-visible { outline: 2px solid var(--auth-accent); outline-offset: 3px; border-radius: 6px; }

        .auth-veil__dots { display: flex; gap: 6px; margin-top: 14px; }
        .auth-veil__dots i { width: 7px; height: 7px; border-radius: 9999px; background: var(--auth-accent); animation: auth-dots 1.2s ease-in-out infinite; }
        .auth-veil__dots i:nth-child(2) { animation-delay: .15s; }
        .auth-veil__dots i:nth-child(3) { animation-delay: .3s; }

        @keyframes auth-dots {
            0%, 80%, 100% { opacity: .25; transform: translateY(0); }
            40% { opacity: 1; transform: translateY(-4px); }
        }

        .auth-veil__slow { margin-top: 18px; font-size: 14px; color: #64748B; animation: auth-rise .35s var(--auth-ease) both; }
        .auth-veil__slow[hidden] { display: none; }
        .auth-veil__slow .auth-link { margin-left: 4px; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }

        /* Social button that was clicked: lifted with a spinning border */
        .auth-social a.is-connecting { position: relative; pointer-events: none; border-color: var(--auth-accent); }

        @media (prefers-reduced-motion: reduce) {
            .auth-veil__spin, .auth-veil__dots i, .auth-veil__steps li.is-going .auth-veil__dot { animation: none !important; }
            .auth-veil__ring circle { stroke-dashoffset: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-shell *,
            .auth-shell *::before,
            .auth-shell *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                animation-delay: 0s !important;
                transition-duration: .01ms !important;
            }

            .auth-blob { animation: none !important; }
            .auth-terminal__cursor { animation: none !important; }
        }
    </style>
@endPushOnce

@pushOnce('scripts')
    <script>
        (function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            /* ---------- Typing terminal ---------- */
            function startTerminal() {
                var screen = document.querySelector('[data-auth-terminal]');

                if (! screen || screen.dataset.started) {
                    return;
                }

                screen.dataset.started = '1';

                var lines = [];

                try {
                    lines = JSON.parse(screen.getAttribute('data-auth-terminal')) || [];
                } catch (e) {}

                var cursor = document.createElement('span');
                cursor.className = 'auth-terminal__cursor';

                function lineNode(text) {
                    var node = document.createElement('div');

                    node.className = text.indexOf('$') === 0 ? 't-prompt' : (text.indexOf('✓') === 0 ? 't-ok' : 't-info');

                    return node;
                }

                if (reduceMotion) {
                    lines.forEach(function (text) {
                        var node = lineNode(text);
                        node.textContent = text;
                        screen.appendChild(node);
                    });

                    return;
                }

                var lineIndex = 0;

                function typeLine() {
                    if (lineIndex >= lines.length) {
                        screen.lastChild && screen.lastChild.appendChild(cursor);

                        return;
                    }

                    var text = lines[lineIndex];
                    var node = lineNode(text);
                    var charIndex = 0;
                    var isCommand = text.indexOf('$') === 0;

                    screen.appendChild(node);
                    node.appendChild(cursor);

                    (function typeChar() {
                        node.textContent = text.slice(0, ++charIndex);
                        node.appendChild(cursor);

                        if (charIndex < text.length) {
                            setTimeout(typeChar, isCommand ? 55 + Math.random() * 45 : 14);
                        } else {
                            lineIndex++;
                            setTimeout(typeLine, isCommand ? 420 : 260);
                        }
                    })();
                }

                setTimeout(typeLine, 700);
            }

            /* ---------- Password show / hide ---------- */
            document.addEventListener('click', function (event) {
                var button = event.target.closest('[data-auth-toggle]');

                if (! button) {
                    return;
                }

                var input = document.getElementById(button.getAttribute('data-auth-toggle'));

                if (! input) {
                    return;
                }

                var show = input.type === 'password';

                input.type = show ? 'text' : 'password';

                button.setAttribute('aria-pressed', show ? 'true' : 'false');
                button.setAttribute('aria-label', show ? button.dataset.labelHide : button.dataset.labelShow);

                input.focus({ preventScroll: true });

                var end = input.value.length;

                try { input.setSelectionRange(end, end); } catch (e) {}
            });

            /* ---------- Caps Lock warning ---------- */
            function capsCheck(event) {
                var input = event.target;

                if (! input || ! input.matches || ! input.matches('[data-auth-caps]') || ! event.getModifierState) {
                    return;
                }

                var hint = document.getElementById(input.id + '-caps');

                if (hint) {
                    hint.hidden = ! event.getModifierState('CapsLock');
                }
            }

            document.addEventListener('keydown', capsCheck);
            document.addEventListener('keyup', capsCheck);

            document.addEventListener('focusout', function (event) {
                if (event.target && event.target.matches && event.target.matches('[data-auth-caps]')) {
                    var hint = document.getElementById(event.target.id + '-caps');

                    if (hint) {
                        hint.hidden = true;
                    }
                }
            });

            /* ---------- Mascot (login): idle loop / success / fail ----------
               Same behaviour as the HFC / Outbound portals: the idle clip loops underneath,
               success and fail fade in on top and the fail clip goes back to idle when it ends.
               Elements are looked up on every call because Vue replaces #app on mount. */
            var mascot = (function () {
                var turn = 0;

                function parts() {
                    var stage = document.querySelector('[data-auth-mascot]');

                    return stage ? {
                        stage: stage,
                        idle: stage.querySelector('.clip-reposo'),
                        ok: stage.querySelector('.clip-exito'),
                        fail: stage.querySelector('.clip-fallo'),
                    } : null;
                }

                function play(video) {
                    var result = video.play();

                    return result && result.catch ? result : Promise.resolve();
                }

                function mood(p, name) {
                    p.stage.classList.toggle('is-exito', name === 'exito');
                    p.stage.classList.toggle('is-fallo', name === 'fallo');
                }

                function idle(n) {
                    var p = parts();

                    if (! p || n !== turn) {
                        return;
                    }

                    if (! reduceMotion) {
                        p.idle.currentTime = 0;
                        play(p.idle).catch(function () {});
                    }

                    mood(p, 'reposo');
                }

                return {
                    start: function () {
                        idle(turn);
                    },

                    // Resolves once the celebration has been seen: the clip ended AND at least
                    // SUCCESS_MIN_MS passed (setTimeout), or SUCCESS_MAX_MS as a safety cap
                    // (autoplay blocked, data saver...).
                    success: function () {
                        var SUCCESS_MIN_MS = 3200;
                        var SUCCESS_MAX_MS = 5000;

                        return new Promise(function (done) {
                            var p = parts();
                            var n = ++turn;

                            if (! p || reduceMotion) {
                                return void setTimeout(done, 900);
                            }

                            var clipEnded = false;
                            var minElapsed = false;
                            var finished = false;

                            var finish = function () {
                                if (finished) {
                                    return;
                                }

                                finished = true;
                                clearTimeout(cap);
                                done();
                            };

                            var check = function () {
                                if (clipEnded && minElapsed) {
                                    finish();
                                }
                            };

                            var cap = setTimeout(finish, SUCCESS_MAX_MS);

                            setTimeout(function () { minElapsed = true; check(); }, SUCCESS_MIN_MS);

                            p.ok.currentTime = 0;
                            p.ok.playbackRate = 1;
                            p.ok.addEventListener('ended', function () {
                                if (n === turn) {
                                    clipEnded = true;
                                    check();
                                }
                            }, { once: true });

                            mood(p, 'exito');
                            play(p.ok).catch(function () { clipEnded = true; check(); });
                        });
                    },

                    fail: function () {
                        var p = parts();
                        var n = ++turn;

                        if (! p || reduceMotion) {
                            return;
                        }

                        p.fail.currentTime = 0;
                        p.fail.addEventListener('ended', function () { idle(n); }, { once: true });

                        mood(p, 'fallo');
                        play(p.fail).catch(function () { setTimeout(function () { idle(n); }, 700); });
                    },
                };
            })();

            window.authMascot = mascot;

            /* ---------- Login via fetch, so the success clip plays before leaving ----------
               VeeValidate submits a valid form by calling form.submit(); for forms marked
               data-auth-ajax that call is redirected here. Any network problem falls back
               to the normal (non-animated) submit. */
            // Inline error instead of a toast: the store's toasts disappear after 1 s.
            function showError(message) {
                var box = document.querySelector('[data-auth-error]');

                if (! box) {
                    return;
                }

                box.querySelector('[data-text]').textContent = message || '';
                box.hidden = ! message;

                if (message && ! reduceMotion) {
                    box.classList.remove('is-in');
                    void box.offsetWidth;
                    box.classList.add('is-in');
                }
            }

            document.addEventListener('input', function (event) {
                if (event.target.id === 'email' || event.target.id === 'password') {
                    var box = document.querySelector('[data-auth-error]');

                    if (box && ! box.hidden) {
                        box.hidden = true;
                        event.target.removeAttribute('aria-invalid');
                    }
                }
            });

            function setButton(button, state) {
                var label = button.querySelector('[data-label]');

                button.classList.toggle('is-loading', state === 'loading');
                button.classList.toggle('is-ok', state === 'ok');

                if (state === 'idle') {
                    button.removeAttribute('aria-busy');
                    label.textContent = button.dataset.idle;
                } else {
                    button.setAttribute('aria-busy', 'true');
                    label.textContent = state === 'ok' ? button.dataset.success : button.dataset.loading;
                }
            }

            function shake() {
                var card = document.querySelector('[data-auth-card]');

                if (card && ! reduceMotion) {
                    card.classList.remove('is-shaking');
                    void card.offsetWidth;
                    card.classList.add('is-shaking');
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
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                })
                    .then(function (response) {
                        return response.json().catch(function () { return {}; }).then(function (json) {
                            return { status: response.status, ok: response.ok, json: json };
                        });
                    })
                    .then(function (result) {
                        if (result.ok && result.json.redirect) {
                            setButton(button, 'ok');

                            return mascot.success().then(function () {
                                window.location.assign(result.json.redirect);
                            });
                        }

                        delete form.dataset.sending;

                        // 419: the CSRF token of a long-open page expired; 403 + reload: the account
                        // is inactive / unverified, the reloaded page shows the usual message.
                        if (result.status === 419 || result.json.reload) {
                            return window.location.reload();
                        }

                        var errors = result.json.errors || {};
                        var first = Object.keys(errors).length ? errors[Object.keys(errors)[0]][0] : null;

                        setButton(button, 'idle');
                        showError(first || result.json.message || button.dataset.error);
                        shake();
                        mascot.fail();

                        var password = document.getElementById('password');

                        if (password) {
                            password.setAttribute('aria-invalid', 'true');
                            password.focus();
                            password.select();
                        }
                    })
                    .catch(function () {
                        delete form.dataset.sending;

                        HTMLFormElement.prototype.submit.call(form);
                    });
            }

            /* ---------- Strength meter + confirmation match ---------- */
            function scorePassword(value) {
                if (! value) {
                    return 0;
                }

                var score = 0;

                if (value.length >= 8) score++;
                if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
                if (/\d/.test(value)) score++;
                if (/[^A-Za-z0-9]/.test(value)) score++;
                if (value.length >= 12 && score < 4) score++;
                if (value.length < 6) score = Math.min(score, 1);

                return Math.max(1, Math.min(score, 4));
            }

            function updateMeter() {
                var meter = document.querySelector('[data-auth-meter]');
                var input = document.getElementById('password');

                if (! meter || ! input) {
                    return;
                }

                var labels = JSON.parse(meter.getAttribute('data-labels') || '[]');
                var score = scorePassword(input.value);
                var previous = parseInt(meter.getAttribute('data-score') || '0', 10);

                meter.setAttribute('data-score', score);

                meter.querySelectorAll('.auth-meter__bars span').forEach(function (bar, index) {
                    var on = index < score;

                    if (on && index >= previous) {
                        bar.classList.remove('is-on');
                        void bar.offsetWidth;
                    }

                    bar.classList.toggle('is-on', on);
                });

                meter.querySelector('.auth-meter__label').textContent = score ? labels[score] : '';
            }

            function updateMatch() {
                var hint = document.getElementById('password_confirmation-match');
                var password = document.getElementById('password');
                var confirmation = document.getElementById('password_confirmation');

                if (! hint || ! password || ! confirmation) {
                    return;
                }

                if (! confirmation.value) {
                    hint.hidden = true;

                    return;
                }

                var ok = confirmation.value === password.value;

                hint.hidden = false;
                hint.className = 'auth-hint ' + (ok ? 'auth-hint--ok' : 'auth-hint--bad');
                hint.querySelector('[data-text]').textContent = ok ? hint.dataset.ok : hint.dataset.bad;
                hint.querySelector('.ok').style.display = ok ? '' : 'none';
                hint.querySelector('.bad').style.display = ok ? 'none' : '';
            }

            document.addEventListener('input', function (event) {
                if (event.target.id === 'password') {
                    updateMeter();
                    updateMatch();
                } else if (event.target.id === 'password_confirmation') {
                    updateMatch();
                }
            });

            /* ---------- Submit: loading state or shake on errors ---------- */
            document.addEventListener('click', function (event) {
                var button = event.target.closest('[data-auth-submit]');

                if (! button || button.classList.contains('is-loading')) {
                    return;
                }

                var form = button.closest('form');

                if (form && form.hasAttribute('data-auth-ajax')) {
                    form.submit = function () { ajaxLogin(form, button); };
                }

                // VeeValidate validates asynchronously; check the outcome right after.
                setTimeout(function () {
                    var invalid = form ? form.querySelector('input.\\!border-red-500') : null;

                    if (invalid) {
                        shake();
                        mascot.fail();
                        invalid.focus({ preventScroll: false });

                        return;
                    }

                    if (! button.classList.contains('is-ok')) {
                        setButton(button, 'loading');
                    }
                }, 180);
            });

            // Restore the button if the page comes back from the bfcache.
            window.addEventListener('pageshow', function () {
                document.querySelectorAll('[data-auth-submit].is-loading').forEach(function (button) {
                    button.classList.remove('is-loading');
                    button.removeAttribute('aria-busy');
                    button.querySelector('[data-label]').textContent = button.dataset.idle;
                });
            });

            /* ---------- Leaving for Google/GitHub: "connecting" veil ----------
               The provider page can take a few seconds to open; without feedback the
               icon looked dead. "Cancel" appears after SLOW_MS and stops the navigation. */
            var veilSlowTimer = null;

            function hideWaitVeil() {
                var veil = document.querySelector('[data-auth-veil="wait"]');

                clearTimeout(veilSlowTimer);

                document.querySelectorAll('.auth-social a.is-connecting').forEach(function (link) {
                    link.classList.remove('is-connecting');
                });

                if (veil) {
                    veil.hidden = true;
                    veil.closest('[data-auth-card]').classList.remove('has-veil');
                }
            }

            document.addEventListener('click', function (event) {
                var link = event.target.closest('.auth-social a[data-auth-provider]');

                if (! link || event.ctrlKey || event.metaKey || event.shiftKey || event.button) {
                    return;
                }

                var veil = document.querySelector('[data-auth-veil="wait"]');

                if (! veil) {
                    return;
                }

                var provider = link.getAttribute('data-auth-provider');
                var icon = link.querySelector('svg');

                link.classList.add('is-connecting');

                veil.querySelector('[data-veil-title]').textContent = veil.dataset.title.replace(':provider', provider);
                veil.querySelector('[data-veil-text]').textContent = veil.dataset.text.replace(':provider', provider);
                veil.querySelector('[data-veil-icon]').innerHTML = icon ? icon.outerHTML : '';
                veil.querySelector('[data-veil-slow]').hidden = true;

                veil.closest('[data-auth-card]').classList.add('has-veil');
                veil.hidden = false;

                clearTimeout(veilSlowTimer);
                veilSlowTimer = setTimeout(function () {
                    veil.querySelector('[data-veil-slow]').hidden = false;
                }, 6000);
            });

            document.addEventListener('click', function (event) {
                if (event.target.closest('[data-veil-cancel]')) {
                    window.stop();
                    hideWaitVeil();
                }
            });

            // Back button from Google restores the page from the bfcache with the veil on.
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    hideWaitVeil();
                }
            });

            // The layout mounts Vue on window "load" (registered after this script),
            // which replaces the #app DOM: start typing once the final node exists.
            // Coming back from Google/GitHub already signed in: welcome panel + mascot, then continue.
            function socialSuccess() {
                var shell = document.querySelector('[data-auth-success-redirect]');

                if (! shell) {
                    return false;
                }

                var target = shell.getAttribute('data-auth-success-redirect');

                try {
                    if (new URL(target, window.location.href).origin !== window.location.origin) {
                        target = '/';
                    }
                } catch (e) {
                    target = '/';
                }

                var button = document.querySelector('[data-auth-submit]');

                if (button) {
                    setButton(button, 'ok');
                    button.disabled = true;
                }

                var veil = document.querySelector('[data-auth-veil="ok"]');
                var leaving = false;

                var leave = function () {
                    if (! leaving) {
                        leaving = true;
                        window.location.assign(target);
                    }
                };

                if (veil) {
                    var go = veil.querySelector('[data-auth-veil-go]');

                    go.setAttribute('href', target);
                    go.addEventListener('click', function () { leaving = true; });

                    // The bar fills in about the time the mascot celebrates (3.2 s, less with reduced motion).
                    veil.style.setProperty('--veil-ms', (reduceMotion ? 900 : 3200) + 'ms');
                    veil.closest('[data-auth-card]').classList.add('has-veil');
                    veil.hidden = false;

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () { veil.classList.add('is-running'); });
                    });
                }

                mascot.success().then(leave);

                return true;
            }

            window.addEventListener('load', function () {
                setTimeout(function () {
                    startTerminal();

                    if (! socialSuccess()) {
                        mascot.start();
                    }
                }, 60);
            });
        })();
    </script>
@endPushOnce
