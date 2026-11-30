<v-flash-item
    v-for='flash in flashes'
    :key='flash.uid'
    :flash="flash"
    @onRemove="remove($event)"
/>

@pushOnce('scripts')
    <!--
        Toast (styles in public/ux/phpeitor-ux.css). It used to disappear after 1 s,
        too fast to read; now it stays 4.5–7 s depending on the type, pauses while
        the pointer or focus is on it, and shows the remaining time as a bar.
    -->
    <script
        type="text/x-template"
        id="v-flash-item-template"
    >
        <div
            class="ux-toast"
            :class="'ux-toast--' + type"
            :style="{ '--ux-duration': duration + 'ms' }"
            :role="type === 'error' || type === 'warning' ? 'alert' : 'status'"
            @mouseenter="pause"
            @mouseleave="resume"
            @focusin="pause"
            @focusout="resume"
        >
            <span class="ux-toast__icon" aria-hidden="true">
                <svg v-if="type === 'success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <svg v-else-if="type === 'error'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                <svg v-else-if="type === 'warning'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg>
                <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/></svg>
            </span>

            <div class="ux-toast__body">
                <p class="ux-toast__title">@{{ titles[type] }}</p>

                <p class="ux-toast__msg">@{{ flash.message }}</p>
            </div>

            <button
                type="button"
                class="ux-toast__close"
                aria-label="@lang('shop::app.ux.toast.close')"
                @click="remove"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>

            <span class="ux-toast__bar" aria-hidden="true"></span>
        </div>
    </script>

    <script type="module">
        app.component('v-flash-item', {
            template: '#v-flash-item-template',

            props: ['flash'],

            data() {
                return {
                    titles: @json(trans('shop::app.ux.toast')),

                    timer: null,

                    startedAt: 0,

                    remaining: 0,
                };
            },

            computed: {
                type() {
                    return ['success', 'error', 'warning', 'info'].includes(this.flash.type)
                        ? this.flash.type
                        : 'info';
                },

                duration() {
                    return { success: 4500, info: 4500, warning: 6000, error: 7000 }[this.type];
                },
            },

            created() {
                this.remaining = this.duration;

                this.resume();
            },

            beforeUnmount() {
                clearTimeout(this.timer);
            },

            methods: {
                pause() {
                    if (! this.timer) {
                        return;
                    }

                    clearTimeout(this.timer);

                    this.timer = null;

                    this.remaining -= Date.now() - this.startedAt;
                },

                resume() {
                    if (this.timer) {
                        return;
                    }

                    this.startedAt = Date.now();

                    this.timer = setTimeout(() => this.remove(), Math.max(this.remaining, 800));
                },

                remove() {
                    clearTimeout(this.timer);

                    this.$emit('onRemove', this.flash);
                },
            },
        });
    </script>
@endpushOnce
