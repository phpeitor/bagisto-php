{{-- Complaints book (Libro de Reclamaciones): copy of the claim for the consumer --}}
@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.complaint-book.subject', ['correlative' => $complaint->correlative])])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-complaint'),
        'title'    => trans('shop::app.emails.complaint-book.subject', ['correlative' => $complaint->correlative]),
        'greeting' => trans('shop::app.emails.complaint-book.greeting', ['name' => $complaint->first_name]),
        'intro'    => trans('shop::app.emails.complaint-book.confirmation', ['correlative' => e($complaint->correlative)]),
    ])

    @include('shop::emails.partials.panel', [
        'title' => trans('shop::app.complaint-book.create.consumer-section'),
        'rows'  => array_filter([
            [trans('shop::app.complaint-book.create.last-name') . ' / ' . trans('shop::app.complaint-book.create.first-name'), $complaint->last_name . ', ' . $complaint->first_name],
            [trans('shop::app.complaint-book.create.document-type'), strtoupper($complaint->document_type) . ' ' . $complaint->document_number],
            [trans('shop::app.complaint-book.create.address'), $complaint->address],
            $complaint->phone ? [trans('shop::app.complaint-book.create.phone'), $complaint->phone] : null,
            [trans('shop::app.complaint-book.create.email'), $complaint->email],
        ]),
    ])

    @include('shop::emails.partials.panel', [
        'title' => trans('shop::app.complaint-book.create.good-section'),
        'rows'  => [
            [
                trans('shop::app.complaint-book.create.good-type'),
                $complaint->good_type === 'producto'
                    ? trans('shop::app.complaint-book.create.good-type-product')
                    : trans('shop::app.complaint-book.create.good-type-service'),
            ],
            [trans('shop::app.complaint-book.create.good-description'), $complaint->good_description],
            [trans('shop::app.complaint-book.create.claimed-amount'), $complaint->claimed_amount !== null ? 'S/ ' . number_format($complaint->claimed_amount, 2) : '—'],
        ],
    ])

    @include('shop::emails.partials.panel', [
        'title' => trans('shop::app.complaint-book.create.claim-section'),
        'rows'  => [
            [
                trans('shop::app.complaint-book.create.type'),
                $complaint->type === 'reclamo'
                    ? trans('shop::app.complaint-book.create.type-claim')
                    : trans('shop::app.complaint-book.create.type-complaint'),
            ],
            [trans('shop::app.complaint-book.create.detail'), $complaint->detail],
            [trans('shop::app.complaint-book.create.request'), $complaint->request],
        ],
    ])

    <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.65; color: #5A5852;">
        @lang('shop::app.emails.complaint-book.response-time')
    </p>
@endcomponent
