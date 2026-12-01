<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang("admin::app.errors.{$errorCode}.title")
    </x-slot>

    <!-- Error page (phpeitor-ux.css .ux-error) -->
    <main class="ux-error">
        <a
            href="{{ route('shop.home.index') }}"
            class="ux-error__logo"
            aria-label="Metadatape Store"
        >
            <x-shop::brand-logo :height="24" />
        </a>

        <div class="ux-error__body">
            @if (in_array($errorCode, [403, 404]))
                @include('shop::errors.kart')
            @else
                <p class="ux-error__code" aria-hidden="true">{{ $errorCode }}</p>
            @endif

            <p class="ux-error__kicker">@lang('shop::app.ux.error.kicker', ['code' => $errorCode])</p>

            <h1 class="ux-error__title">@lang("admin::app.errors.{$errorCode}.title")</h1>

            <p class="ux-error__text">
                {{
                    $errorCode === 503 && core()->getCurrentChannel()->maintenance_mode_text != ""
                    ? core()->getCurrentChannel()->maintenance_mode_text : trans("admin::app.errors.{$errorCode}.description")
                }}
            </p>

            @if ($errorCode !== 503)
                <form
                    class="ux-error__search"
                    action="{{ route('shop.search.index') }}"
                    role="search"
                >
                    <label
                        class="sr-only"
                        for="ux-error-query"
                    >@lang('shop::app.ux.error.search')</label>

                    <input
                        id="ux-error-query"
                        type="search"
                        name="query"
                        placeholder="@lang('shop::app.ux.error.search')"
                        minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') ?: 1 }}"
                        required
                    >

                    <button type="submit">@lang('shop::app.ux.error.search-btn')</button>
                </form>

                <div class="ux-error__actions">
                    <a
                        href="{{ route('shop.home.index') }}"
                        class="primary-button"
                    >
                        @lang('shop::app.errors.go-to-home')
                    </a>
                </div>

            @endif

            {{-- Categories only on 404: a 500 may come from the database itself --}}
            @if ($errorCode === 404)
                <nav
                    class="ux-empty__chips"
                    aria-label="@lang('shop::app.ux.empty.categories')"
                >
                    @foreach (app(\Webkul\Category\Repositories\CategoryRepository::class)->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)->take(4) as $uxCategory)
                        <a href="{{ $uxCategory->url }}">{{ $uxCategory->name }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </main>
</x-shop::layouts>