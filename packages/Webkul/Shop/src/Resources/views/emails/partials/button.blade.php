{{--
    Ink pill button that survives Outlook (the colour sits on the cell, not only on the link).
    $href, $label. $fallback = true prints the plain link underneath, for clients that block buttons.
--}}
@php
    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
@endphp

<table role="presentation" cellpadding="0" cellspacing="0" border="0" class="em-btn" style="margin: 26px 0 6px;">
    <tr>
        <td align="center" bgcolor="#26251E" style="border-radius: 999px; background-color: #26251E;">
            <a
                href="{{ $href }}"
                target="_blank"
                style="display: inline-block; padding: 13px 28px; border-radius: 999px; font-family: {!! $font !!}; font-size: 14.5px; font-weight: 500; line-height: 1.2; color: #FFFFFF; text-decoration: none;"
            >{{ $label }} &rarr;</a>
        </td>
    </tr>
</table>

@if (! empty($fallback))
    <p style="margin: 14px 0 0; font-size: 12.5px; line-height: 1.55; color: #A09C92;">
        @lang('shop::app.emails.layout.button-fallback')<br>
        <a href="{{ $href }}" style="color: #807D72; text-decoration: underline; word-break: break-all;">{{ $href }}</a>
    </p>
@endif
