{{-- Reset password (customer). Pieces: shop::emails.partials.* --}}
@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.forgot-password.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-security'),
        'title'    => trans('shop::app.emails.customers.forgot-password.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $userName]),
        'intro'    => e(trans('shop::app.emails.customers.forgot-password.description')),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('shop.customers.reset_password.create', array_filter(['token' => $token, 'email' => $email ?? null])),
        'label' => trans('shop::app.emails.customers.forgot-password.reset-password'),
        'fallback' => true,
    ])
@endcomponent
