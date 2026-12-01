@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.orders.commented.subject')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-order', ['id' => $comment->order->increment_id]),
        'title'    => trans('shop::app.emails.orders.commented.subject'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $comment->order->customer_full_name]),
        'intro'    => trans('shop::app.emails.orders.commented.title', ['order_id' => '<a href="' . route('shop.customers.account.orders.view', $comment->order_id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">#' . e($comment->order->increment_id) . '</a>', 'created_at' => core()->formatDate($comment->order->created_at, 'Y-m-d H:i:s')]),
    ])

    @include('shop::emails.partials.panel', ['quote' => $comment->comment])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $comment->order_id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
