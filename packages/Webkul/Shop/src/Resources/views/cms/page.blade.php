<!-- SEO Meta Content -->
@push('meta')
    <meta name="title" content="{{ $page->meta_title }}" />

    <meta name="description" content="{{ $page->meta_description }}" />

    <meta name="keywords" content="{{ $page->meta_keywords }}" />
@endPush

@push('styles')
    <!-- Pixel reveal for the page images (public/ux/cms-pixel.*) -->
    <link
        rel="stylesheet"
        href="{{ asset('ux/cms-pixel.css') }}?v={{ @filemtime(public_path('ux/cms-pixel.css')) }}"
    >

    <style>
        /* Restores default list styling stripped by the Tailwind reset for
           page.html_content, editor-generated content (CMS pages). */
        .cms-content ul {
            list-style: disc;
            margin: 1em 0;
            padding-inline-start: 1.75em;
        }

        .cms-content ol {
            list-style: decimal;
            margin: 1em 0;
            padding-inline-start: 1.75em;
        }

        .cms-content li {
            margin: .35em 0;
        }

        .cms-content li > ul,
        .cms-content li > ol {
            margin: .35em 0;
        }

        .cms-content h1,
        .cms-content h2,
        .cms-content h3,
        .cms-content h4 {
            margin: 1.2em 0 .5em;
            font-weight: 600;
        }

        .cms-content p {
            margin: .75em 0;
        }

        .cms-content blockquote {
            margin: 1em 0;
            padding-inline-start: 1em;
            border-inline-start: 3px solid currentColor;
            opacity: .85;
        }

        .cms-content table {
            border-collapse: collapse;
        }

        .cms-content td,
        .cms-content th {
            border: 1px solid currentColor;
            padding: .5em .75em;
        }
    </style>
@endPush

<!-- Page Layout -->
<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{ $page->meta_title }}
    </x-slot>

    @php
        // Pages whose "title + text + image" blocks become the animated pipeline (public/ux/cms-flow.*).
        $pxFlow = in_array($page->url_key, ['whats-new'], true);
    @endphp

    <!-- Breadcrumb + editorial header (same look as the compare / search pages) -->
    <header class="container mt-8 px-[60px] max-lg:px-8 ux-page-head">
        @if (core()->getConfigData('general.general.breadcrumbs.shop'))
            <div class="ux-page-head__crumbs max-lg:hidden">
                <x-shop::breadcrumbs name="cms" :entity="$page" />
            </div>
        @endif

        <h1
            class="ux-page-head__title"
            data-ux-kicker="{{ core()->getCurrentChannel()->name }}"
        >
            {{ $page->page_title }}
        </h1>

        @if ($page->meta_description && $page->meta_description !== $page->page_title)
            <p class="ux-page-head__lead">{{ $page->meta_description }}</p>
        @endif
    </header>

    <!-- Page Content -->
    <div
        class="container mt-8 px-[60px] max-lg:px-8 cms-content"
        @if ($pxFlow)
            data-px-flow="{{ json_encode(trans('shop::app.ux.cms-flow'), JSON_UNESCAPED_UNICODE) }}"
        @endif
    >
        {!! $page->html_content !!}
    </div>

    @push('scripts')
        @if ($pxFlow)
            <link
                rel="stylesheet"
                href="{{ asset('ux/cms-flow.css') }}?v={{ @filemtime(public_path('ux/cms-flow.css')) }}"
            >

            {{-- Before cms-pixel.js: it builds the pipeline, then the pixel reveal wraps the images. --}}
            <script
                src="{{ asset('ux/cms-flow.js') }}?v={{ @filemtime(public_path('ux/cms-flow.js')) }}"
                defer
            ></script>
        @endif

        <script
            src="{{ asset('ux/cms-pixel.js') }}?v={{ @filemtime(public_path('ux/cms-pixel.js')) }}"
            defer
        ></script>
    @endPush
</x-shop::layouts>