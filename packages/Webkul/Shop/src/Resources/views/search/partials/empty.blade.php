{{--
    "No results" for the search page: a magnifier sweeps over ghost cards that
    never light up, then shrugs. Static CSS + SVG; respects reduced motion.
    Included twice in search/index (list and grid modes), inside the Vue template:
    user text goes through v-pre.
--}}
@php
    $seTerm = trim((string) request()->query('query', ''));

    $seCategories = app(\Webkul\Category\Repositories\CategoryRepository::class)
        ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)
        ->take(4);
@endphp

<div class="se-empty" role="status">
    <div class="se-scene" aria-hidden="true">
        <div class="se-cards">
            @for ($i = 0; $i < 3; $i++)
                <span class="se-card" style="--i: {{ $i }}">
                    <i class="se-card__img"></i>
                    <i class="se-card__line"></i>
                    <i class="se-card__line se-card__line--short"></i>
                    <i class="se-card__x">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </i>
                </span>
            @endfor
        </div>

        <span class="se-lens">
            <svg viewBox="0 0 64 64" fill="none">
                <circle cx="26" cy="26" r="17" fill="rgba(255,255,255,.55)" stroke="currentColor" stroke-width="5"/>
                <path d="m39 39 15 15" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
                <path class="se-lens__shine" d="M17 21a11 11 0 0 1 8-6" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/>
                <text class="se-lens__q" x="26" y="33" text-anchor="middle">?</text>
            </svg>
        </span>
    </div>

    <p class="se-kicker">@lang('shop::app.ux.search-empty.kicker')</p>

    <h2 class="se-title">
        @if ($seTerm !== '')
            @lang('shop::app.ux.search-empty.title-term')
            <span class="se-term" v-pre>«{{ \Illuminate\Support\Str::limit($seTerm, 40) }}»</span>
        @else
            @lang('shop::app.ux.search-empty.title')
        @endif
    </h2>

    <ul class="se-tips">
        <li>@lang('shop::app.ux.search-empty.tip-spelling')</li>
        <li>@lang('shop::app.ux.search-empty.tip-general')</li>
        <li>@lang('shop::app.ux.search-empty.tip-filters')</li>
    </ul>

    <form
        class="se-form"
        method="GET"
        action="{{ route('shop.search.index') }}"
        role="search"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>

        <input
            type="search"
            name="query"
            placeholder="@lang('shop::app.ux.search-empty.placeholder')"
            aria-label="@lang('shop::app.ux.search-empty.placeholder')"
            autocomplete="off"
            minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') ?: 1 }}"
            required
        >

        <button type="submit">@lang('shop::app.ux.search-empty.again')</button>
    </form>

    @if ($seCategories->count())
        <nav
            class="se-chips"
            aria-label="@lang('shop::app.ux.empty.categories')"
            v-pre
        >
            <em>@lang('shop::app.ux.search-empty.browse')</em>

            @foreach ($seCategories as $category)
                <a href="{{ $category->url }}">{{ $category->name }}</a>
            @endforeach
        </nav>
    @endif
</div>

@pushOnce('styles')
    <style>
        .se-empty { display: grid; justify-items: center; padding: 48px 16px 88px; text-align: center; color: var(--ux-ink, #26251E); }

        /* Scene: three ghost cards, a lens sweeping over them */
        .se-scene { position: relative; width: 300px; height: 150px; margin-bottom: 26px; }
        .se-cards { position: absolute; inset: 18px 0 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }

        .se-card {
            position: relative;
            display: grid;
            align-content: start;
            gap: 7px;
            padding: 9px;
            border: 1px solid var(--ux-line, #E6E5E0);
            border-radius: 12px;
            background: #fff;
            animation: se-card-in .5s var(--ux-ease, ease) both;
            animation-delay: calc(var(--i) * .08s);
        }

        .se-card__img { display: block; height: 54px; border-radius: 7px; background: var(--ux-canvas, #F7F7F4); }
        .se-card__line { display: block; height: 7px; border-radius: 9px; background: var(--ux-line, #E6E5E0); }
        .se-card__line--short { width: 60%; }

        .se-card__x {
            position: absolute;
            top: -7px;
            right: -7px;
            display: grid;
            place-items: center;
            width: 20px;
            height: 20px;
            border: 2px solid #fff;
            border-radius: 999px;
            color: #fff;
            background: #B91C1C;
            opacity: 0;
            transform: scale(.3);
            animation: se-x 4.8s var(--ux-ease, ease) infinite;
            animation-delay: calc(var(--i) * 1s + .9s);
        }

        .se-card__x svg { width: 10px; height: 10px; }

        .se-lens {
            position: absolute;
            top: 0;
            left: 0;
            width: 74px;
            height: 74px;
            color: var(--ux-ink, #26251E);
            filter: drop-shadow(0 10px 14px rgba(38, 37, 30, .22));
            animation: se-sweep 4.8s cubic-bezier(.45, 0, .55, 1) infinite;
        }

        .se-lens svg { width: 100%; height: 100%; overflow: visible; }
        .se-lens__q { font: 700 18px var(--ux-sans, system-ui, sans-serif); fill: var(--ux-accent, #F54E00); opacity: 0; animation: se-q 4.8s ease infinite; }

        /* Lens visits each card, then backs off to the middle and shrugs */
        @keyframes se-sweep {
            0%   { transform: translate(-6px, 30px) rotate(-6deg); }
            18%  { transform: translate(18px, 34px) rotate(0deg); }
            40%  { transform: translate(114px, 26px) rotate(4deg); }
            62%  { transform: translate(212px, 34px) rotate(-2deg); }
            76%  { transform: translate(112px, -6px) rotate(0deg) scale(1.12); }
            82%  { transform: translate(112px, -6px) rotate(-10deg) scale(1.12); }
            88%  { transform: translate(112px, -6px) rotate(10deg) scale(1.12); }
            94%  { transform: translate(112px, -6px) rotate(0deg) scale(1.12); }
            100% { transform: translate(-6px, 30px) rotate(-6deg); }
        }

        @keyframes se-x {
            0%, 6%   { opacity: 0; transform: scale(.3); }
            12%, 70% { opacity: 1; transform: none; }
            80%, 100% { opacity: 0; transform: scale(.3); }
        }

        @keyframes se-q { 0%, 70% { opacity: 0; } 76%, 94% { opacity: 1; } 100% { opacity: 0; } }
        @keyframes se-card-in { from { opacity: 0; transform: translateY(10px); } }

        .se-kicker { font: 500 11.5px/1 var(--ux-mono, ui-monospace, monospace); letter-spacing: .1em; text-transform: uppercase; color: var(--ux-muted, #807D72); }

        .se-title { max-width: 560px; margin-top: 12px; font-size: clamp(24px, 2.6vw, 32px); font-weight: 400; line-height: 1.2; letter-spacing: -.03em; }
        .se-term { color: var(--ux-accent-active, #D04200); overflow-wrap: anywhere; }

        .se-tips { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 18px; margin-top: 14px; font-size: 14px; color: var(--ux-body, #5A5852); }
        .se-tips li { display: flex; align-items: center; gap: 7px; }
        .se-tips li::before { content: ""; width: 5px; height: 5px; border-radius: 999px; background: var(--ux-line-strong, #CFCDC4); }

        .se-form {
            display: flex;
            align-items: center;
            gap: 8px;
            width: min(460px, 100%);
            margin-top: 26px;
            padding: 6px 6px 6px 16px;
            border: 1px solid var(--ux-line-strong, #CFCDC4);
            border-radius: 999px;
            background: #fff;
            transition: border-color .2s ease, box-shadow .25s ease;
        }

        .se-form:focus-within { border-color: var(--ux-ink, #26251E); box-shadow: 0 0 0 4px var(--ux-line-soft, #EFEEE8); }
        .se-form svg { flex: none; width: 18px; height: 18px; color: var(--ux-muted, #807D72); }
        .se-form input { flex: 1; min-width: 0; padding: 8px 4px; border: 0; outline: 0; font-size: 15px; background: transparent; }
        .se-form input::-webkit-search-cancel-button { display: none; }

        .se-form button {
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            background: var(--ux-ink, #26251E);
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .se-form button:hover { background: #000; }

        .se-chips { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px; margin-top: 18px; }
        .se-chips em { font: normal 500 11px var(--ux-mono, ui-monospace, monospace); letter-spacing: .08em; text-transform: uppercase; color: var(--ux-muted, #807D72); }

        .se-chips a {
            padding: 6px 12px;
            border: 1px solid var(--ux-line, #E6E5E0);
            border-radius: 999px;
            font-size: 13px;
            color: var(--ux-ink, #26251E);
            background: #fff;
            transition: border-color .2s ease, background-color .2s ease, color .2s ease;
        }

        .se-chips a:hover, .se-chips a:focus-visible { border-color: var(--ux-ink, #26251E); color: #fff; background: var(--ux-ink, #26251E); }

        @media (max-width: 480px) {
            .se-scene { transform: scale(.85); margin-bottom: 10px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .se-lens, .se-card, .se-card__x, .se-lens__q { animation: none !important; }
            .se-lens { transform: translate(112px, 26px); }
            .se-card__x { opacity: 1; transform: none; }
        }
    </style>
@endPushOnce
