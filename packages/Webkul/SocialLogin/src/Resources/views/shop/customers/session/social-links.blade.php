<div class="flex gap-3">
    @foreach(['enable_facebook', 'enable_twitter', 'enable_google', 'enable_linkedin-openid', 'enable_github'] as $social)
        @if (! core()->getConfigData('customer.settings.social_login.' . $social))
            @continue
        @endif

        @php
            $icon = explode('_', $social);

            // $icon[0] is just "enable"; the label used to read "enable" (tooltip + screen readers).
            $providerName = [
                'facebook'        => 'Facebook',
                'twitter'         => 'X (Twitter)',
                'google'          => 'Google',
                'linkedin-openid' => 'LinkedIn',
                'github'          => 'GitHub',
            ][$icon[1]] ?? ucfirst($icon[1]);
        @endphp

        <a
            href="{{ route('customer.social-login.index', $icon[1]) }}"
            class="transition-all hover:opacity-[0.8]"
            aria-label="@lang('shop::app.ux.social-continue', ['provider' => $providerName])"
            data-auth-provider="{{ $providerName }}"
        >
            @include('social_login::icons.' . $icon[1])
        </a>
    @endforeach
</div>