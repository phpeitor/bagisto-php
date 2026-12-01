@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.orders.inventory-source.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $shipment->order->increment_id]),
        'title'    => trans('admin::app.emails.orders.inventory-source.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $shipment->inventory_source->contact_name]),
        'intro'    => trans('admin::app.emails.orders.inventory-source.greeting', ['invoice_id' => $shipment->increment_id, 'order_id' => '<a href="' . route('admin.sales.orders.view', $shipment->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($shipment->order->increment_id) . '</a>', 'created_at' => core()->formatDate($shipment->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'admin',
        'order'   => $shipment->order,
        'items'   => $shipment->items,
        'qty'     => 'qty',
        'sku'     => 'item',
        'totals'  => null,
        'base'    => true,
        'summary' => trans('admin::app.emails.orders.inventory-source.summary'),
        'shipment' => $shipment,
    ])
@endcomponent
