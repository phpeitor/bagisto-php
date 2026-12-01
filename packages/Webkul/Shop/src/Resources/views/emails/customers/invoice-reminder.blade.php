@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.reminder.subject')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-invoice', ['id' => $invoice->increment_id]),
        'title'    => trans('shop::app.emails.customers.reminder.subject'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $invoice->order->customer_full_name]),
        'intro'    => e(trans('shop::app.emails.customers.reminder.invoice-overdue')),
    ])

    <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.65; color: #5A5852;">
        @lang('shop::app.emails.customers.reminder.already-paid')
    </p>

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.account.orders.view', $invoice->order_id),
        'label' => trans('shop::app.emails.layout.view-order'),
    ])
@endcomponent
