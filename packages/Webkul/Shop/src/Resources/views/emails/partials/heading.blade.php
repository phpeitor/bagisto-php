{{--
    Top of every email: mono kicker, big title, greeting and an intro line.
    $kicker, $title: plain text. $greeting: plain text. $intro: may carry HTML from the
    translation (order links), so it is printed raw — never pass user input in it.
--}}
@php
    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $mono = "'Geist Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";
@endphp

@if (! empty($kicker))
    <p style="margin: 0 0 12px; font-family: {!! $mono !!}; font-size: 11px; font-weight: 500; letter-spacing: .12em; text-transform: uppercase; color: #D04200;">
        {{ $kicker }}
    </p>
@endif

@if (! empty($title))
    <h1 class="em-title" style="margin: 0 0 22px; font-family: {!! $font !!}; font-size: 28px; font-weight: 500; line-height: 1.15; letter-spacing: -.02em; color: #26251E;">
        {{ $title }}
    </h1>
@endif

@if (! empty($greeting))
    <p style="margin: 0 0 10px; font-size: 15.5px; font-weight: 500; color: #26251E;">
        {{ $greeting }}
    </p>
@endif

@if (! empty($intro))
    <p style="margin: 0 0 6px; font-size: 15px; line-height: 1.65; color: #5A5852;">
        {!! $intro !!}
    </p>
@endif
