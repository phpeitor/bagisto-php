@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.verification.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-account'),
        'title'    => trans('shop::app.emails.customers.verification.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $customer->name]),
        'intro'    => e(trans('shop::app.emails.customers.verification.description')),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.verify', $customer->token),
        'label' => trans('shop::app.emails.customers.verification.verify-email'),
        'fallback' => true,
    ])
@endcomponent
