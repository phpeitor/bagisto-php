@component('shop::emails.layout', ['preheader' => trans('shop::app.emails.customers.subscribed.greeting')])
    @include('shop::emails.partials.heading', [
        'kicker'   => trans('shop::app.emails.layout.kicker-news'),
        'title'    => trans('shop::app.emails.customers.subscribed.greeting'),
        'greeting' => trans('shop::app.emails.layout.hello', ['name' => ! empty($fullName) ? $fullName : $subscribersList->email]),
        'intro'    => e(trans('shop::app.emails.customers.subscribed.description')),
    ])

    <p style="margin: 22px 0 0; font-size: 13px; color: #A09C92;">
        <a href="{{ route('shop.subscription.destroy', $subscribersList->token) }}" style="color: #807D72; text-decoration: underline;">@lang('shop::app.emails.customers.subscribed.unsubscribe')</a>
    </p>
@endcomponent
