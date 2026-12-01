<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.compare.title')"/>

    <meta name="keywords" content="@lang('shop::app.compare.title')"/>
@endPush

@php
    $c = 'shop::app.compare.ux.';

    // Real store categories for the empty state (links, not plain labels).
    $cmpCategories = app(\Webkul\Category\Repositories\CategoryRepository::class)
        ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)
        ->take(4);
@endphp

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.compare.title')
    </x-slot>

    <!-- Breadcrumb -->
    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        <div class="mt-5 flex justify-center max-lg:hidden">
            {!! view_render_event('bagisto.shop.customers.account.compare.breadcrumbs.before') !!}

            <div class="flex items-center gap-x-2.5">
                <x-shop::breadcrumbs name="compare" />
            </div>

            {!! view_render_event('bagisto.shop.customers.account.compare.breadcrumbs.after') !!}
        </div>
    @endif

    <!-- Compare Component -->
    <div class="container mt-8 px-[60px] max-lg:px-8 max-md:mt-7 max-md:px-4">
        <v-compare>
            <!-- Shimmer Effect -->
            <x-shop::shimmer.compare :attributeCount="count($comparableAttributes)" />
        </v-compare>
    </div>

    @pushOnce('styles')
        <style>
            /* ---------- Compare page (scoped .cmp-*; tokens from public/ux/phpeitor-ux.css) ---------- */
            .cmp { --cmp-col: 268px; --cmp-label: 168px; color: var(--ux-ink, #26251E); }

            .cmp-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px 24px; }

            .cmp-title {
                font-size: clamp(28px, 3.4vw, 44px);
                font-weight: 400;
                line-height: 1.1;
                letter-spacing: -.035em;
            }

            .cmp-title::before {
                content: "/ " attr(data-ux-kicker);
                display: block;
                margin-bottom: 14px;
                font: 500 11.5px/1 var(--ux-mono, ui-monospace, monospace);
                letter-spacing: .1em;
                text-transform: uppercase;
                color: var(--ux-muted, #807D72);
            }

            .cmp-sub { margin-top: 8px; font-size: 15px; color: var(--ux-body, #5A5852); }

            .cmp-clear {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                min-height: 40px;
                padding: 8px 16px;
                border: 1px solid var(--ux-line-strong, #CFCDC4);
                border-radius: 999px;
                font-size: 14px;
                color: var(--ux-ink, #26251E);
                background: transparent;
                cursor: pointer;
                transition: border-color .2s ease, background-color .2s ease;
            }

            .cmp-clear:hover { border-color: var(--ux-ink, #26251E); background: #fff; }
            .cmp-clear:focus-visible { outline: 2px solid var(--ux-accent, #F54E00); outline-offset: 2px; }
            .cmp-clear svg { width: 16px; height: 16px; }

            /* Table: label column sticks while the products scroll sideways */
            .cmp-scroll {
                margin-top: 32px;
                overflow-x: auto;
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 18px;
                background: #fff;
                scrollbar-width: thin;
            }

            .cmp-table { width: max-content; min-width: 100%; border-collapse: separate; border-spacing: 0; }

            .cmp-table th,
            .cmp-table td {
                width: var(--cmp-col);
                min-width: var(--cmp-col);
                max-width: var(--cmp-col);
                padding: 16px 18px;
                vertical-align: top;
                text-align: left;
                border-bottom: 1px solid var(--ux-line-soft, #EFEEE8);
                transition: opacity .28s ease, transform .28s var(--ux-ease, ease);
            }

            .cmp-table tr:last-child > * { border-bottom: 0; }
            .cmp-table td + td, .cmp-table th + td { border-left: 1px solid var(--ux-line-soft, #EFEEE8); }

            .cmp-table th[scope="row"] {
                position: sticky;
                left: 0;
                z-index: 2;
                width: var(--cmp-label);
                min-width: var(--cmp-label);
                max-width: var(--cmp-label);
                font: 500 11px/1.4 var(--ux-mono, ui-monospace, monospace);
                letter-spacing: .08em;
                text-transform: uppercase;
                color: var(--ux-muted, #807D72);
                background: var(--ux-canvas-soft, #FAFAF7);
                border-right: 1px solid var(--ux-line, #E6E5E0);
            }

            .cmp-table td.is-leaving { opacity: 0; transform: scale(.94); }

            /* Product card cell */
            .cmp-card { position: relative; display: grid; gap: 10px; }

            .cmp-card__media {
                position: relative;
                display: block;
                aspect-ratio: 4 / 3;
                overflow: hidden;
                border-radius: 12px;
                background: var(--ux-canvas, #F7F7F4);
            }

            .cmp-card__media img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s var(--ux-ease, ease); }
            .cmp-card__media:hover img { transform: scale(1.04); }

            .cmp-badge {
                position: absolute;
                top: 10px;
                left: 10px;
                padding: 3px 8px;
                border-radius: 999px;
                font: 500 10.5px/1.4 var(--ux-mono, ui-monospace, monospace);
                letter-spacing: .08em;
                text-transform: uppercase;
                color: var(--ux-ink, #26251E);
                background: rgba(255, 255, 255, .92);
                box-shadow: 0 0 0 1px var(--ux-line, #E6E5E0);
            }

            .cmp-remove {
                position: absolute;
                top: 8px;
                right: 8px;
                z-index: 1;
                display: grid;
                place-items: center;
                width: 32px;
                height: 32px;
                border-radius: 999px;
                color: var(--ux-ink, #26251E);
                background: rgba(255, 255, 255, .92);
                box-shadow: 0 0 0 1px var(--ux-line, #E6E5E0);
                cursor: pointer;
                transition: transform .2s var(--ux-ease, ease), background-color .2s ease;
            }

            .cmp-remove:hover { transform: rotate(90deg); background: #fff; }
            .cmp-remove:focus-visible { outline: 2px solid var(--ux-accent, #F54E00); outline-offset: 2px; }
            .cmp-remove svg { width: 15px; height: 15px; }

            .cmp-card__name { font-size: 16px; font-weight: 500; line-height: 1.3; color: var(--ux-ink, #26251E); }
            .cmp-card__name:hover { text-decoration: underline; text-underline-offset: 3px; }
            .cmp-card__price { font: 500 15px var(--ux-mono, ui-monospace, monospace); }
            .cmp-card__price p { font-weight: 500 !important; }

            /* Add to cart: idle → loading → added */
            .cmp-cart {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                min-height: 44px;
                margin-top: 4px;
                padding: 10px 16px;
                overflow: hidden;
                border-radius: 999px;
                font-size: 14px;
                font-weight: 500;
                color: #fff;
                background: var(--ux-ink, #26251E);
                cursor: pointer;
                transition: background-color .25s ease, transform .2s var(--ux-ease, ease);
            }

            .cmp-cart:hover:not(:disabled) { background: #000; transform: translateY(-1px); }
            .cmp-cart:active:not(:disabled) { transform: scale(.98); }
            .cmp-cart:focus-visible { outline: 2px solid var(--ux-accent, #F54E00); outline-offset: 3px; }
            .cmp-cart:disabled { cursor: default; }
            .cmp-cart[data-state="off"] { color: var(--ux-muted, #807D72); background: var(--ux-line-soft, #EFEEE8); }
            .cmp-cart[data-state="loading"] { cursor: progress; }
            .cmp-cart[data-state="added"],
            .cmp-cart[data-state="added"]:hover:not(:disabled) { background: #15803D; }
            .cmp-cart svg { width: 17px; height: 17px; flex: none; }

            .cmp-cart__spin {
                width: 16px;
                height: 16px;
                border: 2px solid rgba(255, 255, 255, .35);
                border-top-color: #fff;
                border-radius: 999px;
                animation: cmp-spin .7s linear infinite;
            }

            .cmp-cart[data-state="added"] svg { animation: cmp-pop .4s cubic-bezier(.34, 1.56, .64, 1) both; }

            @keyframes cmp-spin { to { transform: rotate(360deg); } }
            @keyframes cmp-pop { from { transform: scale(.2); opacity: 0; } to { transform: none; opacity: 1; } }

            /* Simple value rows */
            .cmp-price { font: 500 16px var(--ux-mono, ui-monospace, monospace); }

            .cmp-best {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                margin-top: 6px;
                padding: 2px 8px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 500;
                color: #15803D;
                background: #ECFDF3;
            }

            .cmp-best svg { width: 12px; height: 12px; }

            .cmp-stars { display: flex; align-items: center; gap: 2px; color: var(--ux-accent, #F54E00); }
            .cmp-stars svg { width: 15px; height: 15px; }
            .cmp-stars .is-off { color: var(--ux-line-strong, #CFCDC4); }
            .cmp-note { margin-top: 4px; font-size: 13px; color: var(--ux-muted, #807D72); }

            .cmp-stock { display: inline-flex; align-items: center; gap: 7px; font-size: 14px; }
            .cmp-stock::before { content: ""; width: 8px; height: 8px; border-radius: 999px; background: #16A34A; box-shadow: 0 0 0 3px #DCFCE7; }
            .cmp-stock.is-off::before { background: #B91C1C; box-shadow: 0 0 0 3px #FEE2E2; }

            /* Long rich-text attributes (description): clamped, with a "show all" per row */
            .cmp-rich { position: relative; font-size: 13.5px; line-height: 1.55; color: var(--ux-body, #5A5852); overflow-wrap: anywhere; }
            .cmp-rich.is-clamped { max-height: 230px; overflow: hidden; }

            .cmp-rich.is-clamped::after {
                content: "";
                position: absolute;
                inset: auto 0 0;
                height: 72px;
                background: linear-gradient(rgba(255, 255, 255, 0), #fff);
                pointer-events: none;
            }

            .cmp-rich * { text-align: left !important; }
            .cmp-rich p + p { margin-top: 8px; }
            .cmp-rich ul { padding-left: 18px; list-style: disc; }

            /* Tables inside descriptions: compact (12.5 px rows, 11 px headers, 3×8 px cells) */
            .cmp-rich table { width: 100% !important; border-collapse: collapse !important; border: 0 !important; font-size: 12.5px; }

            .cmp-rich th,
            .cmp-rich td {
                width: auto !important;
                min-width: 0 !important;
                max-width: none !important;
                padding: 3px 8px !important;
                border: 0 !important;
                border-bottom: 1px solid var(--ux-line-soft, #EFEEE8) !important;
                vertical-align: top;
                overflow-wrap: normal;
                word-break: normal;
            }

            .cmp-rich thead th { padding: 8px !important; font-size: 11px; font-weight: 600; text-align: left; color: var(--ux-ink, #26251E); background: var(--ux-canvas-soft, #FAFAF7) !important; }
            .cmp-rich td:first-child { font-weight: 500; font-style: normal !important; color: var(--ux-ink, #26251E); }
            .cmp-rich td:first-child * { font-style: normal; }

            .cmp-more {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                margin-top: 10px;
                padding: 6px 12px;
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 999px;
                font-size: 13px;
                color: var(--ux-ink, #26251E);
                background: #fff;
                cursor: pointer;
                transition: border-color .2s ease;
            }

            .cmp-more:hover { border-color: var(--ux-ink, #26251E); }
            .cmp-more svg { width: 14px; height: 14px; transition: transform .25s var(--ux-ease, ease); }
            .cmp-more[aria-expanded="true"] svg { transform: rotate(180deg); }

            /* "Add another product" slot */
            .cmp-slot {
                display: grid;
                place-content: center;
                justify-items: center;
                gap: 8px;
                height: 100%;
                min-height: 260px;
                padding: 20px;
                border: 1.5px dashed var(--ux-line-strong, #CFCDC4);
                border-radius: 14px;
                text-align: center;
                color: var(--ux-body, #5A5852);
                transition: border-color .2s ease, background-color .2s ease;
            }

            .cmp-slot:hover { border-color: var(--ux-ink, #26251E); background: var(--ux-canvas-soft, #FAFAF7); }
            .cmp-slot strong { font-size: 15px; font-weight: 500; color: var(--ux-ink, #26251E); }
            .cmp-slot span { max-width: 190px; font-size: 13px; line-height: 1.45; }

            .cmp-slot__icon {
                display: grid;
                place-items: center;
                width: 44px;
                height: 44px;
                border-radius: 999px;
                color: var(--ux-ink, #26251E);
                background: var(--ux-canvas, #F7F7F4);
                transition: transform .3s var(--ux-ease, ease);
            }

            .cmp-slot:hover .cmp-slot__icon { transform: rotate(90deg); }
            .cmp-slot__icon svg { width: 20px; height: 20px; }

            .cmp-hint { display: none; margin-top: 10px; font-size: 12.5px; color: var(--ux-muted, #807D72); }

            /* Entrance */
            .cmp-in { animation: cmp-rise .55s var(--ux-ease, ease) both; }
            @keyframes cmp-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

            /* Empty state */
            .cmp-empty { display: grid; justify-items: center; gap: 14px; padding: 72px 16px 96px; text-align: center; }
            .cmp-empty h2 { font-size: clamp(26px, 3vw, 36px); font-weight: 400; letter-spacing: -.03em; }
            .cmp-empty p { max-width: 430px; font-size: 15px; line-height: 1.6; color: var(--ux-body, #5A5852); }

            .cmp-empty__art { width: 200px; height: 130px; margin-bottom: 8px; }
            .cmp-empty__art .card-a { animation: cmp-swap-a 4.2s var(--ux-ease, ease) infinite; }
            .cmp-empty__art .card-b { animation: cmp-swap-b 4.2s var(--ux-ease, ease) infinite; }
            @keyframes cmp-swap-a { 0%, 35% { transform: none; } 50%, 85% { transform: translateX(84px); } 100% { transform: none; } }
            @keyframes cmp-swap-b { 0%, 35% { transform: none; } 50%, 85% { transform: translateX(-84px); } 100% { transform: none; } }

            .cmp-empty__cta {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-top: 8px;
                padding: 12px 22px;
                border-radius: 999px;
                font-size: 15px;
                font-weight: 500;
                color: #fff;
                background: var(--ux-ink, #26251E);
                transition: background-color .2s ease, transform .2s var(--ux-ease, ease);
            }

            .cmp-empty__cta:hover { background: #000; transform: translateY(-1px); }
            .cmp-empty__cta svg { width: 16px; height: 16px; transition: transform .2s ease; }
            .cmp-empty__cta:hover svg { transform: translateX(3px); }

            .cmp-chips { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px; margin-top: 10px; }
            .cmp-chips em { font: normal 500 11px var(--ux-mono, ui-monospace, monospace); letter-spacing: .08em; text-transform: uppercase; color: var(--ux-muted, #807D72); }

            .cmp-chips a {
                padding: 6px 12px;
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 999px;
                font-size: 13px;
                color: var(--ux-ink, #26251E);
                background: #fff;
                transition: border-color .2s ease;
            }

            .cmp-chips a:hover { border-color: var(--ux-ink, #26251E); }

            /* ---------- Fly to cart ---------- */
            .cmp-fly { position: fixed; z-index: 10050; left: 0; top: 0; pointer-events: none; will-change: transform; }

            .cmp-fly__img {
                display: block;
                border-radius: 14px;
                object-fit: cover;
                box-shadow: 0 18px 40px -12px rgba(38, 37, 30, .45);
                will-change: transform, opacity;
            }

            .cmp-cart-hit { animation: cmp-cart-hit .55s cubic-bezier(.34, 1.56, .64, 1); }

            @keyframes cmp-cart-hit {
                0% { transform: scale(1); }
                30% { transform: scale(1.35) rotate(-8deg); }
                60% { transform: scale(.92) rotate(4deg); }
                100% { transform: none; }
            }

            .cmp-plus {
                position: fixed;
                z-index: 10051;
                padding: 2px 7px;
                border-radius: 999px;
                font: 600 12px/1.4 var(--ux-mono, ui-monospace, monospace);
                color: #fff;
                background: var(--ux-accent, #F54E00);
                pointer-events: none;
                animation: cmp-plus .9s var(--ux-ease, ease) forwards;
            }

            @keyframes cmp-plus {
                0% { opacity: 0; transform: translate(-50%, 0) scale(.6); }
                25% { opacity: 1; transform: translate(-50%, -14px) scale(1); }
                100% { opacity: 0; transform: translate(-50%, -34px) scale(1); }
            }

            .cmp-ring {
                position: fixed;
                z-index: 10049;
                width: 44px;
                height: 44px;
                margin: -22px 0 0 -22px;
                border: 2px solid var(--ux-accent, #F54E00);
                border-radius: 999px;
                pointer-events: none;
                animation: cmp-ring .6s ease-out forwards;
            }

            @keyframes cmp-ring { from { opacity: .9; transform: scale(.4); } to { opacity: 0; transform: scale(1.6); } }

            @media (max-width: 767px) {
                .cmp { --cmp-col: 214px; --cmp-label: 118px; }
                .cmp-table th, .cmp-table td { padding: 12px; }
                .cmp-table th[scope="row"] { padding: 12px 10px; font-size: 9.5px; letter-spacing: .03em; }
                .cmp-hint { display: block; }
                .cmp-slot { min-height: 200px; }
            }

            @media (prefers-reduced-motion: reduce) {
                .cmp-in, .cmp-empty__art .card-a, .cmp-empty__art .card-b, .cmp-cart-hit { animation: none !important; }
                .cmp-table th, .cmp-table td, .cmp-card__media img, .cmp-remove { transition: none; }
            }
        </style>
    @endpushOnce

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-compare-template"
        >
            <div class="cmp">
                {!! view_render_event('bagisto.shop.customers.account.compare.before') !!}

                <div v-if="! isLoading">
                    <div class="cmp-head cmp-in">
                        {!! view_render_event('bagisto.shop.customers.account.compare.title.before') !!}

                        <div>
                            <h1
                                class="cmp-title"
                                data-ux-kicker="@lang($c.'kicker')"
                            >
                                @lang('shop::app.compare.title')
                            </h1>

                            <p
                                class="cmp-sub"
                                v-if="items.length"
                                v-text="subtitle"
                            ></p>
                        </div>

                        {!! view_render_event('bagisto.shop.customers.account.compare.title.after') !!}

                        {!! view_render_event('bagisto.shop.customers.account.compare.remove_all.before') !!}

                        <button
                            type="button"
                            class="cmp-clear"
                            v-if="items.length"
                            @click="removeAll"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>
                            </svg>

                            @lang('shop::app.compare.delete-all')
                        </button>

                        {!! view_render_event('bagisto.shop.customers.account.compare.remove_all.after') !!}
                    </div>

                    <template v-if="items.length">
                        <div class="cmp-scroll cmp-in" style="animation-delay: .08s">
                            <table class="cmp-table">
                                <caption class="sr-only">@lang('shop::app.compare.title')</caption>

                                <tbody>
                                    <!-- Products -->
                                    <tr>
                                        {!! view_render_event('bagisto.shop.customers.account.compare.attribute_name.before') !!}

                                        <th scope="row">@lang($c.'product')</th>

                                        {!! view_render_event('bagisto.shop.customers.account.compare.attribute_name.after') !!}

                                        <td
                                            v-for="product in items"
                                            :key="'card-' + product.id"
                                            :class="{ 'is-leaving': leaving == product.id }"
                                        >
                                            <div class="cmp-card">
                                                <button
                                                    type="button"
                                                    class="cmp-remove"
                                                    :aria-label="removeLabel(product)"
                                                    @click="remove(product.id)"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                                        <path d="M18 6 6 18M6 6l12 12"/>
                                                    </svg>
                                                </button>

                                                <a
                                                    :href="productUrl(product)"
                                                    class="cmp-card__media"
                                                    tabindex="-1"
                                                >
                                                    <img
                                                        :src="product.base_image?.medium_image_url"
                                                        :alt="product.name"
                                                        :data-cmp-img="product.id"
                                                        loading="lazy"
                                                        decoding="async"
                                                    >

                                                    <span
                                                        class="cmp-badge"
                                                        v-if="product.on_sale"
                                                    >
                                                        @lang('shop::app.components.products.card.sale')
                                                    </span>

                                                    <span
                                                        class="cmp-badge"
                                                        v-else-if="product.is_new"
                                                    >
                                                        @lang('shop::app.components.products.card.new')
                                                    </span>
                                                </a>

                                                <a
                                                    :href="productUrl(product)"
                                                    class="cmp-card__name"
                                                    v-text="product.name"
                                                ></a>

                                                @if (core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                                                    <button
                                                        type="button"
                                                        class="cmp-cart"
                                                        data-cmp-cart
                                                        :data-state="cartState(product)"
                                                        :disabled="! product.is_saleable || cartState(product) === 'loading'"
                                                        :aria-busy="cartState(product) === 'loading' ? 'true' : 'false'"
                                                        @click="addToCart(product, $event)"
                                                    >
                                                        <span
                                                            class="cmp-cart__spin"
                                                            aria-hidden="true"
                                                            v-if="cartState(product) === 'loading'"
                                                        ></span>

                                                        <svg
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                                            v-else-if="cartState(product) === 'added'"
                                                        >
                                                            <path d="M20 6 9 17l-5-5"/>
                                                        </svg>

                                                        <svg
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                                            v-else
                                                        >
                                                            <path d="M6 7h12l-1 13H7L6 7Z"/>
                                                            <path d="M9 7a3 3 0 0 1 6 0"/>
                                                        </svg>

                                                        <span v-text="cartLabel(product)"></span>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>

                                        <td v-if="items.length < 4">
                                            <a
                                                href="{{ route('shop.home.index') }}"
                                                class="cmp-slot"
                                            >
                                                <span class="cmp-slot__icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                                </span>

                                                <strong>@lang($c.'add-more-title')</strong>

                                                <span>@lang($c.'add-more-text')</span>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Price -->
                                    <tr>
                                        <th scope="row">@lang($c.'price')</th>

                                        <td
                                            v-for="product in items"
                                            :key="'price-' + product.id"
                                            :class="{ 'is-leaving': leaving == product.id }"
                                        >
                                            <div
                                                class="cmp-price"
                                                v-text="product.prices?.final?.formatted_price ?? product.min_price"
                                            ></div>

                                            <span
                                                class="cmp-best"
                                                v-if="bestPriceId == product.id"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>

                                                @lang($c.'best-price')
                                            </span>
                                        </td>

                                        <td v-if="items.length < 4"></td>
                                    </tr>

                                    <!-- Rating -->
                                    <tr>
                                        <th scope="row">@lang($c.'rating')</th>

                                        <td
                                            v-for="product in items"
                                            :key="'rating-' + product.id"
                                            :class="{ 'is-leaving': leaving == product.id }"
                                        >
                                            <template v-if="Number(product.reviews?.total)">
                                                <div
                                                    class="cmp-stars"
                                                    :aria-label="product.ratings.average + ' / 5'"
                                                    role="img"
                                                >
                                                    <svg
                                                        v-for="n in 5"
                                                        :key="n"
                                                        :class="{ 'is-off': n > Math.round(product.ratings.average) }"
                                                        viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                                                    >
                                                        <path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9L12 2.5Z"/>
                                                    </svg>
                                                </div>

                                                <p class="cmp-note">
                                                    @{{ product.ratings.average }} · @{{ product.reviews.total }} @lang($c.'reviews')
                                                </p>
                                            </template>

                                            <p
                                                class="cmp-note"
                                                v-else
                                            >
                                                @lang($c.'no-reviews')
                                            </p>
                                        </td>

                                        <td v-if="items.length < 4"></td>
                                    </tr>

                                    <!-- Availability -->
                                    <tr>
                                        <th scope="row">@lang($c.'availability')</th>

                                        <td
                                            v-for="product in items"
                                            :key="'stock-' + product.id"
                                            :class="{ 'is-leaving': leaving == product.id }"
                                        >
                                            <span
                                                class="cmp-stock"
                                                :class="{ 'is-off': ! product.is_saleable }"
                                            >
                                                <template v-if="product.is_saleable">@lang($c.'available')</template>
                                                <template v-else>@lang($c.'unavailable')</template>
                                            </span>
                                        </td>

                                        <td v-if="items.length < 4"></td>
                                    </tr>

                                    {!! view_render_event('bagisto.shop.customers.account.compare.comparable_attribute.before') !!}

                                    <!-- Comparable attributes (admin: "is comparable") -->
                                    <tr
                                        v-for="attribute in comparableAttributes"
                                        :key="attribute.code"
                                    >
                                        <th scope="row">
                                            @{{ attribute.name ?? attribute.admin_name }}
                                        </th>

                                        <td
                                            v-for="product in items"
                                            :key="attribute.code + '-' + product.id"
                                            :class="{ 'is-leaving': leaving == product.id }"
                                        >
                                            <div
                                                class="cmp-rich"
                                                :class="{ 'is-clamped': isLong(attribute) && ! expanded[attribute.code] }"
                                                v-html="product[attribute.code] || 'N/A'"
                                            ></div>
                                        </td>

                                        <td v-if="items.length < 4"></td>
                                    </tr>

                                    {!! view_render_event('bagisto.shop.customers.account.compare.comparable_attribute.after') !!}
                                </tbody>
                            </table>
                        </div>

                        <!-- One "show all" per long row, under the table so it never scrolls away sideways -->
                        <div
                            class="cmp-in"
                            style="animation-delay: .14s"
                        >
                            <button
                                type="button"
                                class="cmp-more"
                                v-for="attribute in comparableAttributes.filter(isLong)"
                                :key="'more-' + attribute.code"
                                :aria-expanded="expanded[attribute.code] ? 'true' : 'false'"
                                @click="expanded[attribute.code] = ! expanded[attribute.code]"
                            >
                                <span v-if="expanded[attribute.code]">@lang($c.'view-less') · @{{ attribute.name ?? attribute.admin_name }}</span>
                                <span v-else>@lang($c.'view-more') · @{{ attribute.name ?? attribute.admin_name }}</span>

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <p class="cmp-hint">↔ @lang($c.'scroll-hint')</p>
                        </div>

                        <p
                            class="sr-only"
                            role="status"
                            aria-live="polite"
                            v-text="liveMessage"
                        ></p>
                    </template>

                    <!-- Empty state -->
                    <div
                        class="cmp-empty cmp-in"
                        v-else
                    >
                        <svg class="cmp-empty__art" viewBox="0 0 200 130" fill="none" aria-hidden="true">
                            <g class="card-a">
                                <rect x="14" y="14" width="74" height="102" rx="10" fill="#fff" stroke="#CFCDC4" stroke-width="1.5"/>
                                <rect x="24" y="24" width="54" height="40" rx="6" fill="#F7F7F4"/>
                                <rect x="24" y="74" width="40" height="6" rx="3" fill="#26251E"/>
                                <rect x="24" y="86" width="28" height="6" rx="3" fill="#CFCDC4"/>
                                <rect x="24" y="100" width="54" height="8" rx="4" fill="#F54E00"/>
                            </g>

                            <g class="card-b">
                                <rect x="112" y="14" width="74" height="102" rx="10" fill="#fff" stroke="#CFCDC4" stroke-width="1.5"/>
                                <rect x="122" y="24" width="54" height="40" rx="6" fill="#F7F7F4"/>
                                <rect x="122" y="74" width="34" height="6" rx="3" fill="#26251E"/>
                                <rect x="122" y="86" width="44" height="6" rx="3" fill="#CFCDC4"/>
                                <rect x="122" y="100" width="54" height="8" rx="4" fill="#26251E"/>
                            </g>
                        </svg>

                        <h2>@lang($c.'empty-title')</h2>

                        <p>@lang($c.'empty-text')</p>

                        <a
                            href="{{ route('shop.home.index') }}"
                            class="cmp-empty__cta"
                        >
                            @lang($c.'explore')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>

                        @if ($cmpCategories->count())
                            <div class="cmp-chips">
                                <em>@lang($c.'popular')</em>

                                @foreach ($cmpCategories as $category)
                                    <a href="{{ $category->url }}" v-pre>{{ $category->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div v-else>
                    <!---- Shimmer Effect -->
                    <x-shop::shimmer.compare :attributeCount="count($comparableAttributes)" />
                </div>

                {!! view_render_event('bagisto.shop.customers.account.compare.after') !!}
            </div>
        </script>

        <script type="module">
            /* Fly to cart: a copy of the product image flies in an arc to the header cart,
               which bounces, gets a ring and a "+1". Returns a promise that resolves when
               the image lands (or at once with reduced motion / no cart icon). */
            function cmpFlyToCart(image) {
                var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                // The header renders a desktop and a mobile cart: use the one on screen.
                var cart = Array.from(document.querySelectorAll('header .icon-cart, .icon-cart'))
                    .find(function (icon) {
                        var box = icon.getBoundingClientRect();

                        return box.width > 0 && box.height > 0;
                    });

                function hit() {
                    if (! cart) {
                        return;
                    }

                    var box = cart.getBoundingClientRect();
                    var x = box.left + box.width / 2;
                    var y = Math.max(box.top + box.height / 2, 18);

                    cart.classList.remove('cmp-cart-hit');
                    void cart.offsetWidth;
                    cart.classList.add('cmp-cart-hit');

                    if (reduce) {
                        return;
                    }

                    var ring = document.createElement('span');
                    ring.className = 'cmp-ring';
                    ring.style.left = x + 'px';
                    ring.style.top = y + 'px';

                    var plus = document.createElement('span');
                    plus.className = 'cmp-plus';
                    plus.textContent = '+1';
                    plus.style.left = x + 'px';
                    plus.style.top = (y - 22) + 'px';

                    document.body.append(ring, plus);

                    setTimeout(function () { ring.remove(); plus.remove(); }, 950);
                }

                if (reduce || ! cart || ! image || ! image.getBoundingClientRect().width) {
                    hit();

                    return Promise.resolve();
                }

                var from = image.getBoundingClientRect();
                var to = cart.getBoundingClientRect();
                var size = Math.min(from.width, 150);
                var startX = from.left + from.width / 2 - size / 2;
                var startY = from.top + from.height / 2 - size * 0.75 / 2;
                var endX = to.left + to.width / 2 - size / 2;
                var endY = Math.max(to.top, 0) + to.height / 2 - size * 0.75 / 2;
                var duration = 820;

                // Outer node moves sideways (linear), inner node rises then drops (eased):
                // together they draw an arc without per-frame JavaScript.
                var outer = document.createElement('div');
                outer.className = 'cmp-fly';

                var inner = document.createElement('div');

                var copy = document.createElement('img');
                copy.className = 'cmp-fly__img';
                copy.src = image.currentSrc || image.src;
                copy.alt = '';
                copy.style.width = size + 'px';
                copy.style.height = size * 0.75 + 'px';

                inner.append(copy);
                outer.append(inner);
                document.body.append(outer);

                var lift = Math.min(140, Math.abs(endY - startY) * 0.35 + 60);

                // Keep the top of the arc on screen.
                var peak = Math.max(8, Math.min(startY, endY) - lift);

                outer.animate([
                    { transform: 'translateX(' + startX + 'px)' },
                    { transform: 'translateX(' + endX + 'px)' },
                ], { duration: duration, easing: 'cubic-bezier(.45, 0, .55, 1)', fill: 'forwards' });

                inner.animate([
                    { transform: 'translateY(' + startY + 'px)', easing: 'cubic-bezier(.2, .6, .35, 1)' },
                    { transform: 'translateY(' + peak + 'px)', offset: 0.38, easing: 'cubic-bezier(.55, 0, .85, .35)' },
                    { transform: 'translateY(' + endY + 'px)' },
                ], { duration: duration, fill: 'forwards' });

                var flight = copy.animate([
                    { transform: 'scale(1) rotate(0deg)', opacity: 1, borderRadius: '14px' },
                    { transform: 'scale(.62) rotate(-6deg)', opacity: 1, offset: 0.38 },
                    { transform: 'scale(.12) rotate(8deg)', opacity: .7, borderRadius: '999px' },
                ], { duration: duration, easing: 'cubic-bezier(.4, 0, .6, 1)', fill: 'forwards' });

                return flight.finished.then(function () {
                    outer.remove();
                    hit();
                });
            }

            app.component("v-compare", {
                template: '#v-compare-template',

                data() {
                    return  {
                        comparableAttributes: @json($comparableAttributes),

                        items: [],

                        isCustomer: '{{ auth()->guard('customer')->check() }}',

                        isLoading: true,

                        // Per product: undefined (idle) | 'loading' | 'added'
                        cartStates: {},

                        // Rows whose long text is shown in full
                        expanded: {},

                        // Product being removed (its column fades out first)
                        leaving: null,

                        liveMessage: '',
                    }
                },

                computed: {
                    subtitle() {
                        return this.items.length === 1
                            ? @json(trans_choice($c.'subtitle', 1, ['count' => 1]))
                            : @json(trans_choice($c.'subtitle', 2, ['count' => '__N__'])).replace('__N__', this.items.length);
                    },

                    // Cheapest saleable product, only when there is something to compare.
                    bestPriceId() {
                        const priced = this.items
                            .filter(product => product.is_saleable)
                            .map(product => ({ id: product.id, price: parseFloat(product.prices?.final?.price) }))
                            .filter(item => ! isNaN(item.price));

                        if (priced.length < 2) {
                            return null;
                        }

                        const min = Math.min(...priced.map(item => item.price));

                        // A tie is not a "best price".
                        const cheapest = priced.filter(item => item.price === min);

                        return cheapest.length === 1 ? cheapest[0].id : null;
                    },
                },

                mounted() {
                    this.getItems();
                },

                methods: {
                    getItems() {
                        let productIds = [];

                        if (! this.isCustomer) {
                            productIds = this.getStorageValue('compare_items');
                        }

                        this.$axios.get("{{ route('shop.api.compare.index') }}", {
                                params: {
                                    product_ids: productIds,
                                },
                            })
                            .then(response => {
                                this.isLoading = false;

                                this.items = response.data.data;
                            })
                            .catch(error => {
                                this.isLoading = false;
                            });
                    },

                    productUrl(product) {
                        return "{{ url('/') }}/" + product.url_key;
                    },

                    removeLabel(product) {
                        return @json(trans($c.'remove')).replace(':name', product.name);
                    },

                    // Rich text worth clamping (descriptions, long textareas).
                    isLong(attribute) {
                        return ['textarea'].includes(attribute.type)
                            || this.items.some(product => String(product[attribute.code] ?? '').length > 400);
                    },

                    cartState(product) {
                        if (! product.is_saleable) {
                            return 'off';
                        }

                        return this.cartStates[product.id] ?? 'idle';
                    },

                    cartLabel(product) {
                        return {
                            off: "@lang($c.'unavailable')",
                            idle: "@lang($c.'add-to-cart')",
                            loading: "@lang($c.'adding')",
                            added: "@lang($c.'added')",
                        }[this.cartState(product)];
                    },

                    addToCart(product, event) {
                        if (this.cartState(product) !== 'idle' && this.cartState(product) !== 'added') {
                            return;
                        }

                        this.cartStates[product.id] = 'loading';

                        const image = event.currentTarget
                            .closest('.cmp-card')
                            ?.querySelector('[data-cmp-img]');

                        this.$axios.post('{{ route("shop.api.checkout.cart.store") }}', {
                                'quantity': 1,
                                'product_id': product.id,
                            })
                            .then(response => {
                                if (! response.data.message) {
                                    this.cartStates[product.id] = 'idle';

                                    this.$emitter.emit('add-flash', { type: 'warning', message: response.data.data.message });

                                    return;
                                }

                                // The badge updates when the image lands in the cart.
                                cmpFlyToCart(image).then(() => {
                                    this.$emitter.emit('update-mini-cart', response.data.data);

                                    this.cartStates[product.id] = 'added';

                                    this.liveMessage = response.data.message;

                                    setTimeout(() => {
                                        if (this.cartStates[product.id] === 'added') {
                                            this.cartStates[product.id] = 'idle';
                                        }
                                    }, 2600);
                                });
                            })
                            .catch(error => {
                                this.cartStates[product.id] = 'idle';

                                this.$emitter.emit('add-flash', { type: 'error', message: error.response?.data?.message });

                                if (error.response?.data?.redirect_uri) {
                                    window.location.href = error.response.data.redirect_uri;
                                }
                            });
                    },

                    // Fade the column out, then drop it.
                    dropColumn(productId, update) {
                        this.leaving = productId;

                        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                        setTimeout(() => {
                            update();

                            this.leaving = null;
                        }, reduce ? 0 : 280);
                    },

                    remove(productId) {
                        this.$emitter.emit('open-confirm-modal', {
                            agree: () => {
                                if (! this.isCustomer) {
                                    this.dropColumn(productId, () => {
                                        this.items = this.items.filter(item => item.id != productId);

                                        let items = this.getStorageValue()
                                            .filter(item => item != productId);

                                        localStorage.setItem('compare_items', JSON.stringify(items));
                                    });

                                    return;
                                }

                                this.$axios.post("{{ route('shop.api.compare.destroy') }}", {
                                        '_method': 'DELETE',
                                        'product_id': productId,
                                    })
                                    .then(response => {
                                        this.dropColumn(productId, () => {
                                            this.items = response.data.data;
                                        });

                                        this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                                    })
                                    .catch(error => {
                                        this.$emitter.emit('add-flash', { type: 'error', message: error.response?.data?.message ?? "@lang('shop::app.compare.remove-error')" });
                                    });
                            }
                        });
                    },

                    removeAll() {
                        this.$emitter.emit('open-confirm-modal', {
                            agree: () => {
                                if (! this.isCustomer) {
                                    localStorage.removeItem('compare_items');

                                    this.items = [];

                                    this.$emitter.emit('add-flash', { type: 'success', message:  "@lang('shop::app.compare.remove-all-success')" });

                                    return;
                                }

                                this.$axios.post("{{ route('shop.api.compare.destroy_all') }}", {
                                        '_method': 'DELETE',
                                    })
                                    .then(response => {
                                        this.items = [];

                                        this.$emitter.emit('add-flash', { type: 'success', message: response.data.data.message });
                                    })
                                    .catch(error => {});
                            }
                        });
                    },

                    getStorageValue() {
                        let value = localStorage.getItem('compare_items');

                        if (! value) {
                            return [];
                        }

                        return JSON.parse(value);
                    },
                }
            });
        </script>
    @endpushOnce
</x-shop::layouts>
