@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.orders.canceled.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $order->increment_id]),
        'title'    => trans('admin::app.emails.orders.canceled.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => core()->getAdminEmailDetails()['name']]),
        'intro'    => trans('admin::app.emails.orders.canceled.greeting', ['order_id' => '<a href="' . route('admin.sales.orders.view', $order->id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($order->increment_id) . '</a>', 'created_at' => core()->formatDate($order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'admin',
        'order'   => $order,
        'items'   => $order->items,
        'qty'     => 'qty_canceled',
        'sku'     => 'ordered',
        'totals'  => $order,
        'base'    => true,
        'summary' => trans('admin::app.emails.orders.canceled.summary'),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('admin.sales.orders.view', $order->id),
        'label' => trans('shop::app.emails.layout.view-order-admin'),
    ])
@endcomponent
