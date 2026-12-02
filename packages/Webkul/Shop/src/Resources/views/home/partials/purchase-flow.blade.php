{{--
    "How to buy" data-flow band, rendered once after the category carousel on the
    home (home/index.blade.php). Choose → pay → download, with particles running
    along the links. Styles: .ux-flow in public/ux/phpeitor-ux.css.
--}}
@php
    // Real store categories as the step-1 chips (they used to be empty placeholder tiles).
    $uxFlowCategories = app(\Webkul\Category\Repositories\CategoryRepository::class)
        ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)
        ->take(4);
@endphp

<section class="ux-flow container" aria-label="@lang('shop::app.ux.flow.label')" v-pre>
    <h2 class="ux-flow__title">@lang('shop::app.ux.flow.title')</h2>

    <div class="ux-flow__panel">
        <ol class="ux-flow__steps">
            <li class="ux-flow__node" style="--n: 0">
                <span class="ux-flow__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"/></svg>
                </span>

                <span class="ux-flow__step">1</span>
                <strong>@lang('shop::app.ux.flow.step-1.title')</strong>
                <span class="ux-flow__text">@lang('shop::app.ux.flow.step-1.text')</span>

                <span class="ux-flow__cats">
                    @foreach ($uxFlowCategories as $category)
                        <a
                            href="{{ $category->url }}"
                            style="--i: {{ $loop->index }}"
                        >{{ $category->name }}</a>
                    @endforeach
                </span>
            </li>

            <li class="ux-flow__link" aria-hidden="true"><span></span><span></span></li>

            <li class="ux-flow__node" style="--n: 1">
                <span class="ux-flow__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>
                </span>

                <span class="ux-flow__step">2</span>
                <strong>@lang('shop::app.ux.flow.step-2.title')</strong>
                <span class="ux-flow__text">@lang('shop::app.ux.flow.step-2.text')</span>

                {{-- Brand marks drawn as inline SVG (brand colors), no external requests. --}}
                <span class="ux-flow__pay">
                    <span class="ux-pay ux-pay--yape" style="--i: 0" title="Yape" role="img" aria-label="Yape">
                        <svg viewBox="0 0 60 38"><rect width="60" height="38" rx="7" fill="#742284"/><text x="30" y="25" text-anchor="middle" font-family="Arial Rounded MT Bold, Arial, Helvetica, sans-serif" font-size="17" font-weight="800" fill="#fff" letter-spacing="-.4">yape</text><circle cx="47.5" cy="11" r="2.2" fill="#00D1B2"/></svg>
                    </span>

                    <span class="ux-pay" style="--i: 1" title="Visa" role="img" aria-label="Visa">
                        <svg viewBox="0 0 60 38"><text x="30" y="25.5" text-anchor="middle" font-family="Arial Black, Arial, Helvetica, sans-serif" font-size="17" font-weight="900" font-style="italic" fill="#1434CB" letter-spacing="-.3">VISA</text></svg>
                    </span>

                    <span class="ux-pay ux-pay--mc" style="--i: 2" title="Mastercard" role="img" aria-label="Mastercard">
                        <svg viewBox="0 0 60 38"><circle class="mc-l" cx="24" cy="19" r="11" fill="#EB001B"/><circle class="mc-r" cx="36" cy="19" r="11" fill="#F79E1B"/><path class="mc-m" d="M30 9.8a11 11 0 0 1 0 18.4a11 11 0 0 1 0-18.4Z" fill="#FF5F00"/></svg>
                    </span>

                    <span class="ux-pay" style="--i: 3" title="PayPal" role="img" aria-label="PayPal">
                        <svg viewBox="0 0 60 38"><text x="30" y="24.5" text-anchor="middle" font-family="Verdana, Arial, Helvetica, sans-serif" font-size="12.5" font-weight="700" font-style="italic" letter-spacing="-.4"><tspan fill="#003087">Pay</tspan><tspan fill="#009CDE">Pal</tspan></text></svg>
                    </span>
                </span>

                <span class="ux-flow__secure">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    @lang('shop::app.ux.flow.secure')
                </span>
            </li>

            <li class="ux-flow__link" aria-hidden="true"><span></span><span></span></li>

            <li class="ux-flow__node" style="--n: 2">
                <span class="ux-flow__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                </span>

                <span class="ux-flow__step">3</span>
                <strong>@lang('shop::app.ux.flow.step-3.title')</strong>
                <span class="ux-flow__text">@lang('shop::app.ux.flow.step-3.text')</span>

                {{-- Download demo: arrow drops into the file, 0→100 %, then "Listo" (6s cycle, lit at 4s). --}}
                <span class="ux-dl" aria-hidden="true">
                    <span class="ux-dl__file">
                        <svg viewBox="0 0 40 48" fill="none">
                            <path class="ux-dl__sheet" d="M6 3h20l11 11v29a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                            <path class="ux-dl__fold" d="M26 3v9a2 2 0 0 0 2 2h9"/>
                            <rect class="ux-dl__tag" x="8" y="29" width="18" height="10" rx="2.5"/>
                            <text class="ux-dl__tagtxt" x="17" y="36.6" text-anchor="middle">ZIP</text>
                            <g class="ux-dl__arrow"><path d="M20 9v11M15.5 16l4.5 4.5 4.5-4.5"/></g>
                            <g class="ux-dl__check"><circle cx="31" cy="38" r="8"/><path d="m27.4 38 2.5 2.5 4.7-4.9"/></g>
                        </svg>
                    </span>

                    <span class="ux-dl__body">
                        <span class="ux-dl__row">
                            <em>@lang('shop::app.ux.flow.file')</em>
                            <span class="ux-dl__pct"></span>
                        </span>

                        <span class="ux-dl__bar"><span></span></span>

                        <span class="ux-dl__state">
                            <span class="is-loading">@lang('shop::app.ux.flow.downloading')</span>
                            <span class="is-done">@lang('shop::app.ux.flow.ready')</span>
                        </span>
                    </span>
                </span>
            </li>
        </ol>
    </div>
</section>
