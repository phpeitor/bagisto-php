@component('admin::emails.layout', ['preheader' => trans('admin::app.emails.customers.gdpr.status-update.summary')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-privacy'),
        'title'    => trans('admin::app.emails.customers.gdpr.status-update.summary'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => core()->getAdminEmailDetails()['name']]),
        'intro'    => null,
    ])

    @include('shop::emails.partials.panel', [
        'rows' => array_filter([
            [rtrim(trans('admin::app.emails.customers.gdpr.status-update.request-type'), ' :'), (Lang::has('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->type) ? trans('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->type) : ucfirst($gdprRequest->type))],
            [rtrim(trans('admin::app.emails.customers.gdpr.status-update.request-status'), ' :'), (Lang::has('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->status) ? trans('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->status) : ucfirst($gdprRequest->status))],
            $gdprRequest->message ? [rtrim(trans('admin::app.emails.customers.gdpr.status-update.message'), ' :'), $gdprRequest->message] : null,
        ]),
    ])

    @include('shop::emails.partials.button', [
        'href'  => route('admin.customers.gdpr.index'),
        'label' => trans('shop::app.emails.layout.view-request'),
    ])
@endcomponent
