{{--
    Customer account side menu. Styles: public/ux/cuenta-ux.css (.ac-nav*).
--}}
@php
    $customer = auth()->guard('customer')->user();

    $acInitials = mb_strtoupper(mb_substr((string) $customer->first_name, 0, 1).mb_substr((string) $customer->last_name, 0, 1));
@endphp

<nav
    class="ac-nav"
    aria-label="@lang('shop::app.ux.account.menu')"
>
    <!-- Who is signed in -->
    <a
        href="{{ route('shop.customers.account.index') }}"
        class="ac-nav__me"
        v-pre
    >
        @if ($customer->image_url)
            <img
                src="{{ $customer->image_url }}"
                class="ac-nav__avatar"
                alt=""
            >
        @else
            <span class="ac-nav__avatar ac-nav__avatar--initials" aria-hidden="true">{{ $acInitials ?: '·' }}</span>
        @endif

        <span class="ac-nav__who">
            <span class="ac-nav__hello">@lang('shop::app.ux.account.hello', ['name' => $customer->first_name])</span>
            <span class="ac-nav__email">{{ $customer->email }}</span>
        </span>
    </a>

    <!-- Menu -->
    @foreach (menu()->getItems('customer') as $menuItem)
        <div class="ac-nav__group">
            <p class="ac-nav__title">{{ $menuItem->getName() }}</p>

            @if ($menuItem->haveChildren())
                <ul class="ac-nav__list">
                    @foreach ($menuItem->getChildren() as $subMenuItem)
                        <li>
                            <a
                                href="{{ $subMenuItem->getUrl() }}"
                                class="ac-nav__link {{ $subMenuItem->isActive() ? 'is-active' : '' }}"
                                @if ($subMenuItem->isActive()) aria-current="page" @endif
                            >
                                <span class="{{ $subMenuItem->getIcon() }} ac-nav__icon" aria-hidden="true"></span>

                                <span class="ac-nav__label">{{ $subMenuItem->getName() }}</span>

                                <span class="icon-arrow-right rtl:icon-arrow-left ac-nav__chev" aria-hidden="true"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach

    <!-- Sign out -->
    <x-shop::form
        method="DELETE"
        action="{{ route('shop.customer.session.destroy') }}"
        id="acLogout"
    />

    <a
        class="ac-nav__logout"
        href="{{ route('shop.customer.session.destroy') }}"
        onclick="event.preventDefault(); document.getElementById('acLogout').submit();"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l5-5-5-5"/><path d="M15 12H4"/></svg>

        @lang('shop::app.components.layouts.header.desktop.bottom.logout')
    </a>
</nav>
