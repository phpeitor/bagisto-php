{{--
    Order summary shared by every order email (store and admin): addresses, shipping / payment,
    items and totals. Tables only, so it holds in Gmail and Outlook.

    $ns        'shop' | 'admin' — namespace of the labels.
    $order     Order: addresses, payment, shipping method, currency.
    $items     Items to list (order, invoice, refund or shipment items).
    $qty       Item attribute with the quantity (qty_ordered, qty_canceled, qty).
    $sku       'ordered' (sku of the ordered item), 'item' ($item->sku) or null (no SKU).
    $totals    Model with the totals (order, invoice, refund) or null (shipments: no totals).
    $base      true = base currency (admin emails), false = order currency (customer emails).
    $shipment  Optional shipment: carrier and tracking number.
    $summary   Section title.
--}}
@php
    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $mono = "'Geist Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";

    $base = $base ?? false;
    $shipment = $shipment ?? null;
    $totals = $totals ?? null;
    $sku = $sku ?? null;

    $money = fn ($model, string $field) => $base
        ? core()->formatBasePrice($model->{'base_' . $field})
        : core()->formatPrice($model->{$field}, $order->order_currency_code);

    $t = fn (string $key, array $replace = []) => trans($ns . '::app.emails.orders.' . $key, $replace);

    $addressLines = fn ($address) => array_values(array_filter([
        $address->company_name ?? null,
        $address->name,
        $address->address,
        trim($address->postcode . ' ' . $address->city),
        $address->state,
    ], fn ($line) => filled($line)));

    $displayPrices = core()->getConfigData('sales.taxes.sales.display_prices');
    $displaySubtotal = core()->getConfigData('sales.taxes.sales.display_subtotal');
    $displayShipping = core()->getConfigData('sales.taxes.sales.display_shipping_amount');

    // Totals rows: [label, amount, is_total]
    $rows = [];

    if ($totals) {
        if ($displaySubtotal == 'including_tax') {
            $rows[] = [$t('subtotal'), $money($totals, 'sub_total_incl_tax'), false];
        } elseif ($displaySubtotal == 'both') {
            $rows[] = [$t('subtotal-excl-tax'), $money($totals, 'sub_total'), false];
            $rows[] = [$t('subtotal-incl-tax'), $money($totals, 'sub_total_incl_tax'), false];
        } else {
            $rows[] = [$t('subtotal'), $money($totals, 'sub_total'), false];
        }

        if ($order->shipping_address) {
            if ($displayShipping == 'including_tax') {
                $rows[] = [$t('shipping-handling'), $money($totals, 'shipping_amount_incl_tax'), false];
            } elseif ($displayShipping == 'both') {
                $rows[] = [$t('shipping-handling-excl-tax'), $money($totals, 'shipping_amount'), false];
                $rows[] = [$t('shipping-handling-incl-tax'), $money($totals, 'shipping_amount_incl_tax'), false];
            } else {
                $rows[] = [$t('shipping-handling'), $money($totals, 'shipping_amount'), false];
            }
        }

        $rows[] = [$t('tax'), $money($totals, 'tax_amount'), false];

        if ($totals->discount_amount > 0) {
            $rows[] = [$t('discount'), '− ' . $money($totals, 'discount_amount'), false];
        }

        $rows[] = [$t('grand-total'), $money($totals, 'grand_total'), true];
    }

    $label = "margin: 0 0 6px; font-family: {$mono}; font-size: 10.5px; letter-spacing: .1em; text-transform: uppercase; color: #A09C92;";
    $value = 'margin: 0; font-size: 14.5px; line-height: 1.6; color: #26251E;';
@endphp

<!-- Summary title -->
<p style="margin: 34px 0 14px; font-size: 17px; font-weight: 500; letter-spacing: -.01em; color: #26251E;">
    {{ $summary }}
</p>

<!-- Addresses, shipping and payment -->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAFAF7; border: 1px solid #EFEEE8; border-radius: 12px;">
    <tr>
        @if ($order->shipping_address)
            <td class="em-col-box" valign="top" width="50%" style="padding: 18px 20px;">
                <p style="{{ $label }}">{{ $t('shipping-address') }}</p>

                <p style="{{ $value }}">
                    @foreach ($addressLines($order->shipping_address) as $line)
                        {{ $line }}<br>
                    @endforeach
                </p>

                @if ($order->shipping_title)
                    <p style="{{ $label }} margin-top: 14px;">{{ $t('shipping') }}</p>
                    <p style="{{ $value }}">{{ $order->shipping_title }}</p>
                @endif

                @if ($shipment)
                    <p style="{{ $label }} margin-top: 14px;">{{ $t('carrier') }}</p>
                    <p style="{{ $value }}">{{ $shipment->carrier_title ?: '—' }}</p>

                    @if ($shipment->track_number)
                        <p style="{{ $label }} margin-top: 14px;">@lang('shop::app.emails.layout.tracking')</p>
                        <p style="{{ $value }} font-family: {!! $mono !!}; font-size: 13.5px;">{{ $shipment->track_number }}</p>
                    @endif
                @endif
            </td>
        @endif

        @if ($order->billing_address)
            <td class="em-col-box" valign="top" width="50%" style="padding: 18px 20px;">
                <p style="{{ $label }}">{{ $t('billing-address') }}</p>

                <p style="{{ $value }}">
                    @foreach ($addressLines($order->billing_address) as $line)
                        {{ $line }}<br>
                    @endforeach

                    @if ($order->billing_address->phone)
                        <span style="color: #807D72;">{{ $t('contact') }}: {{ $order->billing_address->phone }}</span>
                    @endif
                </p>

                @if ($order->payment)
                    <p style="{{ $label }} margin-top: 14px;">{{ $t('payment') }}</p>
                    <p style="{{ $value }}">{{ core()->getConfigData('sales.payment_methods.' . $order->payment->method . '.title') }}</p>

                    @php $additionalDetails = \Webkul\Payment\Payment::getAdditionalDetails($order->payment->method); @endphp

                    @if (! empty($additionalDetails))
                        <p style="{{ $value }} color: #5A5852; font-size: 13.5px;">
                            {{ $additionalDetails['title'] }}<br>
                            {{ $additionalDetails['value'] }}
                        </p>
                    @endif
                @endif
            </td>
        @endif
    </tr>
</table>

<!-- Items -->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 22px;">
    <tr>
        <th align="left" style="padding: 0 0 10px; border-bottom: 1px solid #E6E5E0; font-family: {!! $mono !!}; font-size: 10.5px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; color: #A09C92;">
            {{ $t('name') }}
        </th>

        <th align="center" width="56" style="padding: 0 0 10px; border-bottom: 1px solid #E6E5E0; font-family: {!! $mono !!}; font-size: 10.5px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; color: #A09C92;">
            {{ $t('qty') }}
        </th>

        <th align="right" width="120" style="padding: 0 0 10px; border-bottom: 1px solid #E6E5E0; font-family: {!! $mono !!}; font-size: 10.5px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; color: #A09C92;">
            {{ $t('price') }}
        </th>
    </tr>

    @foreach ($items as $item)
        <tr>
            <td valign="top" style="padding: 14px 12px 14px 0; border-bottom: 1px solid #EFEEE8;">
                <div style="font-size: 15px; font-weight: 500; line-height: 1.4; color: #26251E;">
                    {{ $item->name }}
                </div>

                @if ($sku)
                    <div style="margin-top: 3px; font-family: {!! $mono !!}; font-size: 11.5px; color: #A09C92;">
                        {{ $t('sku') }} · {{ $sku === 'ordered' ? $item->getTypeInstance()->getOrderedItem($item)->sku : $item->sku }}
                    </div>
                @endif

                @if (isset($item->additional['attributes']))
                    <div style="margin-top: 6px; font-size: 13px; line-height: 1.55; color: #5A5852;">
                        @foreach ($item->additional['attributes'] as $attribute)
                            @if (
                                ! isset($attribute['attribute_type'])
                                || $attribute['attribute_type'] !== 'file'
                            )
                                {{ $attribute['attribute_name'] }}: <span style="color: #26251E;">{{ $attribute['option_label'] }}</span><br>
                            @else
                                {{ $attribute['attribute_name'] }}:

                                <a
                                    href="{{ Storage::url($attribute['option_label']) }}"
                                    download="{{ File::basename($attribute['option_label']) }}"
                                    style="color: #26251E; text-decoration: underline;"
                                >{{ File::basename($attribute['option_label']) }}</a><br>
                            @endif
                        @endforeach
                    </div>
                @endif
            </td>

            <td align="center" valign="top" style="padding: 14px 0; border-bottom: 1px solid #EFEEE8; font-size: 14.5px; color: #26251E;">
                {{ $item->{$qty} }}
            </td>

            <td align="right" valign="top" style="padding: 14px 0; border-bottom: 1px solid #EFEEE8; font-size: 14.5px; color: #26251E; white-space: nowrap;">
                @if ($displayPrices == 'including_tax')
                    {{ $money($item, 'price_incl_tax') }}
                @elseif ($displayPrices == 'both')
                    {{ $money($item, 'price_incl_tax') }}

                    <div style="font-size: 11.5px; color: #A09C92;">
                        {{ $t('excl-tax') }} {{ $money($item, 'price') }}
                    </div>
                @else
                    {{ $money($item, 'price') }}
                @endif
            </td>
        </tr>
    @endforeach
</table>

<!-- Totals -->
@if (count($rows))
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 14px;">
        <tr>
            <td class="em-hide" width="40%" style="font-size: 0; line-height: 0;">&nbsp;</td>

            <td class="em-col" width="60%" style="padding: 0;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    @foreach ($rows as [$rowLabel, $rowAmount, $isTotal])
                        @if ($isTotal)
                            <tr>
                                <td style="padding: 12px 0 0; border-top: 1px solid #E6E5E0; font-size: 15px; font-weight: 600; color: #26251E;">
                                    {{ $rowLabel }}
                                </td>

                                <td align="right" style="padding: 12px 0 0; border-top: 1px solid #E6E5E0; font-size: 18px; font-weight: 600; letter-spacing: -.01em; color: #26251E; white-space: nowrap;">
                                    {{ $rowAmount }}
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td style="padding: 0 0 8px; font-size: 14px; color: #5A5852;">
                                    {{ $rowLabel }}
                                </td>

                                <td align="right" style="padding: 0 0 8px; font-size: 14px; color: #26251E; white-space: nowrap;">
                                    {{ $rowAmount }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
@endif
