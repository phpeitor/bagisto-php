@component('shop::emails.layout', ['preheader' => $gdprRequest->type == 'update' ? trans('shop::app.emails.customers.gdpr.new-request.update-summary') : trans('shop::app.emails.customers.gdpr.new-request.delete-summary')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-privacy'),
        'title'    => $gdprRequest->type == 'update' ? trans('shop::app.emails.customers.gdpr.new-request.update-summary') : trans('shop::app.emails.customers.gdpr.new-request.delete-summary'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => $gdprRequest->customer->name]),
        'intro'    => null,
    ])

    @include('shop::emails.partials.panel', [
        'rows' => array_filter([
            [rtrim(trans('shop::app.emails.customers.gdpr.new-request.request-type'), ' :'), (Lang::has('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->type) ? trans('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->type) : ucfirst($gdprRequest->type))],
            [rtrim(trans('shop::app.emails.customers.gdpr.new-request.request-status'), ' :'), (Lang::has('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->status) ? trans('shop::app.customers.account.gdpr.index.datagrid.' . $gdprRequest->status) : ucfirst($gdprRequest->status))],
            $gdprRequest->message ? [rtrim(trans('shop::app.emails.customers.gdpr.new-request.message'), ' :'), $gdprRequest->message] : null,
        ]),
    ])
@endcomponent
