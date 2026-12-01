{{-- Contact form message, sent to the store inbox --}}
@component('shop::emails.layout', ['preheader' => trim(trans('shop::app.emails.contact-us.inquiry-from') . ' ' . ($contactUs['name'] ?? $contactUs['email']))])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-contact'),
        'title'    => trim(trans('shop::app.emails.contact-us.inquiry-from') . ' ' . ($contactUs['name'] ?? $contactUs['email'])),
        'greeting' => null,
        'intro'    => null,
    ])

    @include('shop::emails.partials.panel', ['quote' => $contactUs['message']])

    @include('shop::emails.partials.panel', [
        'rows' => array_filter([
            ! empty($contactUs['name']) ? [trans('shop::app.emails.layout.contact-name'), $contactUs['name']] : null,
            [trans('shop::app.emails.layout.contact-email'), $contactUs['email']],
            ! empty($contactUs['contact']) ? [trans('shop::app.emails.layout.contact-phone'), $contactUs['contact']] : null,
        ]),
    ])

    <p style="margin: 18px 0 0; font-size: 14px; line-height: 1.65; color: #5A5852;">
        @lang('shop::app.emails.contact-us.to')
        <a href="mailto:{{ $contactUs['email'] }}" style="color: #26251E; font-weight: 500; text-decoration: underline;">{{ $contactUs['email'] }}</a>,
        @lang('shop::app.emails.contact-us.reply-to-mail')

        @if (! empty($contactUs['contact']))
            @lang('shop::app.emails.contact-us.reach-via-phone')
            <a href="tel:{{ $contactUs['contact'] }}" style="color: #26251E; font-weight: 500; text-decoration: underline;">{{ $contactUs['contact'] }}</a>.
        @endif
    </p>
@endcomponent
