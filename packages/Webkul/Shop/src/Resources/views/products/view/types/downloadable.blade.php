@if ($product->type == 'downloadable')
    {!! view_render_event('bagisto.shop.products.view.downloadable.before', ['product' => $product]) !!}

    @if ($product->downloadable_samples->count())
        <div class="sample-list mb-6 mt-8">
            <label class="mb-3 flex font-medium">
                @lang('shop::app.products.view.type.downloadable.samples')
            </label>

            <ul>
                @foreach ($product->downloadable_samples as $sample)
                    <li class="mb-2">
                        <a 
                            href="{{ route('shop.downloadable.download_sample', ['type' => 'sample', 'id' => $sample->id]) }}" 
                            class="text-blue-700"
                            target="_blank"
                            v-pre
                        >
                            {{ $sample->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($product->downloadable_links->count() === 1)
        {{-- Only one file: nothing to choose. It used to be a required checkbox that
             VeeValidate left unchecked, so "Add to cart" failed until it was ticked. --}}
        @php($uxLink = $product->downloadable_links->first())

        <input
            type="hidden"
            name="links[]"
            value="{{ $uxLink->id }}"
        >

        <div class="ux-pd-file" v-pre>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="m9 14 2 2 4-4"/></svg>

            <span>
                <small>@lang('shop::app.ux.product.includes')</small>
                {{ $uxLink->price > 0 ? $uxLink->title . ' + ' . core()->currency($uxLink->price) : $uxLink->title }}
            </span>

            @if ($uxLink->sample_file || $uxLink->sample_url)
                <a
                    href="{{ route('shop.downloadable.download_sample', ['type' => 'link', 'id' => $uxLink->id]) }}"
                    target="_blank"
                >
                    @lang('shop::app.products.view.type.downloadable.sample')
                </a>
            @endif
        </div>
    @elseif ($product->downloadable_links->count())
        <label class="mb-4 mt-8 flex font-medium max-sm:mb-1.5 max-sm:mt-3">
            @lang('shop::app.products.view.type.downloadable.links')
        </label>

        <div class="grid gap-4 max-sm:gap-1">
            @foreach ($product->downloadable_links as $link)
                <div class="flex select-none items-center gap-x-4">
                    <div class="flex items-center">
                        <v-field
                            type="checkbox"
                            name="links[]"
                            value="{{ $link->id }}"
                            id="{{ $link->id }}"
                            class="peer hidden"
                            rules="required"
                            label="@lang('shop::app.products.view.type.downloadable.links')"
                            checked
                        >
                        </v-field>
                        
                        <label
                            class="icon-uncheck peer-checked:icon-check-box cursor-pointer text-2xl text-navyBlue peer-checked:text-navyBlue"
                            for="{{ $link->id }}"
                        ></label>
                        
                        <label
                            for="{{ $link->id }}"
                            class="cursor-pointer max-sm:text-sm ltr:ml-1 rtl:mr-1"
                            v-pre
                        >
                            {{ $link->price > 0 ? $link->title . ' + ' . core()->currency($link->price) : $link->title }}
                        </label>
                    </div>

                    @if (
                        $link->sample_file
                        || $link->sample_url
                    )
                        <a 
                            href="{{ route('shop.downloadable.download_sample', ['type' => 'link', 'id' => $link->id]) }}"
                            target="_blank"
                            class="text-blue-700 max-sm:text-sm"
                        >
                            @lang('shop::app.products.view.type.downloadable.sample')
                        </a>
                    @endif
                </div>
            @endforeach

            <v-error-message
                name="links[]"
                v-slot="{ message }"
            >
                <p class="text-xs italic text-red-500">
                    @{{ message }}
                </p>
            </v-error-message>
        </div>
    @endif

    {!! view_render_event('bagisto.shop.products.view.downloadable.before', ['product' => $product]) !!}
@endif
