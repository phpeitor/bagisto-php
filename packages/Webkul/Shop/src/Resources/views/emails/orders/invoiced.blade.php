@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.orders.invoiced.title')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $invoice->order->increment_id]),
        'title'    => trans('shop::app.emails.orders.invoiced.title'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $invoice->order->customer_full_name]),
        'intro'    => trans('shop::app.emails.orders.invoiced.greeting', ['invoice_id' => $invoice->increment_id, 'order_id' => '<a href="' . route('shop.customers.account.orders.view', $invoice->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($invoice->order->increment_id) . '</a>', 'created_at' => core()->formatDate($invoice->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.order', [
        'ns'      => 'shop',
        'order'   => $invoice->order,
        'items'   => $invoice->items,
        'qty'     => 'qty',
        'sku'     => 'ordered',
        'totals'  => $invoice,
        'base'    => false,
        'summary' => trans('shop::app.emails.orders.invoiced.summary'),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $invoice->order_id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
