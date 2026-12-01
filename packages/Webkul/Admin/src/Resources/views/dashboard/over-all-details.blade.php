<!-- Over Details Vue Component -->
<v-dashboard-overall-details>
    <!-- Shimmer -->
    <x-admin::shimmer.dashboard.over-all-details />
</v-dashboard-overall-details>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-dashboard-overall-details-template"
    >
        <!-- Shimmer -->
        <template v-if="isLoading">
            <x-admin::shimmer.dashboard.over-all-details />
        </template>

        <!-- Total Sales Section -->
        <template v-else>
            <div class="ux-kpis ux-kpis--5">
                @include('admin::dashboard.partials.kpi', ['featured' => true, 'stat' => 'report.statistics.total_sales', 'value' => 'report.statistics.total_sales.formatted_total', 'label' => trans('admin::app.dashboard.index.total-sales'), 'icon' => 'icon-sales', 'compare' => trans('admin::app.dashboard.ux.vs-previous')])

                @include('admin::dashboard.partials.kpi', ['stat' => 'report.statistics.total_orders', 'value' => 'report.statistics.total_orders.current', 'label' => trans('admin::app.dashboard.index.total-orders'), 'icon' => 'icon-cart', 'compare' => trans('admin::app.dashboard.ux.vs-previous')])

                @include('admin::dashboard.partials.kpi', ['stat' => 'report.statistics.total_customers', 'value' => 'report.statistics.total_customers.current', 'label' => trans('admin::app.dashboard.index.total-customers'), 'icon' => 'icon-customer-2', 'compare' => trans('admin::app.dashboard.ux.vs-previous')])

                @include('admin::dashboard.partials.kpi', ['stat' => 'report.statistics.avg_sales', 'value' => 'report.statistics.avg_sales.formatted_total', 'label' => trans('admin::app.dashboard.index.average-sale'), 'icon' => 'icon-report', 'compare' => trans('admin::app.dashboard.ux.vs-previous')])

                @include('admin::dashboard.partials.kpi', ['stat' => 'report.statistics.total_unpaid_invoices', 'value' => 'report.statistics.total_unpaid_invoices.formatted_total', 'label' => trans('admin::app.dashboard.index.total-unpaid-invoices'), 'icon' => 'icon-information', 'note' => trans('admin::app.dashboard.ux.pending-collection')])
            </div>
        </template>
    </script>

    <script type="module">
        app.component('v-dashboard-overall-details', {
            template: '#v-dashboard-overall-details-template',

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

                    filters.type = 'over-all';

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