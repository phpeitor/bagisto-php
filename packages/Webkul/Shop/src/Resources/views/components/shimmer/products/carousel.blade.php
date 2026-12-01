<div
    class="ux-skel container mt-20 max-lg:px-8 max-md:mt-8 max-sm:mt-7 max-sm:!px-4"
    role="status"
    aria-live="polite"
>
    <span class="sr-only">@lang('shop::app.ux.loading')</span>

    <div class="flex items-center justify-between">
        <div class="grid gap-3.5">
            <span class="ux-skel__kicker shimmer block h-2.5 w-6"></span>

            <h3 class="shimmer h-8 w-[200px] max-sm:h-7"></h3>
        </div>

        <div class="flex items-center justify-between gap-8 max-lg:hidden">
            <span
                class="ux-skel__arrow shimmer inline-block h-6 w-6"
                role="presentation"
            ></span>

            <span
                class="ux-skel__arrow shimmer inline-block h-6 w-6 max-sm:hidden"
                role="presentation"
            ></span>
        </div>

        <div class="shimmer h-7 w-24 max-sm:h-5 max-sm:w-[68px] lg:hidden"></div>
    </div>

    <div class="scrollbar-hide mt-10 flex gap-8 overflow-auto pb-2.5 max-md:mt-5 max-sm:gap-4">
        <x-shop::shimmer.products.cards.grid
            class="min-w-[291px] max-md:h-fit max-md:min-w-56 max-sm:min-w-[192px]"
            :count="4"
        />
    </div>

    @if ($navigationLink)
        <a
            class="ux-skel__pill shimmer mx-auto mt-16 block h-12 w-[150.172px] rounded-2xl max-md:hidden"
            role="button"
            aria-label="Show more products"
        ></a>
    @endif
</div>
