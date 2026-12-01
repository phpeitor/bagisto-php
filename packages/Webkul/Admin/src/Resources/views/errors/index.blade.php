<x-admin::layouts.anonymous>
    <!-- Page Title -->
    <x-slot:title>
        @lang("admin::app.errors.{$errorCode}.title")
    </x-slot>

    {{-- Same language as the store error page: outlined code, mono kicker, pill actions (admin-ux.css §7) --}}
    <main class="ux-adm-error">
        <div class="ux-adm-error__inner">
            <a
                href="{{ route('admin.dashboard.index') }}"
                class="ux-adm-error__logo"
                aria-label="@lang('admin::app.components.layouts.header.logo-label')"
            >
                <x-admin::brand-logo :height="36" />
            </a>

            @if (in_array($errorCode, [403, 404]))
                @include('shop::errors.kart')
            @else
                <p class="ux-adm-error__code" aria-hidden="true">{{ $errorCode }}</p>
            @endif

            <p class="ux-adm-error__kicker">Error {{ $errorCode }}</p>

            <h1 class="ux-adm-error__title">@lang("admin::app.errors.{$errorCode}.title")</h1>

            <p class="ux-adm-error__text">@lang("admin::app.errors.{$errorCode}.description")</p>

            <div class="ux-adm-error__actions">
                <a
                    href="{{ route('admin.dashboard.index') }}"
                    class="ux-adm-error__btn ux-adm-error__btn--primary"
                >
                    @lang('admin::app.errors.dashboard')
                </a>

                <button
                    type="button"
                    class="ux-adm-error__btn"
                    onclick="history.back()"
                >
                    @lang('admin::app.errors.go-back')
                </button>
            </div>

            <p class="ux-adm-error__support">
                @lang('admin::app.errors.support', [
                    'link'  => 'mailto:' . (core()->getAdminEmailDetails()['email'] ?? 'support@example.com'),
                    'email' => core()->getAdminEmailDetails()['email'] ?? 'support@example.com',
                    'class' => 'ux-adm-error__mail',
                ])
            </p>
        </div>
    </main>
</x-admin::layouts.anonymous>
