<!-- Page Layout -->
@php
    $k = 'shop::app.ux.contact.';

    // The result of the request is shown inside the page, not as a toast.
    $ctSent = session()->pull('success');
    $ctError = session()->pull('error');

    $ctCustomer = auth()->guard('customer')->user();
    $ctEmail = core()->getContactEmailDetails()['email'] ?? null;
@endphp

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.home.contact.title')
    </x-slot>

    <div class="container mt-10 px-[60px] max-lg:px-8 max-md:mt-6 max-md:px-4">
        <div class="ct">
            <!-- Left: how to reach us -->
            <aside class="ct-info">
                <h1
                    class="ct-title"
                    data-ux-kicker="@lang($k.'kicker')"
                >
                    @lang($k.'title')
                </h1>

                <p class="ct-lead">@lang('shop::app.home.contact.about')</p>

                <ul class="ct-cards">
                    @if ($ctEmail)
                        <li style="--i: 0">
                            <span class="ct-cards__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
                            </span>

                            <div>
                                <p class="ct-cards__label">@lang($k.'email')</p>

                                <a href="mailto:{{ $ctEmail }}" class="ct-cards__value">{{ $ctEmail }}</a>
                            </div>
                        </li>
                    @endif

                    <li style="--i: 1">
                        <span class="ct-cards__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </span>

                        <div>
                            <p class="ct-cards__label">@lang($k.'response')</p>

                            <p class="ct-cards__value">
                                <span class="ct-live" aria-hidden="true"></span>
                                @lang($k.'response-value')
                            </p>
                        </div>
                    </li>

                    <li style="--i: 2">
                        <span class="ct-cards__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        </span>

                        <div>
                            <p class="ct-cards__label">@lang($k.'location')</p>

                            <p class="ct-cards__value">@lang($k.'location-value')</p>
                        </div>
                    </li>
                </ul>

                <!-- Quick answers before writing -->
                <div class="ct-faq">
                    <p class="ct-faq__title">@lang($k.'faq')</p>

                    <a href="{{ route('shop.customers.account.downloadable_products.index') }}">
                        @lang($k.'faq-downloads')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>

                    <a href="{{ route('shop.cms.page', 'payment-policy') }}">
                        @lang($k.'faq-payments')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>

                    <a href="{{ route('shop.cms.page', 'refund-policy') }}">
                        @lang($k.'faq-refunds')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>

                    @if (\Illuminate\Support\Facades\Route::has('shop.complaint_book.create'))
                        <a href="{{ route('shop.complaint_book.create') }}">
                            @lang($k.'faq-complaints')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    @endif
                </div>
            </aside>

            <!-- Right: the form (or the "sent" state) -->
            <section class="ct-card">
                @if ($ctSent)
                    <div class="ct-sent" role="status">
                        <div class="ct-sent__art" aria-hidden="true">
                            <svg viewBox="0 0 120 90" fill="none">
                                <path class="ct-sent__trail" d="M8 74c22-6 34-24 56-30s30 2 44-14" stroke="#CFCDC4" stroke-width="2" stroke-dasharray="4 6" stroke-linecap="round"/>
                                <g class="ct-sent__plane">
                                    <path d="M76 22 112 8 98 44l-9-12-13-10Z" fill="#26251E"/>
                                    <path d="m89 32 23-24" stroke="#F7F7F4" stroke-width="2"/>
                                    <path d="m89 32-3 12 3-12Z" fill="#26251E"/>
                                </g>
                            </svg>
                        </div>

                        <p class="ct-sent__kicker">@lang($k.'sent-kicker')</p>

                        <h2>@lang($k.'sent-title')</h2>

                        <p v-pre>{{ $ctSent }}</p>

                        <div class="ct-sent__actions">
                            <a href="{{ route('shop.home.index') }}" class="ct-submit">
                                @lang($k.'back-home')
                            </a>

                            <a href="{{ route('shop.home.contact_us') }}" class="ct-ghost">
                                @lang($k.'another')
                            </a>
                        </div>
                    </div>
                @else
                    <h2 class="ct-card__title">@lang($k.'form-title')</h2>

                    <p class="ct-card__lead">@lang($k.'form-lead')</p>

                    <x-shop::form :action="route('shop.home.contact_us.send_mail')">
                        <div class="ct-grid">
                            <!-- Name -->
                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="required">
                                    @lang('shop::app.home.contact.name')
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="text"
                                    id="name"
                                    name="name"
                                    rules="required"
                                    :value="old('name', $ctCustomer?->name)"
                                    :label="trans('shop::app.home.contact.name')"
                                    :placeholder="trans('shop::app.home.contact.name')"
                                    :aria-label="trans('shop::app.home.contact.name')"
                                    aria-required="true"
                                    autocomplete="name"
                                />

                                <x-shop::form.control-group.error control-name="name" />
                            </x-shop::form.control-group>

                            <!-- Email -->
                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="required">
                                    @lang('shop::app.home.contact.email')
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="email"
                                    id="email"
                                    name="email"
                                    rules="required|email"
                                    :value="old('email', $ctCustomer?->email)"
                                    :label="trans('shop::app.home.contact.email')"
                                    placeholder="email@example.com"
                                    :aria-label="trans('shop::app.home.contact.email')"
                                    aria-required="true"
                                    autocomplete="email"
                                    autocapitalize="none"
                                    spellcheck="false"
                                />

                                <x-shop::form.control-group.error control-name="email" />
                            </x-shop::form.control-group>
                        </div>

                        <!-- Phone -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label>
                                @lang('shop::app.home.contact.phone-number')
                                <span class="ct-optional">@lang($k.'optional')</span>
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                id="contact"
                                name="contact"
                                rules="phone"
                                :value="old('contact', $ctCustomer?->phone)"
                                :label="trans('shop::app.home.contact.phone-number')"
                                placeholder="+51 999 999 999"
                                :aria-label="trans('shop::app.home.contact.phone-number')"
                                autocomplete="tel"
                                inputmode="tel"
                            />

                            <x-shop::form.control-group.error control-name="contact" />
                        </x-shop::form.control-group>

                        <!-- Message -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('shop::app.home.contact.desc')
                            </x-shop::form.control-group.label>

                            <div class="ct-message">
                                <x-shop::form.control-group.control
                                    type="textarea"
                                    id="message"
                                    name="message"
                                    rules="required"
                                    :value="old('message')"
                                    :label="trans('shop::app.home.contact.message')"
                                    :placeholder="trans($k.'placeholder')"
                                    :aria-label="trans('shop::app.home.contact.message')"
                                    aria-required="true"
                                    aria-describedby="message-count"
                                    rows="6"
                                    maxlength="2000"
                                />

                                <span
                                    id="message-count"
                                    class="ct-count"
                                    data-ct-count
                                    aria-live="polite"
                                >0 / 2000</span>
                            </div>

                            <x-shop::form.control-group.error control-name="message" />
                        </x-shop::form.control-group>

                        <!-- Captcha -->
                        @if (core()->getConfigData('customer.captcha.credentials.status'))
                            <x-shop::form.control-group class="mt-5">
                                {!! \Webkul\Customer\Facades\Captcha::render() !!}

                                <x-shop::form.control-group.error control-name="g-recaptcha-response" />
                            </x-shop::form.control-group>
                        @endif

                        @if ($ctError)
                            <p class="ct-error" role="alert" v-pre>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>

                                <span>{{ $ctError }}</span>
                            </p>
                        @endif

                        <!-- Submit: the paper plane takes off when the form is valid -->
                        <button
                            type="submit"
                            class="ct-submit"
                            data-ct-submit
                            data-sending="@lang($k.'sending')"
                        >
                            <span data-label>@lang('shop::app.home.contact.submit')</span>

                            <svg class="ct-plane" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                                <path d="M22 2 11 13"/>
                            </svg>
                        </button>

                        <p class="ct-privacy">
                            @lang($k.'privacy')
                        </p>
                    </x-shop::form>
                @endif
            </section>
        </div>
    </div>

    @push('styles')
        <style>
            .ct {
                display: grid;
                grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
                gap: clamp(28px, 5vw, 72px);
                align-items: start;
                margin-bottom: 72px;
                color: var(--ux-ink, #26251E);
            }

            @media (max-width: 1023px) {
                .ct { grid-template-columns: minmax(0, 1fr); }
            }

            .ct-title { font-size: clamp(32px, 3.8vw, 50px); font-weight: 400; line-height: 1.05; letter-spacing: -.035em; animation: ct-rise .55s var(--ux-ease, ease) both; }

            .ct-title::before {
                content: "/ " attr(data-ux-kicker);
                display: block;
                margin-bottom: 14px;
                font: 500 11.5px/1 var(--ux-mono, ui-monospace, monospace);
                letter-spacing: .1em;
                text-transform: uppercase;
                color: var(--ux-muted, #807D72);
            }

            .ct-lead { max-width: 440px; margin-top: 14px; font-size: 16px; line-height: 1.6; color: var(--ux-body, #5A5852); animation: ct-rise .55s .06s var(--ux-ease, ease) both; }

            .ct-cards { display: grid; gap: 10px; margin-top: 28px; }

            .ct-cards li {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 14px 16px;
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 16px;
                background: #fff;
                animation: ct-rise .55s var(--ux-ease, ease) both;
                animation-delay: calc(.12s + var(--i) * .06s);
                transition: border-color .2s ease, transform .25s var(--ux-ease, ease);
            }

            .ct-cards li:hover { border-color: var(--ux-line-strong, #CFCDC4); transform: translateX(3px); }

            .ct-cards__icon {
                display: grid;
                place-items: center;
                flex: none;
                width: 40px;
                height: 40px;
                border-radius: 12px;
                color: var(--ux-ink, #26251E);
                background: var(--ux-canvas, #F7F7F4);
            }

            .ct-cards__icon svg { width: 20px; height: 20px; }
            .ct-cards__label { font: 500 10.5px/1.4 var(--ux-mono, ui-monospace, monospace); letter-spacing: .08em; text-transform: uppercase; color: var(--ux-muted, #807D72); }
            .ct-cards__value { display: inline-flex; align-items: center; gap: 8px; margin-top: 2px; font-size: 15px; color: var(--ux-ink, #26251E); overflow-wrap: anywhere; }
            a.ct-cards__value:hover { text-decoration: underline; text-underline-offset: 3px; }

            .ct-live { position: relative; width: 8px; height: 8px; border-radius: 999px; background: #16A34A; }
            .ct-live::after { content: ""; position: absolute; inset: 0; border-radius: inherit; background: inherit; animation: ct-ping 1.8s ease-out infinite; }

            @keyframes ct-ping { from { opacity: .7; transform: scale(1); } to { opacity: 0; transform: scale(2.6); } }

            .ct-faq { display: grid; margin-top: 26px; animation: ct-rise .55s .32s var(--ux-ease, ease) both; }
            .ct-faq__title { margin-bottom: 6px; font: 500 11px/1.4 var(--ux-mono, ui-monospace, monospace); letter-spacing: .08em; text-transform: uppercase; color: var(--ux-muted, #807D72); }

            .ct-faq a {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 11px 2px;
                border-bottom: 1px solid var(--ux-line, #E6E5E0);
                font-size: 15px;
                color: var(--ux-ink, #26251E);
            }

            .ct-faq a svg { width: 16px; height: 16px; color: var(--ux-muted, #807D72); transition: transform .25s var(--ux-ease, ease), color .2s ease; }
            .ct-faq a:hover svg { transform: translateX(4px); color: var(--ux-accent, #F54E00); }

            /* Form card */
            .ct-card {
                padding: clamp(24px, 3.4vw, 40px);
                border: 1px solid var(--ux-line, #E6E5E0);
                border-radius: 22px;
                background: #fff;
                box-shadow: 0 30px 60px -44px rgba(38, 37, 30, .45);
                animation: ct-rise .6s .1s var(--ux-ease, ease) both;
            }

            .ct-card__title { font-size: 24px; font-weight: 400; letter-spacing: -.02em; }
            .ct-card__lead { margin: 6px 0 24px; font-size: 14.5px; line-height: 1.55; color: var(--ux-body, #5A5852); }

            .ct-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 16px; }

            @media (max-width: 640px) {
                .ct-grid { grid-template-columns: minmax(0, 1fr); }
            }

            .ct-card input[type="text"],
            .ct-card input[type="email"],
            .ct-card textarea {
                padding: 13px 16px !important;
                border-color: #D9D7CF;
                border-radius: 12px !important;
                background: #FCFCFA;
                transition: border-color .2s ease, box-shadow .25s ease, background-color .2s ease;
            }

            .ct-card input:focus,
            .ct-card textarea:focus { outline: none; border-color: var(--ux-ink, #26251E); background: #fff; box-shadow: 0 0 0 4px var(--ux-line-soft, #EFEEE8); }

            .ct-optional { margin-left: 6px; font-size: 12px; font-weight: 400; color: var(--ux-muted, #807D72); }

            .ct-message { position: relative; }
            .ct-message textarea { min-height: 150px; padding-bottom: 30px !important; resize: vertical; }
            .ct-count { position: absolute; right: 16px; bottom: 16px; font: 500 11px var(--ux-mono, ui-monospace, monospace); color: var(--ux-muted-soft, #A09C92); pointer-events: none; }
            .ct-count.is-near { color: #B45309; }

            .ct-error {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                margin-bottom: 16px;
                padding: 10px 12px;
                border: 1px solid #FECACA;
                border-radius: 12px;
                font-size: 14px;
                color: #991B1B;
                background: #FEF2F2;
            }

            .ct-error svg { flex: none; width: 18px; height: 18px; margin-top: 1px; }

            .ct-submit {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                width: 100%;
                min-height: 52px;
                padding: 14px 24px;
                overflow: hidden;
                border-radius: 999px;
                font-size: 16px;
                font-weight: 500;
                color: #fff;
                background: var(--ux-ink, #26251E);
                cursor: pointer;
                transition: background-color .2s ease, transform .2s var(--ux-ease, ease);
            }

            .ct-submit:hover { background: #000; transform: translateY(-1px); }
            .ct-submit:focus-visible { outline: 2px solid var(--ux-accent, #F54E00); outline-offset: 3px; }

            .ct-plane { width: 19px; height: 19px; transition: transform .35s var(--ux-ease, ease); }
            .ct-submit:hover .ct-plane { transform: translate(3px, -3px) rotate(-6deg); }

            .ct-submit.is-sending { cursor: progress; }
            .ct-submit.is-sending .ct-plane { animation: ct-takeoff .9s cubic-bezier(.5, 0, .75, 0) forwards; }

            @keyframes ct-takeoff {
                0%   { transform: none; opacity: 1; }
                25%  { transform: translate(-6px, 4px) rotate(8deg); }
                100% { transform: translate(140px, -70px) rotate(-18deg) scale(.6); opacity: 0; }
            }

            .ct-privacy { margin-top: 12px; text-align: center; font-size: 12.5px; color: var(--ux-muted, #807D72); }

            /* Sent state */
            .ct-sent { display: grid; justify-items: center; gap: 10px; padding: 18px 0 8px; text-align: center; }
            .ct-sent h2 { font-size: 28px; font-weight: 400; letter-spacing: -.03em; }
            .ct-sent p { max-width: 380px; font-size: 15px; line-height: 1.6; color: var(--ux-body, #5A5852); }
            .ct-sent__kicker { font: 500 11px var(--ux-mono, ui-monospace, monospace) !important; letter-spacing: .1em; text-transform: uppercase; color: #15803D !important; }
            .ct-sent__art { width: 180px; height: 135px; }
            .ct-sent__art svg { width: 100%; height: 100%; overflow: visible; }
            .ct-sent__trail { stroke-dashoffset: 120; animation: ct-trail 1.4s ease-out forwards; }
            .ct-sent__plane { transform-box: fill-box; transform-origin: center; animation: ct-fly 1.4s var(--ux-ease, ease) both, ct-bob 3s 1.4s ease-in-out infinite; }

            @keyframes ct-trail { to { stroke-dashoffset: 0; } }
            @keyframes ct-fly { from { opacity: 0; transform: translate(-70px, 50px) rotate(18deg) scale(.6); } }
            @keyframes ct-bob { 50% { transform: translateY(-5px) rotate(-3deg); } }

            .ct-sent__actions { display: grid; gap: 8px; width: min(340px, 100%); margin-top: 10px; }

            .ct-ghost {
                display: inline-flex;
                justify-content: center;
                padding: 11px 18px;
                border-radius: 999px;
                font-size: 14px;
                color: var(--ux-ink, #26251E);
                transition: background-color .2s ease;
            }

            .ct-ghost:hover { background: var(--ux-canvas, #F7F7F4); }

            @keyframes ct-rise { from { opacity: 0; transform: translateY(12px); } }

            @media (prefers-reduced-motion: reduce) {
                .ct *, .ct { animation: none !important; transition: none !important; }
            }
        </style>
    @endpush

    @push('scripts')
        {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}

        <script>
            /* Character counter + paper plane take-off. Elements are looked up on each
               event because Vue replaces #app on mount. */
            (function () {
                function count() {
                    var field = document.getElementById('message');
                    var counter = document.querySelector('[data-ct-count]');

                    if (! field || ! counter) {
                        return;
                    }

                    var max = parseInt(field.getAttribute('maxlength'), 10) || 2000;

                    counter.textContent = field.value.length + ' / ' + max;
                    counter.classList.toggle('is-near', field.value.length > max * 0.9);
                }

                document.addEventListener('input', function (event) {
                    if (event.target && event.target.id === 'message') {
                        count();
                    }
                });

                window.addEventListener('load', function () { setTimeout(count, 0); });

                document.addEventListener('click', function (event) {
                    var button = event.target.closest('[data-ct-submit]');

                    if (! button || button.classList.contains('is-sending')) {
                        return;
                    }

                    var form = button.closest('form');

                    // VeeValidate validates asynchronously; only take off when nothing is red.
                    setTimeout(function () {
                        if (form && form.querySelector('.\\!border-red-500')) {
                            return;
                        }

                        button.classList.add('is-sending');
                        button.setAttribute('aria-busy', 'true');
                        button.querySelector('[data-label]').textContent = button.dataset.sending;
                    }, 180);
                });

                window.addEventListener('pageshow', function () {
                    document.querySelectorAll('[data-ct-submit].is-sending').forEach(function (button) {
                        button.classList.remove('is-sending');
                        button.removeAttribute('aria-busy');
                    });
                });
            })();
        </script>
    @endpush
</x-shop::layouts>
