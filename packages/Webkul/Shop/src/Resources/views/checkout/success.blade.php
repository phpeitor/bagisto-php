@php
    $s = 'shop::app.ux.success.';

    $suCustomer = auth()->guard('customer')->user();

    $suPaid = in_array($order->status, ['processing', 'completed']);

    $suDownloadable = $order->items->contains(fn ($item) => $item->type === 'downloadable');

    $suPayment = $order->payment?->method_title
        ?: core()->getConfigData('sales.payment_methods.'.$order->payment?->method.'.title')
        ?: $order->payment?->method;

    $suItems = $order->items->whereNull('parent_id');

    $suDone = $order->status === 'completed';

    $suStatusKey = 'shop::app.customers.account.orders.status.options.'.str_replace('_', '-', $order->status);
    $suStatus = \Illuminate\Support\Facades\Lang::has($suStatusKey) ? trans($suStatusKey) : $order->status_label;
@endphp

<x-shop::layouts
	:has-header="true"
	:has-feature="false"
	:has-footer="true"
>
    <!-- Page Title -->
    <x-slot:title>
		@lang('shop::app.checkout.success.thanks')
    </x-slot>

	<!-- Page content -->
	<div class="container mt-10 px-[60px] max-lg:px-8 max-md:mt-6 max-md:px-4">
		<div class="su">
			<!-- Confetti (decorative, canvas over the hero) -->
			<canvas class="su-confetti" data-su-confetti aria-hidden="true"></canvas>

			<div class="su-hero">
				{{ view_render_event('bagisto.shop.checkout.success.image.before', ['order' => $order]) }}

				<!-- The elephant celebrates once (exito), then waits calmly (reposo) -->
				<div class="su-stage" data-su-stage aria-hidden="true">
					<video class="su-clip su-clip--party is-on" muted playsinline preload="auto" poster="{{ asset('media/elephpant/reposo.webp') }}" tabindex="-1">
						<source src="{{ asset('media/elephpant/exito.webm') }}" type="video/webm">
						<source src="{{ asset('media/elephpant/exito.mp4') }}" type="video/mp4">
					</video>

					<video class="su-clip su-clip--idle" muted loop playsinline preload="auto" tabindex="-1">
						<source src="{{ asset('media/elephpant/reposo.webm') }}" type="video/webm">
						<source src="{{ asset('media/elephpant/reposo.mp4') }}" type="video/mp4">
					</video>

					<span class="su-badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
					</span>
				</div>

				{{ view_render_event('bagisto.shop.checkout.success.image.after', ['order' => $order]) }}

				<p class="su-kicker">@lang($s.'kicker')</p>

				<h1 class="su-title">@lang($s.'title')</h1>

				<p class="su-lead">
					@if (! empty($order->checkout_message))
						{!! nl2br(e($order->checkout_message)) !!}
					@else
						@lang($s.'lead', ['email' => $order->customer_email])
					@endif
				</p>
			</div>

			<div class="su-body">
				<!-- What happens next -->
				<ol class="su-steps" aria-label="@lang($s.'steps')">
					<li class="is-done">
						<span class="su-steps__dot" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
						</span>

						<div>
							<p class="su-steps__title">@lang($s.'step-received')</p>
							<p class="su-steps__text">@lang($s.'step-received-text')</p>
						</div>
					</li>

					<li class="{{ $suPaid ? 'is-done' : 'is-current' }}">
						<span class="su-steps__dot" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
						</span>

						<div>
							<p class="su-steps__title">@lang($s.'step-payment')</p>
							<p class="su-steps__text">{{ $suPaid ? trans($s.'step-payment-ok') : trans($s.'step-payment-wait') }}</p>
						</div>
					</li>

					<li class="{{ $suDone ? 'is-done' : ($suPaid ? 'is-current' : '') }}">
						<span class="su-steps__dot" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
						</span>

						<div>
							<p class="su-steps__title">{{ $suDownloadable ? trans($s.'step-download') : trans($s.'step-delivery') }}</p>
							<p class="su-steps__text">{{ $suDone ? trans($s.'step-ready') : ($suDownloadable ? trans($s.'step-download-text') : trans($s.'step-delivery-text')) }}</p>
						</div>
					</li>
				</ol>

				<!-- Order summary -->
				<section class="su-card" aria-labelledby="su-order">
					<div class="su-card__head">
						<div>
							<p class="su-card__label">@lang($s.'order')</p>

							<p
								id="su-order"
								class="su-card__number"
							>
								#{{ $order->increment_id }}

								<button
									type="button"
									class="su-copy"
									data-su-copy="{{ $order->increment_id }}"
									data-done="@lang($s.'copied')"
									aria-label="@lang($s.'copy')"
								>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
								</button>
							</p>
						</div>

						<span class="su-status su-status--{{ $suPaid ? 'ok' : 'wait' }}">{{ $suStatus }}</span>
					</div>

					<ul class="su-items">
						@foreach ($suItems as $item)
							<li>
								<span class="su-items__name" v-pre>{{ $item->name }}</span>
								<span class="su-items__qty">× {{ (int) $item->qty_ordered }}</span>
								<span class="su-items__price">{{ core()->formatPrice($item->total, $order->order_currency_code) }}</span>
							</li>
						@endforeach
					</ul>

					<dl class="su-meta">
						@if ($suPayment)
							<div>
								<dt>@lang($s.'payment')</dt>
								<dd v-pre>{{ $suPayment }}</dd>
							</div>
						@endif

						<div>
							<dt>@lang($s.'email')</dt>
							<dd v-pre>{{ $order->customer_email }}</dd>
						</div>

						<div class="su-meta__total">
							<dt>@lang($s.'total')</dt>
							<dd>{{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}</dd>
						</div>
					</dl>
				</section>

				{{ view_render_event('bagisto.shop.checkout.success.continue-shopping.before', ['order' => $order]) }}

				<div class="su-actions">
					@if ($suCustomer && $suDownloadable)
						<a href="{{ route('shop.customers.account.downloadable_products.index') }}" class="su-btn su-btn--primary">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
							@lang($s.'go-downloads')
						</a>
					@endif

					@if ($suCustomer)
						<a href="{{ route('shop.customers.account.orders.view', $order->id) }}" class="su-btn {{ $suDownloadable ? '' : 'su-btn--primary' }}">
							@lang($s.'view-order')
						</a>
					@endif

					<a href="{{ route('shop.home.index') }}" class="su-btn {{ $suCustomer ? 'su-btn--ghost' : 'su-btn--primary' }}">
						@lang('shop::app.checkout.cart.index.continue-shopping')
					</a>
				</div>

				{{ view_render_event('bagisto.shop.checkout.success.continue-shopping.after', ['order' => $order]) }}
			</div>
		</div>
	</div>

	@push('styles')
		<style>
			.su { position: relative; display: grid; justify-items: center; margin-bottom: 80px; color: var(--ux-ink, #26251E); }

			.su-confetti { position: absolute; inset: -40px 0 auto; width: 100%; height: 520px; pointer-events: none; z-index: 0; }

			.su-hero { position: relative; z-index: 1; display: grid; justify-items: center; text-align: center; }

			.su-stage {
				position: relative;
				width: clamp(200px, 24vw, 260px);
				aspect-ratio: 4 / 3;
				overflow: visible;
				border-radius: 26px;
				animation: su-pop .7s cubic-bezier(.34, 1.56, .64, 1) both;
			}

			.su-clip {
				position: absolute;
				inset: 0;
				width: 100%;
				height: 100%;
				object-fit: cover;
				border: 1px solid var(--ux-line, #E6E5E0);
				border-radius: 26px;
				background: #D9D5CF url("{{ asset('media/elephpant/reposo.webp') }}") center / cover;
				box-shadow: 0 24px 50px -28px rgba(38, 37, 30, .55);
				opacity: 0;
				transition: opacity .35s ease;
			}

			.su-clip.is-on { opacity: 1; }

			.su-badge {
				position: absolute;
				right: -10px;
				bottom: -10px;
				display: grid;
				place-items: center;
				width: 44px;
				height: 44px;
				border: 4px solid var(--ux-canvas, #F7F7F4);
				border-radius: 999px;
				color: #fff;
				background: #15803D;
				animation: su-badge .5s .6s cubic-bezier(.34, 1.56, .64, 1) both;
			}

			.su-badge svg { width: 20px; height: 20px; }

			.su-kicker { margin-top: 26px; font: 500 11.5px/1 var(--ux-mono, ui-monospace, monospace); letter-spacing: .1em; text-transform: uppercase; color: #15803D; animation: su-rise .55s .25s var(--ux-ease, ease) both; }
			.su-title { margin-top: 12px; font-size: clamp(32px, 4vw, 52px); font-weight: 400; line-height: 1.05; letter-spacing: -.035em; animation: su-rise .55s .3s var(--ux-ease, ease) both; }
			.su-lead { max-width: 520px; margin-top: 12px; font-size: 16px; line-height: 1.6; color: var(--ux-body, #5A5852); animation: su-rise .55s .36s var(--ux-ease, ease) both; }

			.su-body { position: relative; z-index: 1; display: grid; gap: 18px; width: min(640px, 100%); margin-top: 34px; }

			/* Steps */
			.su-steps {
				display: grid;
				grid-template-columns: repeat(3, minmax(0, 1fr));
				gap: 12px;
				counter-reset: su;
				animation: su-rise .55s .42s var(--ux-ease, ease) both;
			}

			.su-steps li {
				position: relative;
				display: grid;
				gap: 10px;
				padding: 14px;
				border: 1px solid var(--ux-line, #E6E5E0);
				border-radius: 16px;
				background: #fff;
			}

			.su-steps__dot {
				display: grid;
				place-items: center;
				width: 30px;
				height: 30px;
				border: 1.5px solid var(--ux-line-strong, #CFCDC4);
				border-radius: 999px;
				color: var(--ux-muted, #807D72);
			}

			.su-steps__dot svg { width: 14px; height: 14px; }
			.su-steps li:not(.is-done):not(:last-child) .su-steps__dot svg { opacity: 0; }
			.su-steps li.is-done:last-child .su-steps__dot svg path { d: path("M20 6 9 17l-5-5"); }

			.su-steps li.is-done .su-steps__dot { border-color: #15803D; color: #fff; background: #15803D; }

			.su-steps li.is-current { border-color: var(--ux-ink, #26251E); }
			.su-steps li.is-current .su-steps__dot { border-color: var(--ux-accent, #F54E00); color: var(--ux-accent, #F54E00); animation: su-pulse 1.6s ease-in-out infinite; }

			.su-steps__title { font-size: 14px; font-weight: 500; }
			.su-steps__text { margin-top: 2px; font-size: 12.5px; line-height: 1.45; color: var(--ux-muted, #807D72); }

			@media (max-width: 640px) {
				.su-steps { grid-template-columns: minmax(0, 1fr); }
				.su-steps li { grid-template-columns: auto 1fr; align-items: center; }
			}

			/* Order card */
			.su-card { padding: 20px 22px; border: 1px solid var(--ux-line, #E6E5E0); border-radius: 20px; background: #fff; animation: su-rise .55s .5s var(--ux-ease, ease) both; }
			.su-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding-bottom: 14px; border-bottom: 1px dashed var(--ux-line-strong, #CFCDC4); }
			.su-card__label { font: 500 10.5px/1.4 var(--ux-mono, ui-monospace, monospace); letter-spacing: .08em; text-transform: uppercase; color: var(--ux-muted, #807D72); }
			.su-card__number { display: flex; align-items: center; gap: 8px; margin-top: 2px; font: 500 22px var(--ux-mono, ui-monospace, monospace); }

			.su-copy {
				display: grid;
				place-items: center;
				width: 30px;
				height: 30px;
				border-radius: 9px;
				color: var(--ux-muted, #807D72);
				cursor: pointer;
				transition: background-color .2s ease, color .2s ease;
			}

			.su-copy:hover { color: var(--ux-ink, #26251E); background: var(--ux-canvas, #F7F7F4); }
			.su-copy svg { width: 16px; height: 16px; }
			.su-copy.is-done { color: #15803D; }

			.su-status { padding: 4px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 500; white-space: nowrap; }
			.su-status--ok { color: #15803D; background: #ECFDF3; }
			.su-status--wait { color: #92400E; background: #FFFBEB; }

			.su-items { display: grid; gap: 8px; padding: 14px 0; border-bottom: 1px solid var(--ux-line-soft, #EFEEE8); }
			.su-items li { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; gap: 12px; align-items: baseline; font-size: 14.5px; }
			.su-items__name { overflow-wrap: anywhere; }
			.su-items__qty { font: 12.5px var(--ux-mono, ui-monospace, monospace); color: var(--ux-muted, #807D72); }
			.su-items__price { font: 500 14px var(--ux-mono, ui-monospace, monospace); }

			.su-meta { display: grid; gap: 8px; padding-top: 14px; font-size: 14px; }
			.su-meta > div { display: flex; justify-content: space-between; gap: 12px; }
			.su-meta dt { color: var(--ux-muted, #807D72); }
			.su-meta dd { text-align: right; overflow-wrap: anywhere; }
			.su-meta__total { margin-top: 4px; padding-top: 10px; border-top: 1px solid var(--ux-line-soft, #EFEEE8); font-size: 16px; }
			.su-meta__total dt { color: var(--ux-ink, #26251E); }
			.su-meta__total dd { font: 600 18px var(--ux-mono, ui-monospace, monospace); }

			/* Actions */
			.su-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; animation: su-rise .55s .58s var(--ux-ease, ease) both; }

			.su-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 8px;
				min-height: 48px;
				padding: 12px 22px;
				border: 1px solid var(--ux-line-strong, #CFCDC4);
				border-radius: 999px;
				font-size: 15px;
				font-weight: 500;
				color: var(--ux-ink, #26251E);
				background: #fff;
				transition: transform .2s var(--ux-ease, ease), background-color .2s ease, border-color .2s ease;
			}

			.su-btn:hover { transform: translateY(-1px); border-color: var(--ux-ink, #26251E); }
			.su-btn svg { width: 18px; height: 18px; }
			.su-btn--primary { border-color: var(--ux-ink, #26251E); color: #fff; background: var(--ux-ink, #26251E); }
			.su-btn--primary:hover { background: #000; }
			.su-btn--ghost { border-color: transparent; background: transparent; }
			.su-btn--ghost:hover { border-color: transparent; background: #fff; }

			@keyframes su-pop { from { opacity: 0; transform: scale(.7) rotate(-4deg); } }
			@keyframes su-badge { from { opacity: 0; transform: scale(.2) rotate(-90deg); } }
			@keyframes su-rise { from { opacity: 0; transform: translateY(12px); } }
			@keyframes su-pulse { 50% { box-shadow: 0 0 0 6px rgba(245, 78, 0, .14); } }

			@media (prefers-reduced-motion: reduce) {
				.su *, .su { animation: none !important; }
				.su-confetti { display: none; }
			}
		</style>
	@endpush

	@push('scripts')
		<script>
			(function () {
				var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

				/* Elephant: celebrate once, then idle. Looked up after Vue mounts #app. */
				function startStage() {
					var stage = document.querySelector('[data-su-stage]');

					if (! stage) {
						return;
					}

					var party = stage.querySelector('.su-clip--party');
					var idle = stage.querySelector('.su-clip--idle');

					function toIdle() {
						idle.classList.add('is-on');
						party.classList.remove('is-on');

						if (! reduce) {
							idle.play().catch(function () {});
						}
					}

					if (reduce) {
						toIdle();

						return;
					}

					party.addEventListener('ended', toIdle, { once: true });

					party.play().catch(toIdle);
				}

				/* Confetti: ~140 pieces in the store colors, one burst, then stops. */
				function confetti() {
					var canvas = document.querySelector('[data-su-confetti]');

					if (! canvas || reduce || ! canvas.getContext) {
						return;
					}

					var ctx = canvas.getContext('2d');
					var ratio = window.devicePixelRatio || 1;
					var width = canvas.offsetWidth;
					var height = canvas.offsetHeight;

					canvas.width = width * ratio;
					canvas.height = height * ratio;
					ctx.scale(ratio, ratio);

					var colors = ['#F54E00', '#26251E', '#15803D', '#FDBA74', '#CFCDC4', '#3B5BFF'];
					var pieces = [];

					for (var i = 0; i < 140; i++) {
						var fromLeft = i % 2 === 0;

						pieces.push({
							x: width / 2 + (fromLeft ? -1 : 1) * (40 + Math.random() * 60),
							y: 190,
							vx: (fromLeft ? -1 : 1) * (2 + Math.random() * 6),
							vy: -(6 + Math.random() * 8),
							w: 5 + Math.random() * 6,
							h: 8 + Math.random() * 8,
							r: Math.random() * Math.PI,
							vr: (Math.random() - .5) * .3,
							c: colors[i % colors.length],
						});
					}

					var start = performance.now();

					function frame(now) {
						var t = now - start;

						ctx.clearRect(0, 0, width, height);

						pieces.forEach(function (p) {
							p.vy += .22;
							p.vx *= .985;
							p.x += p.vx;
							p.y += p.vy;
							p.r += p.vr;

							ctx.save();
							ctx.globalAlpha = Math.max(0, 1 - t / 3200);
							ctx.translate(p.x, p.y);
							ctx.rotate(p.r);
							ctx.fillStyle = p.c;
							ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h * Math.abs(Math.cos(p.r * 2)));
							ctx.restore();
						});

						if (t < 3200) {
							requestAnimationFrame(frame);
						} else {
							ctx.clearRect(0, 0, width, height);
						}
					}

					requestAnimationFrame(frame);
				}

				/* Copy the order number */
				document.addEventListener('click', function (event) {
					var button = event.target.closest('[data-su-copy]');

					if (! button || ! navigator.clipboard) {
						return;
					}

					navigator.clipboard.writeText(button.dataset.suCopy).then(function () {
						button.classList.add('is-done');
						button.setAttribute('aria-label', button.dataset.done);

						setTimeout(function () { button.classList.remove('is-done'); }, 1600);
					});
				});

				window.addEventListener('load', function () {
					setTimeout(function () {
						startStage();
						confetti();
					}, 80);
				});
			})();
		</script>
	@endpush
</x-shop::layouts>
