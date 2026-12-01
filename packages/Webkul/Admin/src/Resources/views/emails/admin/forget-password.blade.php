@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.admin.forgot-password.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-admin'),
        'title'    => trans('admin::app.emails.admin.forgot-password.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $userName]),
        'intro'    => e(trans('admin::app.emails.admin.forgot-password.description')),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('admin.reset_password.create', $token),
        'label' => trans('admin::app.emails.admin.forgot-password.reset-password'),
        'fallback' => true,
    ])
@endcomponent
