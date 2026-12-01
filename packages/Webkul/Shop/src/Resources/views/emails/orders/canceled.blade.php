@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.orders.canceled.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $order->increment_id]),
        'title'    => trans('shop::app.emails.orders.canceled.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $order->customer_full_name]),
        'intro'    => trans('shop::app.emails.orders.canceled.greeting', ['order_id' => '<a href="' . route('shop.customers.account.orders.view', $order->id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($order->increment_id) . '</a>', 'created_at' => core()->formatDate($order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'shop',
        'order'   => $order,
        'items'   => $order->items,
        'qty'     => 'qty_canceled',
        'sku'     => 'ordered',
        'totals'  => $order,
        'base'    => false,
        'summary' => trans('shop::app.emails.orders.canceled.summary'),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $order->id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
