{{--
    Shared look and behaviour of the admin auth pages (login, forgot password):
    card + elephant stage styles, and window.admAuth = { mascot, showError, setButton, shake, reduceMotion }.
    Same mascot pattern as /opt/hfc/js/login-ia.js and the shop login.
--}}
@pushOnce('styles')
        <style>
            .adm-login {
                position: relative;
                display: flex;
                min-height: 100vh;
                min-height: 100dvh;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 18px;
                padding: 24px 16px;
                overflow: hidden;
                background:
                    radial-gradient(1100px 520px at 15% -10%, rgba(125, 211, 252, .55), transparent 60%),
                    radial-gradient(900px 600px at 110% 110%, rgba(167, 139, 250, .35), transparent 60%),
                    linear-gradient(180deg, #E0F2FE 0%, #FDF6E3 55%, #F5D58A 100%);
            }

            .adm-login__glow {
                position: absolute;
                inset: auto -10% -35% -10%;
                height: 60%;
                background: radial-gradient(closest-side, rgba(217, 160, 50, .35), transparent);
                filter: blur(20px);
                pointer-events: none;
            }

            .adm-login__card {
                position: relative;
                z-index: 1;
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
                width: 100%;
                max-width: 920px;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, .7);
                border-radius: 22px;
                background: #FFF;
                box-shadow: 0 30px 70px -25px rgba(120, 80, 20, .45), 0 2px 6px rgba(0, 0, 0, .05);
                animation: adm-rise .5s cubic-bezier(.22, 1, .36, 1) both;
            }

            /* Stage: the three clips stacked; success / fail fade in over the idle loop */
            .adm-stage {
                position: relative;
                min-height: 420px;
                background: #E9C46A url("{{ asset('media/elephpant2/reposo.webp') }}") center / cover no-repeat;
            }

            .adm-stage video {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: 30% 50%;
            }

            /* Desktop: stage on the right, so the elephant (facing left) looks at the form */
            .adm-stage { order: 2; }

            .adm-stage .clip-exito,
            .adm-stage .clip-fallo {
                z-index: 1;
                opacity: 0;
                transition: opacity .2s ease;
            }

            .adm-stage.is-exito .clip-exito,
            .adm-stage.is-fallo .clip-fallo { opacity: 1; }

            .adm-login__form {
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 36px 34px 30px;
            }

            .adm-login__form.is-shaking { animation: adm-shake .42s cubic-bezier(.36, .07, .19, .97) both; }

            .adm-login__logo { margin-bottom: 22px; }

            .adm-login__title {
                margin-bottom: 20px;
                font-size: 24px;
                font-weight: 700;
                color: #1F2937;
            }

            .adm-login__actions {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 6px;
            }

            .adm-error {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                margin: 4px 0 12px;
                padding: 9px 11px;
                border: 1px solid #FECACA;
                border-radius: 10px;
                font-size: 13px;
                line-height: 1.45;
                color: #991B1B;
                background: #FEF2F2;
            }

            .adm-error[hidden] { display: none; }
            .adm-error svg { flex: none; width: 17px; height: 17px; margin-top: 1px; }
            .adm-error.is-in { animation: adm-rise .3s cubic-bezier(.22, 1, .36, 1) both; }

            .adm-submit {
                position: relative;
                display: inline-flex;
                min-width: 150px;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 9px 18px;
                border: 1px solid #1D4ED8;
                border-radius: 10px;
                font-weight: 600;
                color: #F9FAFB;
                background: #2563EB;
                cursor: pointer;
                transition: transform .15s ease, box-shadow .2s ease, background-color .25s ease, border-color .25s ease;
            }

            .adm-submit:hover { transform: translateY(-1px); box-shadow: 0 10px 22px -10px rgba(37, 99, 235, .8); }
            .adm-submit:active { transform: translateY(0) scale(.98); }
            .adm-submit:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
            .adm-submit[disabled] { cursor: default; opacity: 1; }

            .adm-spinner {
                display: none;
                width: 16px;
                height: 16px;
                border: 2px solid rgba(255, 255, 255, .45);
                border-top-color: #FFF;
                border-radius: 50%;
                animation: adm-spin .7s linear infinite;
            }

            .adm-submit.is-loading .adm-spinner { display: inline-block; }
            .adm-submit.is-ok { border-color: #166534; background: #15803D; box-shadow: 0 10px 24px -10px rgba(21, 128, 61, .8); }

            .adm-login__powered {
                position: relative;
                z-index: 1;
                font-size: 13px;
                color: #6B4E16;
            }

            /* Hide the raw form until Vue mounts (avoids the template flash) */
            #app:not([data-v-app]) .adm-login__form form { visibility: hidden; }

            @keyframes adm-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
            @keyframes adm-spin { to { transform: rotate(360deg); } }
            @keyframes adm-shake {
                10%, 90% { transform: translateX(-1px); }
                20%, 80% { transform: translateX(3px); }
                30%, 50%, 70% { transform: translateX(-6px); }
                40%, 60% { transform: translateX(6px); }
            }

            @media (max-width: 820px) {
                .adm-login { justify-content: flex-start; }
                .adm-login__card { grid-template-columns: 1fr; max-width: 440px; }
                .adm-stage { order: 0; }
                .adm-stage { min-height: 0; aspect-ratio: 16 / 10; }
                .adm-stage video { object-position: 35% 20%; }
                .adm-login__form { padding: 26px 22px 24px; }
                .adm-login__logo { margin-bottom: 16px; }
            }

            @media (prefers-reduced-motion: reduce) {
                .adm-login__card, .adm-error.is-in, .adm-login__form.is-shaking { animation: none; }
                .adm-stage video { display: none; }
                .adm-submit, .adm-stage video { transition: none; }
            }
        </style>
@endPushOnce

@pushOnce('scripts')
    <script>
        (function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            var mascot = (function () {
                var turn = 0;

                function parts() {
                    var stage = document.querySelector('[data-adm-mascot]');

                    if (! stage) {
                        return null;
                    }

                    return {
                        stage: stage,
                        idle: stage.querySelector('.clip-reposo'),
                        ok: stage.querySelector('.clip-exito'),
                        bad: stage.querySelector('.clip-fallo'),
                    };
                }

                function play(video) {
                    try {
                        var p = video.play();

                        return p && p.catch ? p : Promise.resolve();
                    } catch (e) {
                        return Promise.reject(e);
                    }
                }

                function mood(p, name) {
                    p.stage.classList.toggle('is-exito', name === 'exito');
                    p.stage.classList.toggle('is-fallo', name === 'fallo');
                }

                return {
                    start: function () {
                        var p = parts();

                        if (p && ! reduceMotion) {
                            play(p.idle).catch(function () {});
                        }
                    },

                    fail: function () {
                        var p = parts();
                        var n = ++turn;

                        if (! p || reduceMotion) {
                            return;
                        }

                        p.ok.pause();
                        p.bad.currentTime = 0;
                        p.bad.addEventListener('ended', function () {
                            if (n === turn) {
                                mood(p, '');
                            }
                        }, { once: true });

                        mood(p, 'fallo');
                        play(p.bad).catch(function () { mood(p, ''); });
                    },

                    // Resolves when the celebration has been seen: the clip ended AND at least
                    // MIN ms passed (setTimeout), or MAX ms as a cap (autoplay blocked...).
                    success: function () {
                        var MIN = 3000;
                        var MAX = 4500;

                        return new Promise(function (done) {
                            var p = parts();
                            var n = ++turn;

                            if (! p || reduceMotion) {
                                return void setTimeout(done, 900);
                            }

                            var clipEnded = false;
                            var minElapsed = false;
                            var finished = false;

                            var finish = function () {
                                if (! finished) {
                                    finished = true;
                                    clearTimeout(cap);
                                    done();
                                }
                            };

                            var check = function () {
                                if (clipEnded && minElapsed) {
                                    finish();
                                }
                            };

                            var cap = setTimeout(finish, MAX);

                            setTimeout(function () { minElapsed = true; check(); }, MIN);

                            p.bad.pause();
                            p.ok.currentTime = 0;

                            // The success clip is short (1.8 s): hold its last frame until MIN.
                            p.ok.addEventListener('ended', function () {
                                if (n === turn) {
                                    clipEnded = true;
                                    check();
                                }
                            }, { once: true });

                            mood(p, 'exito');
                            play(p.ok).catch(function () { clipEnded = true; check(); });
                        });
                    },
                };
            })();

            

            function showError(message) {
                var box = document.querySelector('[data-adm-error]');

                if (! box) {
                    return;
                }

                box.querySelector('[data-text]').textContent = message || '';
                box.hidden = ! message;

                if (message && ! reduceMotion) {
                    box.classList.remove('is-in');
                    void box.offsetWidth;
                    box.classList.add('is-in');
                }
            }

            function setButton(button, state) {
                var label = button.querySelector('[data-label]');

                button.classList.toggle('is-loading', state === 'loading');
                button.classList.toggle('is-ok', state === 'ok');
                button.disabled = state !== 'idle';

                label.textContent = state === 'loading'
                    ? button.dataset.loading
                    : (state === 'ok' ? button.dataset.success : button.dataset.idle);
            }

            function shake() {
                var card = document.querySelector('[data-adm-card]');

                if (! card || reduceMotion) {
                    return;
                }

                card.classList.remove('is-shaking');
                void card.offsetWidth;
                card.classList.add('is-shaking');
            }

            window.admAuth = {
                mascot: mascot,
                showError: showError,
                setButton: setButton,
                shake: shake,
                reduceMotion: reduceMotion,
            };

            window.admMascot = mascot;

            // Hide the inline error as soon as the user edits a field again.
            document.addEventListener('input', function (event) {
                var box = document.querySelector('[data-adm-error]');

                if (box && ! box.hidden && event.target.closest('form')) {
                    box.hidden = true;
                }
            });

            // Back/forward cache: never come back to a stuck "loading" button.
            window.addEventListener('pageshow', function () {
                document.querySelectorAll('[data-adm-submit]').forEach(function (button) {
                    setButton(button, 'idle');

                    var form = button.closest('form');

                    if (form) {
                        delete form.dataset.sending;
                    }
                });
            });

            window.addEventListener('load', function () {
                setTimeout(function () { mascot.start(); }, 60);
            });
        })();
    </script>
@endPushOnce
