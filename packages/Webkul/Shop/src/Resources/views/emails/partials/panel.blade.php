{{--
    Soft box with label / value rows (credentials, GDPR request, contact details…).
    $rows: [[label, value], …] — values are escaped. $title: optional heading inside the box.
    $quote: a free text shown as a quote (comments, notes, answers) — escaped, line breaks kept.
--}}
@php
    $mono = "'Geist Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 22px 0 4px;">
    <tr>
        <td style="padding: 18px 20px; background-color: #FAFAF7; border: 1px solid #EFEEE8; border-radius: 12px;">
            @if (! empty($title))
                <p style="margin: 0 0 12px; font-family: {!! $mono !!}; font-size: 10.5px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; color: #807D72;">
                    {{ $title }}
                </p>
            @endif

            @if (! empty($quote))
                <p style="margin: 0; padding-left: 14px; border-left: 3px solid #F54E00; font-size: 15px; line-height: 1.65; color: #26251E;">
                    {!! nl2br(e($quote)) !!}
                </p>
            @endif

            @foreach ($rows ?? [] as $row)
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="padding: {{ $loop->first ? '0' : '10px' }} 0 0;">
                            <div style="font-family: {!! $mono !!}; font-size: 10.5px; letter-spacing: .08em; text-transform: uppercase; color: #A09C92;">
                                {{ $row[0] }}
                            </div>

                            <div style="margin-top: 2px; font-size: 15px; font-weight: 500; color: #26251E; word-break: break-word;">
                                {{ $row[1] }}
                            </div>
                        </td>
                    </tr>
                </table>
            @endforeach
        </td>
    </tr>
</table>
