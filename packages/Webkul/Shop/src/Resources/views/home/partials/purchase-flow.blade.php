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

                <span class="ux-flow__pay" aria-hidden="true"><b class="is-yape">Yape</b><b>VISA</b><b>PayPal</b></span>
            </li>

            <li class="ux-flow__link" aria-hidden="true"><span></span><span></span></li>

            <li class="ux-flow__node" style="--n: 2">
                <span class="ux-flow__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                </span>

                <span class="ux-flow__step">3</span>
                <strong>@lang('shop::app.ux.flow.step-3.title')</strong>
                <span class="ux-flow__text">@lang('shop::app.ux.flow.step-3.text')</span>

                <span class="ux-flow__file" aria-hidden="true">
                    <em>@lang('shop::app.ux.flow.file')</em>
                    <span class="ux-flow__bar"><span></span></span>
                </span>
            </li>
        </ol>
    </div>
</section>
