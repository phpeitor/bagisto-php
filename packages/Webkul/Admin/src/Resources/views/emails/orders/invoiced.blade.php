@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.orders.invoiced.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $invoice->order->increment_id]),
        'title'    => trans('admin::app.emails.orders.invoiced.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => core()->getAdminEmailDetails()['name']]),
        'intro'    => trans('admin::app.emails.orders.invoiced.greeting', ['invoice_id' => $invoice->increment_id, 'order_id' => '<a href="' . route('admin.sales.orders.view', $invoice->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($invoice->order->increment_id) . '</a>', 'created_at' => core()->formatDate($invoice->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'admin',
        'order'   => $invoice->order,
        'items'   => $invoice->items,
        'qty'     => 'qty',
        'sku'     => 'ordered',
        'totals'  => $invoice,
        'base'    => true,
        'summary' => trans('admin::app.emails.orders.invoiced.summary'),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('admin.sales.orders.view', $invoice->order_id),
        'label' => trans('shop::app.emails.layout.view-order-admin'),
    ])
@endcomponent
