@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.orders.shipped.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $shipment->order->increment_id]),
        'title'    => trans('shop::app.emails.orders.shipped.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $shipment->order->customer_full_name]),
        'intro'    => trans('shop::app.emails.orders.shipped.greeting', ['invoice_id' => $shipment->increment_id, 'order_id' => '<a href="' . route('shop.customers.account.orders.view', $shipment->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($shipment->order->increment_id) . '</a>', 'created_at' => core()->formatDate($shipment->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'shop',
        'order'   => $shipment->order,
        'items'   => $shipment->items,
        'qty'     => 'qty',
        'sku'     => 'item',
        'totals'  => null,
        'base'    => false,
        'summary' => trans('shop::app.emails.orders.shipped.summary'),
        'shipment' => $shipment,
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $shipment->order_id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
