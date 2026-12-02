@php
    $a = 'shop::app.ux.account.';

    $customer = auth()->guard('customer')->user();

    $acOrders = $customer->orders()->latest()->take(3)->get();

    $acStats = [
        [
            'label' => trans($a.'stat-orders'),
            'value' => $customer->orders()->count(),
            'url'   => route('shop.customers.account.orders.index'),
            'icon'  => '<path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
        ],
        [
            'label' => trans($a.'stat-downloads'),
            'value' => \Webkul\Sales\Models\DownloadableLinkPurchased::where('customer_id', $customer->id)->where('status', 'available')->count(),
            'url'   => route('shop.customers.account.downloadable_products.index'),
            'icon'  => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
        ],
        [
            'label' => trans($a.'stat-wishlist'),
            'value' => $customer->wishlist_items()->count(),
            'url'   => route('shop.customers.account.wishlist.index'),
            'icon'  => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
        ],
        [
            'label' => trans($a.'stat-addresses'),
            'value' => $customer->addresses()->count(),
            'url'   => route('shop.customers.account.addresses.index'),
            'icon'  => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        ],
    ];

    $acHour = (int) now()->format('G');
    $acGreeting = $acHour < 12 ? 'morning' : ($acHour < 19 ? 'afternoon' : 'evening');
@endphp

<x-shop::layouts.account>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.ux.account.title')
    </x-slot>

    <!-- Breadcrumbs -->
    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        @section('breadcrumbs')
            <x-shop::breadcrumbs name="account" />
        @endSection
    @endif

    <div class="ac-side">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="flex-auto ac-home">
        <!-- Welcome -->
        <section class="ac-hero">
            <div>
                <p class="ac-hero__kicker">@lang($a.'greeting-'.$acGreeting)</p>

                <h1 class="ac-hero__title" v-pre>{{ $customer->first_name }}</h1>

                <p class="ac-hero__lead">@lang($a.'lead')</p>
            </div>

            <a
                href="{{ route('shop.home.index') }}"
                class="ac-hero__cta"
            >
                @lang($a.'explore')

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </section>

        <!-- Numbers -->
        <ul class="ac-stats">
            @foreach ($acStats as $stat)
                <li style="--i: {{ $loop->index }}">
                    <a href="{{ $stat['url'] }}">
                        <span class="ac-stats__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $stat['icon'] !!}</svg>
                        </span>

                        <span
                            class="ac-stats__value"
                            data-ac-count="{{ $stat['value'] }}"
                        >{{ $stat['value'] }}</span>

                        <span class="ac-stats__label">{{ $stat['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <!-- Recent orders -->
        <section class="ac-block">
            <div class="ac-block__head">
                <h2>@lang($a.'recent')</h2>

                @if ($acOrders->count())
                    <a href="{{ route('shop.customers.account.orders.index') }}">@lang($a.'see-all')</a>
                @endif
            </div>

            @if ($acOrders->count())
                <ul class="ac-orders">
                    @foreach ($acOrders as $order)
                        @php
                            $acStatusKey = 'shop::app.customers.account.orders.status.options.'.str_replace('_', '-', $order->status);
                        @endphp

                        <li>
                            <a href="{{ route('shop.customers.account.orders.view', $order->id) }}">
                                <span class="ac-orders__id">#{{ $order->increment_id }}</span>

                                <span class="ac-orders__date">{{ core()->formatDate($order->created_at, 'd M Y') }}</span>

                                <span class="ac-pill ac-pill--{{ $order->status }}">
                                    {{ \Illuminate\Support\Facades\Lang::has($acStatusKey) ? trans($acStatusKey) : $order->status_label }}
                                </span>

                                <span class="ac-orders__total">{{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}</span>

                                <span class="icon-arrow-right rtl:icon-arrow-left ac-orders__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="ac-empty">
                    <p>@lang($a.'no-orders')</p>

                    <a href="{{ route('shop.home.index') }}" class="ac-btn">@lang($a.'explore')</a>
                </div>
            @endif
        </section>
    </div>

    @push('scripts')
        <script>
            /* Count the numbers up once (≈ 700 ms); respects reduced motion. */
            window.addEventListener('load', function () {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }

                setTimeout(function () {
                    document.querySelectorAll('[data-ac-count]').forEach(function (node) {
                        var target = parseInt(node.dataset.acCount, 10) || 0;

                        if (! target) {
                            return;
                        }

                        var start = performance.now();

                        (function step(now) {
                            var t = Math.min(1, (now - start) / 700);

                            node.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));

                            if (t < 1) {
                                requestAnimationFrame(step);
                            }
                        })(start);
                    });
                }, 120);
            });
        </script>
    @endpush
</x-shop::layouts.account>
