{{--
    Top-bar offer (desktop top bar and the strip above the mobile header).
    Text, link and coupon come from Configuration › General › Content › Header offer;
    the coupon must exist in a cart rule to discount. Styles: .ux-offer (phpeitor-ux.css).
--}}
@php
    $offerTitle = core()->getConfigData('general.content.header_offer.title');
    $offerCoupon = trim((string) core()->getConfigData('general.content.header_offer.coupon_code'));
    $offerLink = core()->getConfigData('general.content.header_offer.redirection_link');
    $offerLinkTitle = core()->getConfigData('general.content.header_offer.redirection_title');
@endphp

@if ($offerTitle || $offerCoupon)
    <p
        {{ $attributes->merge(['class' => 'ux-offer']) }}
        v-pre
    >
        <span class="ux-offer__text">{{ $offerTitle }}</span>

        @if ($offerCoupon)
            <button
                type="button"
                class="ux-offer__coupon"
                data-ux-coupon="{{ $offerCoupon }}"
                data-copied="@lang('shop::app.ux.offer.copied')"
                aria-label="@lang('shop::app.ux.offer.copy'): {{ $offerCoupon }}"
            >
                <span class="ux-offer__code">{{ $offerCoupon }}</span>

                <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="5" y="5" width="8.5" height="8.5" rx="1.6" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M3 10.5V3.6C3 3 3.5 2.5 4.1 2.5H10.5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
            </button>
        @endif

        @if ($offerLink && $offerLinkTitle)
            <a href="{{ $offerLink }}" class="ux-offer__link">{{ $offerLinkTitle }}</a>
        @endif
    </p>
@endif
