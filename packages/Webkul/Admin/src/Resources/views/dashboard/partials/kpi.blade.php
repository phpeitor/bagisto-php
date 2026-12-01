{{--
    KPI card used inside the dashboard Vue x-templates (styles: public/ux/admin-ux.css).
    $stat     JS path of the statistic, e.g. "report.statistics.total_sales"
    $value    JS expression shown as the big number
    $label    visible label
    $icon     admin icon-font class
    $compare  text after the delta ("vs. periodo anterior"); null = no delta
    $featured dark card for the headline metric
--}}
@php
    $featured = $featured ?? false;
    $compare = $compare ?? null;
@endphp

<div class="ux-kpi {{ $featured ? 'ux-kpi--featured' : '' }}">
    <div class="ux-kpi__head">
        <p class="ux-kpi__label">{{ $label }}</p>

        <span class="ux-kpi__icon {{ $icon }}" aria-hidden="true"></span>
    </div>

    <p class="ux-kpi__value" v-text="{!! $value !!}"></p>

    @if ($compare)
        <p
            class="ux-kpi__delta"
            :class="{ 'is-up': Number({!! $stat !!}.progress) > 0, 'is-down': Number({!! $stat !!}.progress) < 0 }"
        >
            <span
                class="ux-kpi__chip"
                v-text="(Number({!! $stat !!}.progress) > 0 ? '▲ ' : Number({!! $stat !!}.progress) < 0 ? '▼ ' : '') + Math.abs(Number({!! $stat !!}.progress) || 0).toFixed(1) + '%'"
            ></span>

            <span class="ux-kpi__vs">{{ $compare }}</span>
        </p>
    @else
        <p class="ux-kpi__delta"><span class="ux-kpi__vs">{{ $note ?? '' }}</span></p>
    @endif
</div>
