@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.registration.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-account'),
        'title'    => trans('shop::app.emails.customers.registration.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $customer->name]),
        'intro'    => e(trans('shop::app.emails.customers.registration.credentials-description')),
    ])

    @include('shop::emails.partials.panel', [
        'rows' => [
            [trans('shop::app.emails.customers.registration.username-email'), $customer->email],
            [trans('shop::app.emails.customers.registration.password'), $password],
        ],
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customer.session.index'),
        'label' => trans('shop::app.emails.customers.registration.sign-in'),
    ])
@endcomponent
