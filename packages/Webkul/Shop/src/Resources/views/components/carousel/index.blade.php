@props([
    'options',
    'hero' => false,
])

<v-carousel
    :images="{{ json_encode($options['images'] ?? []) }}"
    :hero="{{ $hero ? 'true' : 'false' }}"
>
    <div class="overflow-hidden">
        <div class="shimmer aspect-[2.743/1] max-h-screen w-screen"></div>
    </div>
</v-carousel>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-carousel-template"
    >
        <div
            class="ux-hero relative m-auto flex w-full overflow-hidden"
            :class="{ 'is-paused': paused || hovering, 'is-running': running }"
            role="region"
            aria-roledescription="carousel"
            aria-label="@lang('shop::app.ux.hero.label')"
            @mouseenter="hover(true)"
            @mouseleave="hover(false)"
            @focusin="hover(true)"
            @focusout="hover(false)"
        >
            <!-- Slider -->
            <div
                class="inline-flex translate-x-0 cursor-pointer transition-transform duration-700 ease-out will-change-transform"
                ref="sliderContainer"
            >
                <div
                    class="max-h-screen w-screen bg-cover bg-no-repeat"
                    v-for="(image, index) in images"
                    :key="index"
                    @click="visitLink(image)"
                    ref="slide"
                >
                    <template v-if="isVideo(image.image)">
                        <video
                            class="aspect-[2.743/1] max-h-full w-full max-w-full select-none object-cover transition-transform duration-300 ease-in-out will-change-transform"
                            :key="'video-' + index + '-' + (image.image || '')"
                            :src="image.image"
                            autoplay
                            muted
                            loop
                            playsinline
                            preload="auto"
                            @loadeddata="playVideo($event)"
                            @canplay="playVideo($event)"
                            tabindex="0"
                        >
                        </video>
                    </template>

                    <template v-else>
                        <x-shop::media.images.lazy
                            class="aspect-[2.743/1] max-h-full w-full max-w-full select-none object-cover transition-transform duration-300 ease-in-out will-change-transform"
                            ::lazy="index === 0 ? false : true"
                            ::src="image.image"
                            ::srcset="getImageSrcset(image.image)"
                            ::sizes="
                                '(max-width: 525px) 525px, ' +
                                '(max-width: 1024px) 1024px, ' +
                                '(max-width: 1600px) 1280px, ' +
                                '1920px'
                            "
                            ::alt="image?.title || 'Carousel Image ' + (index + 1)"
                            tabindex="0"
                            ::fetchpriority="index === 0 ? 'high' : 'low'"
                            ::decoding="index === 0 ? 'sync' : 'async'"
                        />
                    </template>
                </div>
            </div>

            <!-- Home hero copy: fixed message over the slides (phpeitor-ux.css .ux-hero__copy) -->
            <div
                class="ux-hero__copy"
                v-if="hero"
            >
                <div v-pre>
                    @php
                        $uxHeroCategory = app(\Webkul\Category\Repositories\CategoryRepository::class)
                            ->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id)
                            ->first();
                    @endphp

                    <p class="ux-hero__kicker">@lang('shop::app.ux.hero.kicker')</p>

                    <h1 class="ux-hero__title">@lang('shop::app.ux.hero.title')</h1>

                    <p class="ux-hero__text">@lang('shop::app.ux.hero.text')</p>

                    <div class="ux-hero__ctas">
                        <a
                            class="ux-hero__cta ux-hero__cta--primary"
                            href="{{ $uxHeroCategory?->url ?? route('shop.home.index') }}"
                        >
                            @lang('shop::app.ux.hero.cta-primary')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>

                        <a
                            class="ux-hero__cta"
                            href="{{ url('php-elephpant') }}"
                        >
                            @lang('shop::app.ux.hero.cta-secondary')
                        </a>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <span
                class="ux-hero__arrow ux-hero__arrow--prev icon-arrow-left"
                :class="{
                    'cursor-not-allowed': direction == 'ltr' && currentIndex == 0,
                    'cursor-pointer hover:opacity-100': direction == 'ltr' ? currentIndex > 0 : currentIndex <= 0
                }"
                role="button"
                aria-label="@lang('shop::components.carousel.previous')"
                tabindex="0"
                v-if="images?.length >= 2"
                @click="navigate('prev')"
            >
            </span>

            <span
                class="ux-hero__arrow ux-hero__arrow--next icon-arrow-right"
                :class="{
                    'cursor-not-allowed': direction == 'rtl' && currentIndex == 0,
                    'cursor-pointer hover:opacity-100': direction == 'rtl' ? currentIndex < 0 : currentIndex >= 0
                }"
                role="button"
                aria-label="@lang('shop::components.carousel.next')"
                tabindex="0"
                v-if="images?.length >= 2"
                @click="navigate('next')"
            >
            </span>

            <!-- Controls: progress segments (fill = time left on the slide), counter, pause -->
            <div
                class="ux-hero__bar"
                v-if="images?.length >= 2"
            >
                <div class="ux-hero__segs">
                    <button
                        type="button"
                        v-for="(image, index) in images"
                        :key="index"
                        class="ux-hero__seg"
                        :class="{ 'is-done': index < Math.abs(currentIndex), 'is-on': index === Math.abs(currentIndex) }"
                        :aria-label="'@lang('shop::app.ux.hero.go-to')'.replace(':n', index + 1)"
                        :aria-current="index === Math.abs(currentIndex) ? 'true' : null"
                        @click="navigateByPagination(index)"
                    >
                        <span
                            :key="'fill-' + cycle"
                            :style="{ animationDuration: interval + 'ms' }"
                        ></span>
                    </button>
                </div>

                <span
                    class="ux-hero__count"
                    aria-hidden="true"
                >@{{ String(Math.abs(currentIndex) + 1).padStart(2, '0') }} / @{{ String(images.length).padStart(2, '0') }}</span>

                <button
                    type="button"
                    class="ux-hero__pause"
                    :aria-label="paused ? '@lang('shop::app.ux.hero.play')' : '@lang('shop::app.ux.hero.pause')'"
                    :aria-pressed="paused ? 'true' : 'false'"
                    @click="togglePause"
                >
                    <svg v-if="paused" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
                    <svg v-else viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6.5" y="5" width="3.6" height="14" rx="1"/><rect x="13.9" y="5" width="3.6" height="14" rx="1"/></svg>
                </button>
            </div>
        </div>
    </script>

    <script type="module">
        app.component("v-carousel", {
            template: '#v-carousel-template',

            props: {
                images: { type: Array, default: () => [] },

                hero: { type: Boolean, default: false },
            },

            data() {
                return {
                    isDragging: false,
                    startPos: 0,
                    currentTranslate: 0,
                    prevTranslate: 0,
                    animationID: 0,
                    currentIndex: 0,
                    slider: '',
                    slides: [],
                    autoPlayInterval: null,
                    direction: 'ltr',
                    startFrom: 1,
                    interval: 6000,
                    cycle: 0,
                    paused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                    hovering: false,
                    running: false,
                };
            },

            mounted() {
                this.slider = this.$refs.sliderContainer;

                if (
                    this.$refs.slide
                    && typeof this.$refs.slide[Symbol.iterator] === 'function'
                ) {
                    this.slides = Array.from(this.$refs.slide);
                }

                // Use requestIdleCallback for non-critical initialization
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(() => {
                        this.init();
                        setTimeout(() => {
                            this.play();
                        }, 4000);
                    });
                } else {
                    setTimeout(() => {
                        this.init();
                        setTimeout(() => {
                            this.play();
                        }, 4000);
                    });
                }
            },

            beforeUnmount() {
                this.cleanup();
            },

            methods: {
                init() {
                    this.direction = document.dir;

                    if (this.direction == 'rtl') {
                        this.startFrom = -1;
                    }

                    this.slides.forEach((slide, index) => {
                        slide.querySelector('img')?.addEventListener('dragstart', (e) => e.preventDefault());

                        slide.addEventListener('mousedown', this.handleDragStart);

                        slide.addEventListener('touchstart', this.handleDragStart, { passive: true });

                        slide.addEventListener('mouseup', this.handleDragEnd);

                        slide.addEventListener('mouseleave', this.handleDragEnd);

                        slide.addEventListener('touchend', this.handleDragEnd, { passive: true });

                        slide.addEventListener('mousemove', this.handleDrag);

                        slide.addEventListener('touchmove', this.handleDrag, { passive: true });
                    });

                    window.addEventListener('resize', this.setPositionByIndex);
                },

                handleDragStart(event) {
                    this.startPos = event.type === 'mousedown' ? event.clientX : event.touches[0].clientX;

                    this.isDragging = true;

                    this.animationID = requestAnimationFrame(this.animation);
                },

                handleDrag(event) {
                    if (! this.isDragging) {
                        return;
                    }

                    const currentPosition = event.type === 'mousemove' ? event.clientX : event.touches[0].clientX;

                    this.currentTranslate = this.prevTranslate + currentPosition - this.startPos;
                },

                handleDragEnd(event) {
                    clearInterval(this.autoPlayInterval);

                    cancelAnimationFrame(this.animationID);

                    this.isDragging = false;

                    const movedBy = this.currentTranslate - this.prevTranslate;

                    if (this.direction == 'ltr') {
                        if (
                            movedBy < -100
                            && this.currentIndex < this.slides.length - 1
                        ) {
                            this.currentIndex += 1;
                        }

                        if (
                            movedBy > 100
                            && this.currentIndex > 0
                        ) {
                            this.currentIndex -= 1;
                        }
                    } else {
                        if (
                            movedBy > 100
                            && this.currentIndex < this.slides.length - 1
                        ) {
                            if (Math.abs(this.currentIndex) != this.slides.length - 1) {
                                this.currentIndex -= 1;
                            }
                        }

                        if (
                            movedBy < -100
                            && this.currentIndex < 0
                        ) {
                            this.currentIndex += 1;
                        }
                    }

                    this.setPositionByIndex();

                    this.play();
                },

                animation() {
                    this.setSliderPosition();

                    if (this.isDragging) {
                        requestAnimationFrame(this.animation);
                    }
                },

                setPositionByIndex() {
                    this.currentTranslate = this.currentIndex * -window.innerWidth;

                    this.prevTranslate = this.currentTranslate;

                    this.setSliderPosition();

                    this.playActiveSlideMedia();
                },

                setSliderPosition() {
                    if (this.slider) {
                        this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                    }
                },

                visitLink(image) {
                    if (image.link) {
                        window.location.href = image.link;
                    }
                },

                isVideo(imagePath) {
                    const normalizedPath = (imagePath || '').split('?')[0].toLowerCase();

                    return normalizedPath.endsWith('.webm');
                },

                playVideo(event) {
                    const video = event?.target;

                    if (! video) {
                        return;
                    }

                    video.muted = true;

                    if (video.readyState === 0) {
                        video.load();
                    }

                    const promise = video.play();

                    if (promise && typeof promise.catch === 'function') {
                        promise.catch(() => {});
                    }
                },

                playActiveSlideMedia() {
                    const activeIndex = Math.abs(this.currentIndex);

                    this.slides.forEach((slide, index) => {
                        const video = slide.querySelector('video');

                        if (! video) {
                            return;
                        }

                        if (index === activeIndex) {
                            video.muted = true;

                            if (video.readyState === 0) {
                                video.load();
                            }

                            const promise = video.play();

                            if (promise && typeof promise.catch === 'function') {
                                promise.catch(() => {});
                            }
                        } else {
                            video.pause();

                            video.currentTime = 0;
                        }
                    });
                },

                getImageSrcset(imagePath) {
                    const normalizedPath = (imagePath || '').split('?')[0].toLowerCase();

                    if (normalizedPath.endsWith('.gif') || normalizedPath.endsWith('.webm')) {
                        return null;
                    }

                    return imagePath + ' 1920w, ' + imagePath.replace('storage', 'cache/large') + ' 1280w,' + imagePath.replace('storage', 'cache/medium') + ' 1024w, ' + imagePath.replace('storage', 'cache/small') + ' 525w';
                },

                navigate(type) {
                    clearInterval(this.autoPlayInterval);

                    if (this.direction === 'rtl') {
                        type === 'next' ? this.prev() : this.next();
                    } else {
                        type === 'next' ? this.next() : this.prev();
                    }

                    this.setPositionByIndex();

                    this.play();
                },

                next() {
                    this.currentIndex = (this.currentIndex + this.startFrom) % this.images.length;
                },

                prev() {
                    this.currentIndex = this.direction == 'ltr'
                        ? this.currentIndex > 0 ? this.currentIndex - 1 : 0
                        : this.currentIndex < 0 ? this.currentIndex + 1 : 0;
                },

                navigateByPagination(index) {
                    this.direction == 'rtl' ? index = -index : '';

                    clearInterval(this.autoPlayInterval);

                    this.currentIndex = index;

                    this.setPositionByIndex();

                    this.play();
                },

                play() {
                    clearInterval(this.autoPlayInterval);

                    // Restart the active segment's fill so it matches the new timer.
                    this.cycle++;

                    this.running = ! (this.paused || this.hovering || this.images.length < 2);

                    if (! this.running) {
                        return;
                    }

                    this.autoPlayInterval = setInterval(() => {
                        this.currentIndex = (this.currentIndex + this.startFrom) % this.images.length;

                        this.setPositionByIndex();

                        this.cycle++;
                    }, this.interval);
                },

                togglePause() {
                    this.paused = ! this.paused;

                    this.play();
                },

                // Hold the slide while the pointer or keyboard focus is on it (WCAG 2.2.2).
                hover(state) {
                    if (this.hovering === state) {
                        return;
                    }

                    this.hovering = state;

                    this.play();
                },

                cleanup() {
                    // Clear intervals and animation frames
                    clearInterval(this.autoPlayInterval);
                    cancelAnimationFrame(this.animationID);

                    // Remove event listeners
                    if (this.slides) {
                        this.slides.forEach(slide => {
                            slide.removeEventListener('mousedown', this.handleDragStart);
                            slide.removeEventListener('touchstart', this.handleDragStart);
                            slide.removeEventListener('mouseup', this.handleDragEnd);
                            slide.removeEventListener('mouseleave', this.handleDragEnd);
                            slide.removeEventListener('touchend', this.handleDragEnd);
                            slide.removeEventListener('mousemove', this.handleDrag);
                            slide.removeEventListener('touchmove', this.handleDrag);
                        });
                    }

                    window.removeEventListener('resize', this.setPositionByIndex);
                },
            },
        });
    </script>
@endpushOnce
