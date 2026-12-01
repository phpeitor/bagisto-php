@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.update-password.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-security'),
        'title'    => trans('shop::app.emails.customers.update-password.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $customer->name]),
        'intro'    => e(trans('shop::app.emails.customers.update-password.description')),
    ])
@endcomponent
