<!-- Stock Threshold Products Vue Component -->
<v-dashboard-stock-threshold-products>
    <!-- Shimmer -->
    <x-admin::shimmer.dashboard.stock-threshold-products />
</v-dashboard-stock-threshold-products>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-dashboard-stock-threshold-products-template"
    >
        <!-- Shimmer -->
        <template v-if="isLoading">
            <x-admin::shimmer.dashboard.stock-threshold-products />
        </template>

        <!-- Total Sales Section -->
        <template v-else>
            <!-- Stock Threshold Products: compact table, lowest stock first (admin-ux.css) -->
            <div
                class="ux-table-card"
                v-if="report.statistics.length"
            >
                <table class="ux-table">
                    <thead>
                        <tr>
                            <th scope="col">@lang('admin::app.dashboard.ux.col-product')</th>
                            <th scope="col" class="ux-num">@lang('admin::app.dashboard.ux.col-price')</th>
                            <th scope="col" class="ux-num">@lang('admin::app.dashboard.ux.col-stock')</th>
                            <th scope="col"><span class="sr-only">@lang('admin::app.dashboard.ux.col-actions')</span></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="product in [...report.statistics].sort((a, b) => Number(a.total_qty) - Number(b.total_qty))"
                            :key="product.id"
                        >
                            <td>
                                <div class="ux-table__product">
                                    <img
                                        v-if="product.image"
                                        class="ux-table__thumb"
                                        :src="product.image"
                                        alt=""
                                        loading="lazy"
                                    >

                                    <span v-else class="ux-table__thumb ux-table__thumb--empty icon-image" aria-hidden="true"></span>

                                    <span class="ux-table__names">
                                        <a
                                            class="ux-table__name"
                                            :href="'{{ route('admin.catalog.products.edit', ':replace') }}'.replace(':replace', product.id)"
                                            v-text="product.name"
                                        ></a>

                                        <span class="ux-table__sku" v-text="product.sku"></span>
                                    </span>
                                </div>
                            </td>

                            <td class="ux-num" v-text="product.formatted_price"></td>

                            <td class="ux-num">
                                <span
                                    class="ux-pill"
                                    :class="Number(product.total_qty) <= {{ (int) core()->getConfigData('catalog.inventory.stock_options.out_of_stock_threshold') }} ? 'ux-pill--bad' : (Number(product.total_qty) < 10 ? 'ux-pill--warn' : 'ux-pill--ok')"
                                    v-text="product.total_qty"
                                ></span>
                            </td>

                            <td class="ux-table__action">
                                <a
                                    :href="'{{ route('admin.catalog.products.edit', ':replace') }}'.replace(':replace', product.id)"
                                    :aria-label="'@lang('admin::app.dashboard.ux.edit') ' + product.name"
                                >
                                    @lang('admin::app.dashboard.ux.edit')
                                    <span class="icon-sort-right rtl:icon-sort-left" aria-hidden="true"></span>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Empty: nothing under the threshold -->
            <div class="ux-empty-mini" v-else>
                <span class="ux-empty-mini__icon icon-done" aria-hidden="true"></span>

                <div>
                    <p class="ux-empty-mini__title">@lang('admin::app.dashboard.index.empty-threshold')</p>

                    <p class="ux-empty-mini__text">@lang('admin::app.dashboard.index.empty-threshold-description')</p>
                </div>
            </div>
        </template>
    </script>

    <script type="module">
        app.component('v-dashboard-stock-threshold-products', {
            template: '#v-dashboard-stock-threshold-products-template',

            data() {
                return {
                    report: [],

                    isLoading: true,
                }
            },

            mounted() {
                this.getStats({});

                this.$emitter.on('reporting-filter-updated', this.getStats);
            },

            methods: {
                getStats(filters) {
                    this.isLoading = true;

                    var filters = Object.assign({}, filters);

                    filters.type = 'stock-threshold-products';

                    this.$axios.get("{{ route('admin.dashboard.stats') }}", {
                            params: filters
                        })
                        .then(response => {
                            this.report = response.data;

                            this.isLoading = false;
                        })
                        .catch(error => {});
                }
            }
        });
    </script>
@endPushOnce