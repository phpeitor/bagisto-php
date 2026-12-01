@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.customers.registration.subject')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-admin'),
        'title'    => trans('admin::app.emails.customers.registration.subject'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => core()->getAdminEmailDetails()['name']]),
        'intro'    => trans('admin::app.emails.customers.registration.greeting', ['customer_name' => '<a href="' . route('admin.customers.customers.view', $customer->id) . '" style="color: #26251E; font-weight: 500; text-decoration: underline;">' . e($customer->name) . '</a>']),
    ])

    <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.65; color: #5A5852;">
        @lang('admin::app.emails.customers.registration.description')
    </p>

    @include('shop::emails.partials.button', [
        'href'  => route('admin.customers.customers.view', $customer->id),
        'label' => trans('shop::app.emails.layout.view-customer'),
    ])
@endcomponent
