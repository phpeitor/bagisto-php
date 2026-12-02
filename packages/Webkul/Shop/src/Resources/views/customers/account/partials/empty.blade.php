{{--
    Empty state for the account pages (public/ux/cuenta-ux.css .ac-empty).
    @include('shop::customers.account.partials.empty', [
        'icon'  => 'address|heart|star',
        'title' => '…',
        'text'  => '…',             // optional
        'cta'   => ['url' => …, 'label' => …], // optional
    ])
--}}
@php
    $acEmptyIcons = [
        'address' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'heart'   => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
        'star'    => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>',
    ];
@endphp

<div class="ac-empty ac-empty--big" role="status">
    <span class="ac-empty__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $acEmptyIcons[$icon] ?? $acEmptyIcons['star'] !!}</svg>
    </span>

    <p class="ac-empty__title">{{ $title }}</p>

    @isset($text)
        <p>{{ $text }}</p>
    @endisset

    @isset($cta)
        <a href="{{ $cta['url'] }}" class="ac-btn">{{ $cta['label'] }}</a>
    @endisset
</div>
