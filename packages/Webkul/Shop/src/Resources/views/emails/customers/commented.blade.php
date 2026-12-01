@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.commented.subject')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-account'),
        'title'    => trans('shop::app.emails.customers.commented.subject'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $customerNote->customer->name]),
        'intro'    => null,
    ])

    @include('shop::emails.partials.panel', ['quote' => $customerNote->note])
@endcomponent
