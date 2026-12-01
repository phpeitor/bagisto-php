<x-shop::layouts.account>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.account.downloadable-products.name')
    </x-slot>

    <!-- Breadcrumbs -->
    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        @section('breadcrumbs')
            <x-shop::breadcrumbs name="downloadable-products" />
        @endSection
    @endif

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="mx-4 flex-auto max-md:mx-6 max-sm:mx-4">
        <div class="mb-8 flex items-center max-md:mb-5">
            <!-- Back Button -->
            <a
                class="grid md:hidden"
                href="{{ route('shop.customers.account.index') }}"
            >
                <span class="icon-arrow-left rtl:icon-arrow-right text-2xl"></span>
            </a>

            <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 md:ltr:ml-0 rtl:mr-2.5 md:rtl:mr-0">
                @lang('shop::app.customers.account.downloadable-products.name')
            </h2>
        </div>

        {!! view_render_event('bagisto.shop.customers.account.downloadable_products.list.before') !!}

        <!-- One card per purchased file (all screen sizes). Styles: public/ux/cuenta-ux.css (.dl-*) -->
        <x-shop::datagrid :src="route('shop.customers.account.downloadable_products.index')">
            <template #header="{ isLoading, available, applied, selectAll, sort, performAction }">
                <div class="hidden"></div>
            </template>

            <template #body="{ isLoading, available, applied, selectAll, sort, performAction }">
                <template v-if="isLoading">
                    <div class="dl-grid">
                        <div class="dl-card dl-card--ghost" v-for="n in 3" :key="n"></div>
                    </div>
                </template>

                <template v-else>
                    <div
                        class="dl-grid"
                        v-if="available.records.length"
                    >
                        <article
                            class="dl-card"
                            v-for="(record, index) in available.records"
                            :key="record.id ?? index"
                            :style="{ '--i': index }"
                            :class="{ 'is-ready': String(record.status).includes('label-active') }"
                        >
                            <span class="dl-card__file" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5"/><path d="M9 14h6M9 17h4"/></svg>
                            </span>

                            <div class="dl-card__body">
                                <p
                                    class="dl-card__name"
                                    v-text="String(record.product_name).replace(/<[^>]*>/g, '')"
                                ></p>

                                <p class="dl-card__meta">
                                    @lang('shop::app.customers.account.downloadable-products.orderId') #@{{ record.increment_id }} · @{{ record.created_at }}
                                </p>

                                <div class="dl-card__row">
                                    <span v-html="record.status"></span>

                                    <span class="dl-card__left">
                                        @lang('shop::app.ux.account.downloads-left'): <b>@{{ record.remaining_downloads }}</b>
                                    </span>
                                </div>
                            </div>

                            <a
                                class="dl-card__btn"
                                v-if="String(record.status).includes('label-active')"
                                :href="'{{ route('shop.customers.account.downloadable_products.download', '__ID__') }}'.replace('__ID__', record.id)"
                                target="_blank"
                                rel="noopener"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>

                                @lang('shop::app.ux.account.download')
                            </a>

                            <span
                                class="dl-card__wait"
                                v-else
                            >
                                @lang('shop::app.ux.account.download-wait')
                            </span>
                        </article>
                    </div>

                    <div
                        class="ac-empty ac-empty--big"
                        v-else
                    >
                        <span class="ac-empty__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
                        </span>

                        <p class="ac-empty__title">@lang('shop::app.customers.account.downloadable-products.empty-product')</p>

                        <p>@lang('shop::app.ux.account.downloads-empty')</p>

                        <a href="{{ route('shop.home.index') }}" class="ac-btn">@lang('shop::app.ux.account.explore')</a>
                    </div>
                </template>
            </template>
        </x-shop::datagrid>

        {!! view_render_event('bagisto.shop.customers.account.downloadable_products.list.after') !!}

    </div>

    @push('scripts')
        <script type="module">
            /**
             * Downloads open in a new tab (target="_blank"), so the "Remaining
             * Downloads" grid on this tab has no way to know a download just
             * happened. Refresh it when the user comes back to this tab.
             */
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    window.app.config.globalProperties.$emitter.emit('datagrid:refresh');
                }
            });
        </script>
    @endpush
</x-shop::layouts.account>