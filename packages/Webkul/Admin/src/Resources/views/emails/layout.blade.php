{{-- Admin emails use the same layout as the store ones; only the help line in the footer changes. --}}
@component('shop::emails.layout', ['ns' => 'admin', 'preheader' => $preheader ?? null])
    {{ $slot }}
@endcomponent
