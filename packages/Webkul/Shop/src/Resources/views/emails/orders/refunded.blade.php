@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.orders.refunded.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $refund->order->increment_id]),
        'title'    => trans('shop::app.emails.orders.refunded.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $refund->order->customer_full_name]),
        'intro'    => trans('shop::app.emails.orders.refunded.greeting', ['invoice_id' => $refund->increment_id, 'order_id' => '<a href="' . route('shop.customers.account.orders.view', $refund->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($refund->order->increment_id) . '</a>', 'created_at' => core()->formatDate($refund->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'shop',
        'order'   => $refund->order,
        'items'   => $refund->items,
        'qty'     => 'qty',
        'sku'     => null,
        'totals'  => $refund,
        'base'    => false,
        'summary' => trans('shop::app.emails.orders.refunded.summary'),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $refund->order_id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
