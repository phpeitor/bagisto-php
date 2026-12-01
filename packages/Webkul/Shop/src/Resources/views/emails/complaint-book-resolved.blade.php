@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.complaint-book.resolved-subject', ['correlative' => $complaint->correlative])])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-complaint'),
        'title'    => trans('shop::app.emails.complaint-book.resolved-subject', ['correlative' => $complaint->correlative]),
        'greeting' => trans('shop::app.emails.complaint-book.greeting', ['name' => $complaint->first_name]),
        'intro'    => trans('shop::app.emails.complaint-book.resolved-intro', ['correlative' => e($complaint->correlative)]),
    ])

    @if ($complaint->admin_notes)
        @include('shop::emails.partials.panel', [
            'title' => trans('shop::app.emails.complaint-book.resolved-response'),
            'quote' => $complaint->admin_notes,
        ])
    @endif

    <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.65; color: #5A5852;">
        @lang('shop::app.emails.complaint-book.resolved-footer')
    </p>
@endcomponent
