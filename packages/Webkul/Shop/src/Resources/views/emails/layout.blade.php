{{--
    Email layout shared by the store and admin emails (admin::emails.layout wraps this one).
    Same look as metadatape.com: bone background, white card with a hairline, ink pill buttons,
    Geist when the client loads web fonts (Apple Mail, iOS) and system sans everywhere else.
    Tables + inline styles only, so Gmail and Outlook keep the layout (no flex / grid).
    Pieces for the body live in shop::emails.partials.* (heading, button, panel, order).

    Optional data: $ns ('shop' | 'admin', footer texts), $preheader (inbox preview line).
--}}
@php
    $ns = $ns ?? 'shop';

    $contact = $ns === 'admin'
        ? core()->getAdminEmailDetails()
        : core()->getContactEmailDetails();

    $storeName = core()->getCurrentChannel()?->name ?: config('app.name');

    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $mono = "'Geist Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="x-apple-disable-message-reformatting">
        <meta name="color-scheme" content="light">
        <meta name="supported-color-schemes" content="light">

        <title>{{ $storeName }}</title>

        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@500&display=swap" rel="stylesheet">

        <style>
            body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; }
            table { border-collapse: collapse; }
            img { border: 0; line-height: 100%; outline: none; text-decoration: none; }
            a { color: #26251E; }

            @media only screen and (max-width: 620px) {
                .em-pad { padding-left: 22px !important; padding-right: 22px !important; }
                .em-card { padding: 28px 22px !important; border-radius: 14px !important; }
                .em-title { font-size: 25px !important; }
                .em-col { display: block !important; width: 100% !important; padding: 0 0 18px !important; }
                .em-col-box { display: block !important; width: 100% !important; padding: 16px 18px 4px !important; }
                .em-hide { display: none !important; }
                .em-btn a { display: block !important; text-align: center !important; }
            }
        </style>
    </head>

    <body style="margin: 0; padding: 0; background-color: #F2F1EC;">
        {{-- Inbox preview text --}}
        @if (! empty($preheader))
            <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all; font-size: 1px; line-height: 1px; color: #F2F1EC;">
                {{ $preheader }}&#847; &#847; &#847; &#847; &#847; &#847; &#847; &#847;
            </div>
        @endif

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F1EC;">
            <tr>
                <td align="center" class="em-pad" style="padding: 36px 24px 40px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; width: 100%;">
                        <!-- Header -->
                        <tr>
                            <td style="padding: 0 4px 22px;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td valign="middle">
                                            <a href="{{ route('shop.home.index') }}" style="text-decoration: none;">
                                                <img
                                                    src="{{ asset('media/email/logo.png') }}"
                                                    alt="{{ $storeName }}"
                                                    width="180"
                                                    height="21"
                                                    style="display: block; width: 180px; height: 21px;"
                                                >
                                            </a>
                                        </td>

                                        <td align="right" valign="middle" style="font-family: {!! $mono !!}; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: #807D72;">
                                            {{ parse_url(config('app.url'), PHP_URL_HOST) }}
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <!-- Card -->
                        <tr>
                            <td class="em-card" style="padding: 40px 40px 36px; background-color: #FFFFFF; border: 1px solid #E6E5E0; border-radius: 18px; font-family: {!! $font !!}; font-size: 15px; line-height: 1.6; color: #5A5852;">
                                {{ $slot }}

                                <!-- Help -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 32px;">
                                    <tr>
                                        <td style="padding-top: 20px; border-top: 1px solid #EFEEE8; font-family: {!! $font !!}; font-size: 13.5px; line-height: 1.6; color: #807D72;">
                                            @lang($ns . '::app.emails.thanks', [
                                                'link'  => 'mailto:' . $contact['email'],
                                                'email' => $contact['email'],
                                                'style' => 'color: #26251E; font-weight: 500; text-decoration: underline;',
                                            ])
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                            <td align="center" style="padding: 24px 8px 0; font-family: {!! $font !!}; font-size: 12.5px; line-height: 1.7; color: #807D72;">
                                <a href="{{ route('shop.home.index') }}" style="color: #5A5852; text-decoration: none;">@lang('shop::app.emails.layout.store')</a>
                                &nbsp;·&nbsp;
                                <a href="{{ route('shop.customers.account.profile.index') }}" style="color: #5A5852; text-decoration: none;">@lang('shop::app.emails.layout.account')</a>
                                &nbsp;·&nbsp;
                                <a href="mailto:{{ core()->getContactEmailDetails()['email'] }}" style="color: #5A5852; text-decoration: none;">@lang('shop::app.emails.layout.contact')</a>

                                <div style="margin-top: 10px; font-family: {!! $mono !!}; font-size: 10.5px; letter-spacing: .06em; text-transform: uppercase; color: #A09C92;">
                                    © {{ date('Y') }} {{ $storeName }}
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
