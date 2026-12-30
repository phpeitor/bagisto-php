/*
 * PHPEITOR storefront UX layer (see phpeitor-ux.css).
 * Works on top of Vue: elements rendered later (product carousels loaded by API)
 * are picked up by a MutationObserver.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // URL (with ?v=) of the lazily loaded 3D brain, given by the layout on this <script>.
    var ai3dSrc = (document.currentScript && document.currentScript.getAttribute('data-ai3d')) || '';

    /* ---------- 1. Logo sweep: once on load / when visible, again on hover ---------- */
    function trace(svg) {
        var sweep = svg && svg.querySelector('animateTransform');

        if (! sweep || reduceMotion || typeof sweep.beginElement !== 'function') {
            return;
        }

        var now = Date.now();

        // Ignore re-triggers while a sweep is still running.
        if (now - (svg._uxLast || 0) < 3200) {
            return;
        }

        svg._uxLast = now;

        sweep.beginElement();
    }

    function bindLogos() {
        document.querySelectorAll('svg.phpeitor-brand-header, svg.phpeitor-logo').forEach(function (svg) {
            if (svg.dataset.uxBound) {
                return;
            }

            svg.dataset.uxBound = '1';

            var hoverTarget = svg.closest('a') || svg.parentElement;

            hoverTarget.addEventListener('mouseenter', function () { trace(svg); });
            hoverTarget.addEventListener('focusin', function () { trace(svg); });

            if (svg.classList.contains('phpeitor-logo') && 'IntersectionObserver' in window) {
                // Footer wordmark: trace when it scrolls into view.
                new IntersectionObserver(function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            trace(svg);
                        }
                    });
                }, { threshold: .6 }).observe(svg);
            } else if (svg.getBoundingClientRect().width > 0) {
                setTimeout(function () { trace(svg); }, 350);
            }
        });
    }

    /* ---------- 3. Scroll reveal ---------- */
    var revealObserver = ('IntersectionObserver' in window && ! reduceMotion)
        ? new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: .08 })
        : null;

    function reveal(el, delay) {
        if (! revealObserver || el.dataset.uxReveal) {
            return;
        }

        el.dataset.uxReveal = '1';

        // Never hide what is already on screen (no flash of hidden content).
        if (el.getBoundingClientRect().top < window.innerHeight * .92) {
            return;
        }

        el.style.setProperty('--ux-delay', (delay || 0) + 'ms');
        el.classList.add('ux-reveal');
        revealObserver.observe(el);
    }

    function scan() {
        var main = document.getElementById('main');

        if (! main) {
            return;
        }

        // Home/category sections; very tall ones reveal their parts instead.
        Array.prototype.forEach.call(main.children, function (section) {
            if (section.offsetHeight > window.innerHeight * 1.2 && section.children.length > 1) {
                Array.prototype.forEach.call(section.children, function (part) { reveal(part, 0); });
            } else {
                reveal(section, 0);
            }
        });

        // Product cards: hover lift + small stagger per row.
        document.querySelectorAll('[data-ux-card]').forEach(function (card) {
            card.classList.add('ux-card');
        });
    }

    var scanTimer = null;

    function scheduleScan() {
        clearTimeout(scanTimer);
        scanTimer = setTimeout(function () {
            scan();
            bindLogos();
            bindAiNets();
            bindKeyboards();
            document.querySelectorAll('#app [title]').forEach(adopt);
        }, 120);
    }

    /* ---------- 4. Glass header ---------- */
    function bindHeader() {
        var header = document.querySelector('header.sticky');

        if (! header) {
            return;
        }

        var ticking = false;

        var update = function () {
            header.classList.toggle('ux-scrolled', window.scrollY > 12);
            ticking = false;
        };

        window.addEventListener('scroll', function () {
            if (! ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });

        update();
    }

    /* ---------- 6. AI neural network (theme HTML: <div data-ux-ai-net>) ---------- */
    var NS = 'http://www.w3.org/2000/svg';

    function el(name, attrs, parent) {
        var node = document.createElementNS(NS, name);

        Object.keys(attrs || {}).forEach(function (key) { node.setAttribute(key, attrs[key]); });

        if (parent) {
            parent.appendChild(node);
        }

        return node;
    }

    // Side view of a brain (front at the left) in the 632×510 board.
    var BRAIN_PATH = 'M282 282C262 244 280 192 322 178C342 158 382 154 406 166C432 150 476 158 492 186C516 196 526 232 512 256C528 282 510 316 484 320C476 342 448 352 428 342C412 354 392 352 382 340C358 352 318 346 304 326C282 320 272 302 282 282Z';

    function seeded(seed) {
        return function () {
            seed |= 0; seed = seed + 0x6D2B79F5 | 0;
            var t = Math.imul(seed ^ seed >>> 15, 1 | seed);
            t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
            return ((t ^ t >>> 14) >>> 0) / 4294967296;
        };
    }

    function buildAiNet(box) {
        if (box.dataset.uxBuilt) {
            return;
        }

        box.dataset.uxBuilt = '1';

        var inputs = (box.dataset.inputs || 'WhatsApp,CRM,Ventas,Reportes').split(',').slice(0, 5);
        var output = box.dataset.output || 'Agente IA';
        var status = box.dataset.status || 'Entrenando modelo';

        var svg = el('svg', { viewBox: '0 0 632 510', 'aria-hidden': 'true' }, box);

        // ---- Circuit brain: silhouette + inner dashed contour (PCB keep-out line)
        var brainG = el('g', { class: 'brain-g' }, svg);
        var brain = el('path', { class: 'brain', d: BRAIN_PATH }, brainG);

        el('path', { class: 'contour', d: BRAIN_PATH, transform: 'translate(400 255) scale(.92) translate(-400 -255)' }, brainG);

        var probe = svg.createSVGPoint ? svg.createSVGPoint() : null;

        function inside(x, y) {
            if (probe && brain.isPointInFill) {
                probe.x = x; probe.y = y;

                return brain.isPointInFill(probe);
            }

            return Math.pow((x - 397) / 115, 2) + Math.pow((y - 255) / 88, 2) < 1;
        }

        // Keep a pad (and its trace) at least `m` px inside the silhouette
        function roomy(x, y, m) {
            return inside(x, y) && inside(x - m, y) && inside(x + m, y) && inside(x, y - m) && inside(x, y + m);
        }

        // ---- Processor in the middle; 4 pins per side fan out with 45° bends (PCB style)
        var CX = 400;
        var CY = 254;
        var HALF = 30;
        var OFFS = [-18, -6, 6, 18];
        var SIDES = [[0, -1], [1, 0], [0, 1], [-1, 0]]; // top, right, bottom, left
        var traceG = el('g', {}, brainG);
        var traces = [];
        var entries = [];
        var bus = [];
        var rnd = seeded(11);

        SIDES.forEach(function (dir, s) {
            var side = [-dir[1], dir[0]]; // along the chip edge

            OFFS.forEach(function (o, k) {
                var sx = CX + dir[0] * (HALF + 6) + side[0] * o;
                var sy = CY + dir[1] * (HALF + 6) + side[1] * o;
                var outer = k === 0 || k === 3;
                var sign = o < 0 ? -1 : 1;

                // Bottom side, 3 inner pins: the bus that leaves the brain as its "stem"
                if (s === 2 && k > 0) {
                    var bx = sx;
                    var d = 'M' + sx + ' ' + sy + 'V330L' + (bx + 32) + ' ' + 362 + 'V426';
                    var bp = el('path', { class: 'trace bus', d: d }, traceG);

                    bus.push(bp);

                    return;
                }

                var l1 = outer ? 8 : 22;
                var l2 = outer ? 34 : 14;
                var p1 = [sx + dir[0] * l1, sy + dir[1] * l1];
                var p2 = [p1[0] + dir[0] * l2 + side[0] * sign * l2, p1[1] + dir[1] * l2 + side[1] * sign * l2];

                if (! roomy(p2[0], p2[1], 8)) {
                    p2 = p1;
                }

                // Run straight out until the edge is near (random cap so pads don't line up)
                var cap = 30 + rnd() * 90;
                var run = 0;

                while (run < cap && roomy(p2[0] + dir[0] * (run + 4), p2[1] + dir[1] * (run + 4), 11)) {
                    run += 4;
                }

                var end = [p2[0] + dir[0] * run, p2[1] + dir[1] * run];
                var path = el('path', {
                    class: 'trace',
                    d: 'M' + sx + ' ' + sy + 'L' + p1.join(' ') + 'L' + p2.join(' ') + 'L' + end.join(' '),
                }, traceG);
                var pad = el('circle', { class: 'pad', cx: end[0], cy: end[1], r: 3.6 }, traceG);
                var t = { el: path, pad: pad, x: end[0], y: end[1], side: s };

                traces.push(t);

                if (s === 3) {
                    entries.push(t);
                }
            });
        });

        // Chip body, pins, die and label
        var chip = el('g', { class: 'cpu' }, brainG);

        SIDES.forEach(function (dir) {
            var side = [-dir[1], dir[0]];

            OFFS.forEach(function (o) {
                var px = CX + dir[0] * (HALF + 3) + side[0] * o;
                var py = CY + dir[1] * (HALF + 3) + side[1] * o;

                el('rect', { class: 'pin', x: px - 3, y: py - 3, width: 6, height: 6, rx: 1 }, chip);
            });
        });

        el('rect', { class: 'body', x: CX - HALF, y: CY - HALF, width: HALF * 2, height: HALF * 2, rx: 7 }, chip);
        el('rect', { class: 'die', x: CX - 17, y: CY - 17, width: 34, height: 34, rx: 3 }, chip);
        el('circle', { class: 'dot', cx: CX - HALF + 7, cy: CY - HALF + 7, r: 2.2 }, chip);
        el('text', { x: CX, y: CY + 5, 'text-anchor': 'middle' }, chip).textContent = 'AI';

        // ---- Input chips: orthogonal + 45° traces into the left-side pads
        var inY = inputs.map(function (_, i, all) { return 268 + (i - (all.length - 1) / 2) * 64; });
        var wires = [];

        entries.sort(function (a, b) { return a.y - b.y; });

        inputs.forEach(function (label, i) {
            var t = entries[Math.min(i, entries.length - 1)] || traces[0];
            var dy = t.y - inY[i];
            var x0 = Math.max(176, Math.min(214, t.x - 14 - Math.abs(dy)));
            var wire = el('path', {
                class: 'wire',
                d: 'M160 ' + inY[i] + 'H' + x0 + 'L' + (x0 + Math.abs(dy)) + ' ' + t.y + 'H' + t.x,
            }, svg);

            // over the brain fill, under the board traces: it reaches its pad
            brainG.insertBefore(wire, traceG);
            wires.push({ el: wire, to: t });

            var g = el('g', { class: 'chip' }, svg);

            el('rect', { x: 28, y: inY[i] - 18, width: 132, height: 36, rx: 10 }, g);
            el('circle', { class: 'led', cx: 44, cy: inY[i], r: 3 }, g);
            el('text', { x: 98, y: inY[i] + 5, 'text-anchor': 'middle' }, g).textContent = label.trim();
            wires[i].chip = g;
        });

        // ---- Output chip at the end of the bus
        var outChip = el('g', { class: 'chip out' }, svg);

        el('rect', { x: 368, y: 426, width: 140, height: 38, rx: 12 }, outChip);
        el('text', { x: 438, y: 450, 'text-anchor': 'middle' }, outChip).textContent = output;

        // ---- Training status + bar
        var text = el('text', { class: 'status', x: 28, y: 52 }, svg);
        var pct = el('tspan', { class: 'pct' });

        text.appendChild(document.createTextNode(status + ' · '));
        text.appendChild(pct);
        el('rect', { class: 'track', x: 28, y: 66, width: 230, height: 6, rx: 3 }, svg);

        var fill = el('rect', { class: 'fill', x: 28, y: 66, width: 0, height: 6, rx: 3 }, svg);

        if (reduceMotion) {
            pct.textContent = '100%';
            fill.setAttribute('width', 230);

            return;
        }

        function hot(node, ms) {
            node.classList.add('is-hot');
            clearTimeout(node._hot);
            node._hot = setTimeout(function () { node.classList.remove('is-hot'); }, ms);
        }

        // A dot rides an SVG path with getPointAtLength (backwards when `rev`).
        function ride(path, ms, done, rev) {
            var len = path.getTotalLength();
            var dot = el('rect', { class: 'pulse', width: 6, height: 6, rx: 1 }, svg);
            var start = null;

            hot(path, ms + 250);

            (function step(now) {
                start = start || now;

                var t = Math.min((now - start) / ms, 1);
                var p = path.getPointAtLength(len * (rev ? 1 - t : t));

                dot.setAttribute('x', p.x - 3);
                dot.setAttribute('y', p.y - 3);

                if (t < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    dot.remove();

                    if (done) {
                        done();
                    }
                }
            })(performance.now());
        }

        var fires = 0;

        // Input chip → wire → left pad → trace into the CPU → CPU computes → 1-2 traces out
        // to their pads; every 3rd result goes down the bus to "Agente IA".
        function fire() {
            var w = wires[Math.floor(Math.random() * wires.length)];

            hot(w.chip, 400);
            ride(w.el, 480, function () {
                hot(w.to.pad, 500);
                ride(w.to.el, 360, function () {
                    hot(chip, 420);

                    var outs = traces.filter(function (t) { return t.side !== 3; });
                    var n = 1 + Math.floor(Math.random() * 2);

                    for (var k = 0; k < n; k++) {
                        (function (t, delay) {
                            setTimeout(function () {
                                ride(t.el, 420, function () { hot(t.pad, 650); });
                            }, delay);
                        })(outs[Math.floor(Math.random() * outs.length)], k * 120);
                    }

                    if (++fires % 3 === 0) {
                        hot(brain, 450);
                        bus.forEach(function (b, i) {
                            setTimeout(function () { ride(b, 520, i === 1 ? function () { hot(outChip, 520); } : null); }, i * 70);
                        });
                    }
                }, true);
            });
        }

        // Every few seconds the whole board "thinks": a ring of light from the CPU outwards.
        function think() {
            hot(chip, 900);
            traces.forEach(function (t) {
                var d = Math.hypot(t.x - CX, t.y - CY);

                setTimeout(function () { hot(t.el, 380); hot(t.pad, 420); }, d * 6);
            });
            hot(brain, 1100);
        }
        var running = false;
        var progress = 0;
        var ticks = 0;

        function tick() {
            if (! running) {
                return;
            }

            fire();

            if (++ticks % 12 === 0) {
                think();
            }

            progress = (progress + 1.5) % 101;
            pct.textContent = Math.round(progress) + '%';
            fill.setAttribute('width', (230 * progress / 100).toFixed(1));

            setTimeout(tick, 680);
        }

        // Only animate while visible and the tab is active.
        var visible = false;

        function sync() {
            var should = visible && ! document.hidden;

            if (should && ! running) {
                running = true;
                tick();
            } else if (! should) {
                running = false;
            }
        }

        document.addEventListener('visibilitychange', sync);

        // The 3D version (ai-brain-3d.js) stops this one when it takes over.
        box._uxSvgStop = function () {
            visible = false;
            sync();
            document.removeEventListener('visibilitychange', sync);
        };

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                sync();
            }).observe(box);
        } else {
            visible = true;
            sync();
        }
    }

    /* 3D brain (Three.js + GSAP, public/ux/ai-brain-3d.js, ~0.6 MB): loaded only when the
     * section comes near the screen, with WebGL and without «reduce motion». The SVG above
     * is drawn first and stays as the fallback if the module or WebGL fail. */
    var ai3d = null;

    function webgl() {
        try {
            var c = document.createElement('canvas');

            return !! (window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl')));
        } catch (e) {
            return false;
        }
    }

    function upgradeAiNet(box) {
        if (box.dataset.ux3dPending || reduceMotion || ! ai3dSrc || ! ('IntersectionObserver' in window) || ! webgl()) {
            return;
        }

        box.dataset.ux3dPending = '1';

        var io = new IntersectionObserver(function (entries) {
            if (! entries[0].isIntersecting) {
                return;
            }

            io.disconnect();

            ai3d = ai3d || import(ai3dSrc);
            ai3d.then(function (mod) { mod.default(box); }).catch(function () { /* SVG stays */ });
        }, { rootMargin: '400px 0px' });

        io.observe(box);
    }

    function bindAiNets() {
        document.querySelectorAll('[data-ux-ai-net]').forEach(function (box) {
            buildAiNet(box);
            upgradeAiNet(box);
        });
    }

    /* ---------- 7. Tooltips instead of native title ----------
     * Any element with title="" (Bagisto's wishlist/compare/cart buttons, theme links…)
     * gets the styled tooltip; the title moves to data-ux-tip so the browser's own
     * yellow box never shows. The text is kept as aria-label when there is none. */
    var tip = null;
    var tipFor = null;
    var tipTimer = null;
    var SKIP = /^(IFRAME|svg|title|LINK|STYLE|ABBR|INPUT|SELECT|TEXTAREA)$/;

    function adopt(node) {
        if (! node || node.nodeType !== 1 || SKIP.test(node.tagName) || node.namespaceURI !== 'http://www.w3.org/1999/xhtml') {
            return;
        }

        var text = (node.getAttribute('title') || '').trim();

        node.removeAttribute('title');

        if (! text) {
            return;
        }

        node.dataset.uxTip = text;

        if (! node.hasAttribute('aria-label') && ! node.textContent.trim()) {
            node.setAttribute('aria-label', text);
        }
    }

    function tipTarget(node) {
        while (node && node.nodeType === 1) {
            // Never on the PHPEITOR wordmark, wherever it is (header, cart, checkout, errors).
            if (node.hasAttribute('data-ux-no-tip') || (node.querySelector && node.querySelector('svg.phpeitor-brand-header, svg.phpeitor-logo'))) {
                return null;
            }

            if (node.hasAttribute('title')) {
                adopt(node);
            }

            if (node.dataset && node.dataset.uxTip) {
                return node;
            }

            // Icon-only controls (cart, compare, wishlist…): show their aria-label.
            if (node.matches && node.matches('a, button, [role="button"], [tabindex]') && node.getAttribute('aria-label') && ! node.textContent.trim()) {
                node.dataset.uxTip = node.getAttribute('aria-label');

                return node;
            }

            node = node.parentElement;
        }

        return null;
    }

    function showTip(target) {
        if (! tip) {
            tip = document.createElement('div');
            tip.className = 'ux-tip';
            tip.setAttribute('role', 'tooltip');
            tip.id = 'ux-tip';
            document.body.appendChild(tip);
        }

        tipFor = target;
        tip.textContent = target.dataset.uxTip;
        target.setAttribute('aria-describedby', 'ux-tip');

        var r = target.getBoundingClientRect();
        var w = tip.offsetWidth;
        var h = tip.offsetHeight;
        var below = r.top < h + 14;
        var left = Math.min(Math.max(8, r.left + r.width / 2 - w / 2), window.innerWidth - w - 8);

        tip.style.left = left + 'px';
        tip.style.top = (below ? r.bottom + 8 : r.top - h - 8) + 'px';
        tip.style.setProperty('--ux-tip-x', (r.left + r.width / 2 - left) + 'px');
        tip.classList.toggle('is-below', below);
        tip.classList.add('is-on');
    }

    function hideTip() {
        clearTimeout(tipTimer);

        if (tipFor) {
            tipFor.removeAttribute('aria-describedby');
            tipFor = null;
        }

        if (tip) {
            tip.classList.remove('is-on');
        }
    }

    function bindTooltips() {
        document.addEventListener('pointerover', function (event) {
            if (event.pointerType === 'touch') {
                return;
            }

            var target = tipTarget(event.target);

            if (target === tipFor) {
                return;
            }

            hideTip();

            if (target) {
                tipTimer = setTimeout(function () { showTip(target); }, 250);
            }
        });

        document.addEventListener('focusin', function (event) {
            var target = tipTarget(event.target);

            hideTip();

            if (target && event.target.matches(':focus-visible')) {
                showTip(target);
            }
        });

        document.addEventListener('focusout', hideTip);
        document.addEventListener('pointerdown', hideTip);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                hideTip();
            }
        });
        window.addEventListener('scroll', hideTip, { passive: true });

        document.querySelectorAll('[title]').forEach(adopt);
    }

    /* ---------- 8. Pixel keyboard over the "Software meets hardware" image ----------
     * The theme block (static content "Contenedor de Juegos") shows a Behance image whose
     * bottom part is a 12×4 grid of pixel glyphs. We lay a transparent grid on top of it:
     * keys get pressed (inverted + sink) while a terminal line types above, pixels burst
     * out of each key, and every few cycles a wave runs across the board. Mouse hover,
     * click and the real keyboard (1-0, a e o u, arrows) press keys too.
     * Positions are % of the 1400×2183 source image. Paused off-screen / hidden tab. */
    function hel(name, attrs, parent) {
        var node = document.createElement(name);

        Object.keys(attrs || {}).forEach(function (key) { node.setAttribute(key, attrs[key]); });

        if (parent) {
            parent.appendChild(node);
        }

        return node;
    }

    var KB_IMG = '88552d130683597.6185433acdc8e';
    var KB_PHRASES = ['soft + hard', 'npm run phpeitor', 'plantilla.zip ✓', '1 2 3 → deploy'];
    var KB_KEYS = {
        '1': [0, 0], '2': [0, 1], '3': [0, 2], '4': [0, 3], '5': [0, 4], '6': [0, 5], '7': [0, 6], '8': [0, 7], '9': [0, 8], '0': [0, 9],
        arrowup: [0, 10], arrowdown: [0, 11],
        a: [1, 0], 'ą': [1, 1], e: [1, 2], 'ę': [1, 3], o: [1, 4], 'ó': [1, 5], u: [1, 6], arrowleft: [1, 8], arrowright: [1, 9], '→': [1, 9],
    };
    var KB_COLORS = ['#F54E00', '#E4E2D6', '#A78BFA', '#F54E00'];

    /* The card is a flex item: it stretches to the height of its taller sibling (and can be
     * wider than the image on big screens), so an overlay with inset:0 drifts off the photo.
     * Pin the overlay to the image's own box and keep it pinned on resize / lazy load. */
    function pinToImage(root, img) {
        function sync() {
            root.style.left = img.offsetLeft + 'px';
            root.style.top = img.offsetTop + 'px';
            root.style.width = img.offsetWidth + 'px';
            root.style.height = img.offsetHeight + 'px';
        }

        sync();
        img.addEventListener('load', sync);
        window.addEventListener('resize', sync);

        if (window.ResizeObserver) {
            new ResizeObserver(sync).observe(img);
        }
    }

    function buildKeyboard(img) {
        var card = img.parentElement;

        if (! card || card.querySelector('.ux-kb')) {
            return;
        }

        card.classList.add('ux-kb-card');

        var root = hel('div', { class: 'ux-kb', 'aria-hidden': 'true' }, card);
        pinToImage(root, img);
        var term = hel('div', { class: 'ux-kb__term' }, root);
        var prompt = hel('span', { class: 'ux-kb__prompt' }, term);
        var typed = hel('span', { class: 'ux-kb__typed' }, term);

        prompt.textContent = '>';
        hel('span', { class: 'ux-kb__caret' }, term);

        var grid = hel('div', { class: 'ux-kb__grid' }, root);
        var keys = [];

        for (var r = 0; r < 4; r++) {
            for (var c = 0; c < 12; c++) {
                if (r === 3 && c > 8) {
                    continue; // the last row has 9 glyphs
                }

                var key = hel('span', { class: 'ux-kb__key', style: 'grid-row:' + (r + 1) + ';grid-column:' + (c + 1) }, grid);

                key._rc = [r, c];
                keys.push(key);
            }
        }

        function keyAt(rc) {
            for (var i = 0; i < keys.length; i++) {
                if (keys[i]._rc[0] === rc[0] && keys[i]._rc[1] === rc[1]) {
                    return keys[i];
                }
            }
        }

        function burst(key) {
            if (reduceMotion || ! key.animate) {
                return;
            }

            var gr = grid.getBoundingClientRect();
            var kr = key.getBoundingClientRect();
            var x = kr.left - gr.left + kr.width / 2;
            var y = kr.top - gr.top + kr.height / 2;
            var unit = Math.max(3, kr.width / 12);

            for (var i = 0; i < 7; i++) {
                var px = hel('span', { class: 'ux-kb__px' }, grid);
                var dx = (Math.random() - .5) * kr.width * 2.2;
                var up = kr.height * (1.1 + Math.random() * 1.4);
                var size = unit * (Math.random() < .3 ? 2 : 1);

                px.style.cssText = 'left:' + x + 'px;top:' + y + 'px;width:' + size + 'px;height:' + size + 'px;background:' + KB_COLORS[i % KB_COLORS.length];

                // 8-bit arc: snap to the pixel grid with steps()
                px.animate([
                    { transform: 'translate(-50%,-50%)', opacity: 1 },
                    { transform: 'translate(calc(-50% + ' + dx * .6 + 'px), calc(-50% - ' + up + 'px))', opacity: 1, offset: .45 },
                    { transform: 'translate(calc(-50% + ' + dx + 'px), calc(-50% - ' + up * .35 + 'px))', opacity: 0 },
                ], { duration: 650 + Math.random() * 300, easing: 'steps(9, end)' }).onfinish = (function (p) {
                    return function () { p.remove(); };
                })(px);
            }
        }

        function press(key, quiet) {
            if (! key) {
                return;
            }

            key.classList.remove('is-down');
            void key.offsetWidth; // restart the CSS animation
            key.classList.add('is-down');

            clearTimeout(key._t);
            key._t = setTimeout(function () { key.classList.remove('is-down'); }, 420);

            if (! quiet) {
                burst(key);
            }
        }

        function keyForChar(ch) {
            var rc = KB_KEYS[ch.toLowerCase()];

            return rc ? keyAt(rc) : keys[Math.floor(Math.random() * keys.length)];
        }

        function wave() {
            keys.forEach(function (key) {
                setTimeout(function () { press(key, true); }, (key._rc[0] + key._rc[1]) * 45);
            });

            setTimeout(function () { burst(keys[keys.length - 1]); burst(keyAt([0, 11])); }, 620);
        }

        // Pointer: hover presses quietly, click bursts.
        grid.addEventListener('pointerover', function (e) {
            if (e.target.classList.contains('ux-kb__key')) {
                press(e.target, true);
            }
        });

        grid.addEventListener('click', function (e) {
            if (e.target.classList.contains('ux-kb__key')) {
                press(e.target);
            }
        });

        var visible = false;
        var timer = null;
        var phrase = 0;
        var cycles = 0;

        // Real keyboard, only while the image is on screen and nobody is typing in a field.
        document.addEventListener('keydown', function (e) {
            if (! visible || e.metaKey || e.ctrlKey || e.altKey || /^(INPUT|TEXTAREA|SELECT)$/.test((document.activeElement || {}).tagName || '') || (document.activeElement || {}).isContentEditable) {
                return;
            }

            var rc = KB_KEYS[(e.key || '').toLowerCase()];

            if (rc) {
                press(keyAt(rc));
            }
        });

        function step(text, i, deleting) {
            if (! visible || document.hidden) {
                timer = null;

                return;
            }

            if (! deleting && i <= text.length) {
                typed.textContent = text.slice(0, i);

                if (i > 0 && text[i - 1] !== ' ') {
                    press(keyForChar(text[i - 1]), Math.random() < .45);
                }

                timer = setTimeout(function () { step(text, i + 1, false); }, i === text.length ? 1500 : 95 + Math.random() * 110);

                return;
            }

            if (i === text.length + 1) {
                // finished typing: a wave every second phrase
                cycles++;

                if (cycles % 2 === 0) {
                    wave();
                }

                i = text.length;
            }

            if (i > 0) {
                typed.textContent = text.slice(0, i - 1);
                press(keyAt([1, 11]), true); // backspace-ish key (↻)
                timer = setTimeout(function () { step(text, i - 1, true); }, 38);

                return;
            }

            phrase = (phrase + 1) % KB_PHRASES.length;
            timer = setTimeout(function () { step(KB_PHRASES[phrase], 0, false); }, 380);
        }

        function start() {
            if (! timer && visible && ! document.hidden) {
                step(KB_PHRASES[phrase], 0, false);
            }
        }

        if (reduceMotion) {
            typed.textContent = KB_PHRASES[0];

            return;
        }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;

                if (visible) {
                    start();
                }
            }, { threshold: .25 }).observe(root);
        } else {
            visible = true;
            start();
        }

        document.addEventListener('visibilitychange', start);
    }

    /* ---------- 9. "Software meets hardware" photo (first card of the same block) ----------
     * The story of the title: keys flash under the kids' hands, pixels fly from the
     * keyboard into the CRT, the monitor types green phosphor code, and when the screen
     * is full it "compiles": the monitors flash and the title bars glitch (VHS slices).
     * Coordinates are px of the 1400×1405 source image, turned into %. */
    var HW_IMG = '0ccea2130683597.6188e726be17e';
    var HW_W = 1400;
    var HW_H = 1405;

    function hwPos(node, x, y, w, h) {
        node.style.left = (x / HW_W * 100) + '%';
        node.style.top = (y / HW_H * 100) + '%';

        if (w) {
            node.style.width = (w / HW_W * 100) + '%';
            node.style.height = (h / HW_H * 100) + '%';
        }
    }

    // Point inside a 4-corner keyboard (perspective quad), u/v in 0..1
    function quad(q, u, v) {
        var top = [q[0][0] + (q[1][0] - q[0][0]) * u, q[0][1] + (q[1][1] - q[0][1]) * u];
        var bot = [q[3][0] + (q[2][0] - q[3][0]) * u, q[3][1] + (q[2][1] - q[3][1]) * u];

        return [top[0] + (bot[0] - top[0]) * v, top[1] + (bot[1] - top[1]) * v];
    }

    function buildHardware(img) {
        var card = img.parentElement;

        if (! card || card.querySelector('.ux-hw')) {
            return;
        }

        card.classList.add('ux-kb-card');

        var root = hel('div', { class: 'ux-hw', 'aria-hidden': 'true' }, card);

        pinToImage(root, img);

        // Monitors: [x, y, w, h, clip polygon in % of that box]
        var screens = [
            { box: [838, 279, 148, 196], clip: '19% 0, 100% 0, 100% 98%, 8% 92%, 0 62%, 19% 62%' },
            { box: [1044, 279, 158, 286], clip: '1% 0, 100% 0, 100% 100%, 20% 95%, 9% 85%, 2% 60%' },
            // Third CRT, cut by the right edge: tall and narrow glass with a curved left side
            { box: [1290, 285, 110, 395], clip: '10% 0, 100% 0, 100% 100%, 35% 100%, 14% 95%, 4% 80%, 0 55%, 2% 20%' },
        ].map(function (m) {
            var scr = hel('div', { class: 'ux-hw__scr' }, root);

            hwPos(scr, m.box[0], m.box[1], m.box[2], m.box[3]);
            scr.style.clipPath = 'polygon(' + m.clip + ')';

            return scr;
        });

        // Left monitor: equalizer bars (hardware activity); right monitor: code lines
        var eq = hel('div', { class: 'ux-hw__eq' }, screens[0]);
        var eqBars = [];

        for (var b = 0; b < 6; b++) {
            eqBars.push(hel('span', {}, eq));
        }

        var code = hel('div', { class: 'ux-hw__code' }, screens[1]);
        var cursor = hel('span', { class: 'ux-hw__cursor' }, code);

        // Keyboards: foreground (types into the right monitor) and the one behind (left monitor)
        var boards = [
            { q: [[525, 1125], [790, 1105], [860, 1400], [560, 1400]], to: 1, weight: .75 },
            { q: [[505, 690], [700, 665], [760, 760], [520, 790]], to: 0, weight: .25 },
        ];

        var lines = 0;
        var busy = false;

        function screenCenter(i) {
            var r = screens[i].getBoundingClientRect();
            var c = root.getBoundingClientRect();

            return [r.left - c.left + r.width * .6, r.top - c.top + r.height * .45];
        }

        function flashKey(board) {
            var p = quad(board.q, .08 + Math.random() * .84, .05 + Math.random() * .8);
            var key = hel('span', { class: 'ux-hw__key' }, root);

            hwPos(key, p[0] - 18, p[1] - 12, 36, 24);
            key.animate([{ opacity: 0, transform: 'scale(.6) rotate(-6deg)' }, { opacity: 1, transform: 'scale(1) rotate(-6deg)', offset: .25 }, { opacity: 0, transform: 'scale(1.3) rotate(-6deg)' }], { duration: 380, easing: 'steps(5, end)' }).onfinish = function () { key.remove(); };

            return key;
        }

        // Pixels fly in an 8-bit arc from the key into a monitor
        function fly(fromKey, toScreen, done) {
            var c = root.getBoundingClientRect();
            var k = fromKey.getBoundingClientRect();
            var start = [k.left - c.left + k.width / 2, k.top - c.top + k.height / 2];
            var end = screenCenter(toScreen);
            var n = 3 + Math.floor(Math.random() * 3);
            var unit = Math.max(3, c.width / 150);
            var landed = 0;

            for (var i = 0; i < n; i++) {
                var px = hel('span', { class: 'ux-hw__px' }, root);
                var dx = end[0] - start[0] + (Math.random() - .5) * 20;
                var dy = end[1] - start[1] + (Math.random() - .5) * 20;
                var lift = Math.min(start[1], end[1]) - start[1] - c.height * (.08 + Math.random() * .08);

                px.style.cssText = 'left:' + start[0] + 'px;top:' + start[1] + 'px;width:' + unit + 'px;height:' + unit + 'px;background:' + (i % 2 ? '#7CFFB2' : '#F54E00');

                px.animate([
                    { transform: 'translate(0,0)', opacity: 1 },
                    { transform: 'translate(' + dx * .45 + 'px,' + lift + 'px)', opacity: 1, offset: .5 },
                    { transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.6)', opacity: .2 },
                ], { duration: 820 + i * 70, easing: 'steps(12, end)' }).onfinish = (function (p) {
                    return function () {
                        p.remove();

                        if (++landed === n && done) {
                            done();
                        }
                    };
                })(px);
            }
        }

        // Real PHP typed on the CRT (≤ 12 chars per line so it reads at ~70 px wide);
        // when it is done the screen "compiles" into the PHPEITOR. wordmark.
        var PHP_LINES = ['<?php', "$soft = 'ui';", "$hard = 'pc';", 'echo $soft', '  . $hard;', '// deploy ✓'];

        function paint(text) {
            return text
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/^(\/\/.*)$/, '<i class="c">$1</i>')
                .replace(/(&lt;\?php|echo)/, '<b class="k">$1</b>')
                .replace(/('[^']*')/g, '<b class="s">$1</b>')
                .replace(/(\$\w+)/g, '<b class="v">$1</b>');
        }

        function addLine() {
            if (busy || lines >= PHP_LINES.length) {
                return;
            }

            var text = PHP_LINES[lines];
            var line = hel('span', { class: 'ux-hw__line' }, code);

            code.insertBefore(line, cursor);
            line.innerHTML = paint(text);
            line.style.setProperty('--n', text.length);
            meterSet(lines + 1);
            scopeTick(true);

            if (++lines >= PHP_LINES.length) {
                busy = true;
                setTimeout(compile, 900);
            }
        }

        function eqTick() {
            eqBars.forEach(function (bar) {
                bar.style.transform = 'scaleY(' + (.15 + Math.random() * .85).toFixed(2) + ')';
            });
        }

        // VHS glitch: horizontal slices of the title bars jump sideways with an RGB split
        var BANDS = [[88, 222], [262, 382], [868, 1012]];

        function glitch(times) {
            if (! img.complete || ! img.naturalWidth) {
                return;
            }

            var src = img.currentSrc || img.src;
            var c = root.getBoundingClientRect();
            var scale = c.width / HW_W;

            for (var t = 0; t < (times || 3); t++) {
                setTimeout(function () {
                    var band = BANDS[Math.floor(Math.random() * BANDS.length)];
                    var y = band[0] + Math.random() * (band[1] - band[0] - 30);
                    var h = 14 + Math.random() * 34;
                    var shift = (Math.random() < .5 ? -1 : 1) * (12 + Math.random() * 40) * scale;

                    ['', 'is-r', 'is-c'].forEach(function (tone, i) {
                        var sl = hel('span', { class: 'ux-hw__slice ' + tone }, root);
                        var dx = shift + (i === 1 ? 4 : i === 2 ? -4 : 0) * scale * 2;

                        sl.style.cssText = 'top:' + (y * scale) + 'px;height:' + (h * scale) + 'px;' +
                            'background-image:url("' + src.replace(/"/g, '%22') + '");background-size:' + c.width + 'px auto;' +
                            'background-position:0 ' + (-y * scale) + 'px;transform:translateX(' + dx + 'px)';

                        setTimeout(function () { sl.remove(); }, 90 + Math.random() * 120);
                    });
                }, t * 110 + Math.random() * 60);
            }
        }

        var brand = hel('div', { class: 'ux-hw__brand' }, screens[1]);

        brand.innerHTML = 'PHP<br>EITOR<b>.</b>';

        // Third monitor: vertical 8-bit oscilloscope + BUILD meter that fills line by line
        var scope = hel('div', { class: 'ux-hw__scope' }, screens[2]);

        scope.innerHTML = '<svg viewBox="0 0 40 60" preserveAspectRatio="none"><polyline /></svg>';

        var wave = scope.querySelector('polyline');
        var meter = hel('div', { class: 'ux-hw__meter' }, screens[2]);
        var pct = hel('span', { class: 'ux-hw__pct' }, meter);
        var cellsBox = hel('span', { class: 'ux-hw__cells' }, meter);
        var cells = PHP_LINES.map(function () { return hel('i', {}, cellsBox); });
        var phase = 0;

        function scopeTick(hot) {
            var pts = [];
            var amp = hot ? 13 : 6;

            phase += hot ? 1.4 : .7;

            for (var y = 0; y <= 60; y += 3) {
                var x = 20 + Math.sin(y * .32 + phase) * amp + (Math.random() - .5) * (hot ? 6 : 2);

                pts.push(Math.round(x) + ',' + y);
            }

            wave.setAttribute('points', pts.join(' '));
        }

        function meterSet(n) {
            pct.textContent = ('0' + Math.round(n / PHP_LINES.length * 99)).slice(-2) + '%';
            cells.forEach(function (c, i) { c.classList.toggle('is-on', i < n); });
        }

        meterSet(0);
        scopeTick(false);

        function compile() {
            busy = true;
            screens.forEach(function (scr) { scr.classList.add('is-flash'); });
            glitch(4);

            // flash → wordmark (≈ 2.2 s) → clear and start typing again
            setTimeout(function () {
                screens.forEach(function (scr) { scr.classList.remove('is-flash'); });
                code.classList.add('is-off');
                brand.classList.add('is-on');
                meter.classList.add('is-ok');
                pct.textContent = 'OK';
            }, 260);

            setTimeout(function () {
                brand.classList.remove('is-on');
                code.querySelectorAll('.ux-hw__line').forEach(function (l) { l.remove(); });
                code.classList.remove('is-off');
                meter.classList.remove('is-ok');
                meterSet(0);
                lines = 0;
                busy = false;
            }, 2600);
        }

        root.parentElement.addEventListener('mouseenter', function () { glitch(2); });
        root.parentElement.addEventListener('click', function () { glitch(3); });

        if (reduceMotion) {
            for (var r = 0; r < PHP_LINES.length - 1; r++) {
                addLine();
            }

            return;
        }

        var visible = false;
        var running = false;
        var ticks = 0;

        function tick() {
            if (! visible || document.hidden) {
                running = false;

                return;
            }

            ticks++;
            eqTick();
            scopeTick(false);

            var board = Math.random() < boards[0].weight ? boards[0] : boards[1];
            var key = flashKey(board);

            if (! busy && Math.random() < .55) {
                fly(key, board.to, board.to === 1 ? addLine : eqTick);
            }

            if (ticks % 22 === 0) {
                glitch(1);
            }

            setTimeout(tick, 240 + Math.random() * 220);
        }

        function start() {
            if (! running && visible && ! document.hidden) {
                running = true;
                tick();
            }
        }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                start();
            }, { threshold: .2 }).observe(root);
        } else {
            visible = true;
            start();
        }

        document.addEventListener('visibilitychange', start);
    }

    /* ---------- 10. "El poder de lo visual" (static content "Mejores Colecciones") ----------
     * Two still photos come alive (the two GIFs already move, so they are left alone):
     *  · Data center: rack LEDs blink, code scrolls on both monitors, and a light packet
     *    travels racks → laptop → monitor ("your digital journey").
     *  · Eye with projected code: the code keeps flowing over the face, a HUD scans the
     *    eye ("MATCH 99%") and a terminal types the PHPEITOR deploy in the black half.
     * Coordinates are px of the 1400×875 sources, turned into %. */
    var VIS_IMGS = { dc: '6b26da227272491.683d7c6da85f9', eye: '72522b227272491.683d7c6da3d67', type: '2e3fb3245410713.69ad6c1fae68d', social: 'a3b707245410713.69ad6c1fadd16' };
    var SVGNS = 'http://www.w3.org/2000/svg';

    function visBox(node, x, y, w, h) {
        node.style.left = (x / 14) + '%';
        node.style.top = (y / 8.75) + '%';

        if (w) {
            node.style.width = (w / 14) + '%';
            node.style.height = (h / 8.75) + '%';
        }

        return node;
    }

    function whenVisible(node, onChange) {
        var visible = false;

        function sync() { onChange(visible && ! document.hidden); }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (e) { visible = e[0].isIntersecting; sync(); }, { threshold: .2 }).observe(node);
        } else {
            visible = true;
            sync();
        }

        document.addEventListener('visibilitychange', sync);
    }

    // Scrolling "code" lines (bars) inside a box; colors per line
    function codeRain(parent, colors, count) {
        var wrap = hel('div', { class: 'ux-vis__rain' }, parent);
        var inner = hel('div', { class: 'ux-vis__rain-in' }, wrap);

        for (var copy = 0; copy < 2; copy++) {
            for (var i = 0; i < count; i++) {
                var line = hel('span', {}, inner);

                line.style.width = (25 + ((i * 37 + copy * 11) % 60)) + '%';
                line.style.marginLeft = ((i * 13) % 4) * 6 + '%';
                line.style.background = colors[i % colors.length];
            }
        }

        return wrap;
    }

    function buildDataCenter(img, root) {
        // Rack LEDs (left racks area)
        var leds = [];

        for (var i = 0; i < 26; i++) {
            var led = visBox(hel('span', { class: 'ux-vis__led' }, root), 12 + (i * 53) % 320, 292 + ((i * 37) % 6) * 26, 0, 0);

            led.style.animationDelay = (-(i * 0.37) % 2.4).toFixed(2) + 's';
            led.style.animationDuration = (1.4 + (i % 5) * .35) + 's';
            leds.push(led);
        }

        // Code scrolling on the laptop IDE and on the right monitor
        codeRain(visBox(hel('div', { class: 'ux-vis__scr' }, root), 390, 515, 220, 150), ['#8FB4FF', '#C8D6FF', '#6EE7F9', '#8FB4FF'], 9);
        codeRain(visBox(hel('div', { class: 'ux-vis__scr' }, root), 860, 500, 190, 150), ['#C8D6FF', '#8FB4FF', '#A7F3D0'], 9);

        // The journey: a light packet along racks → laptop → monitor → out
        var svg = document.createElementNS(SVGNS, 'svg');

        svg.setAttribute('viewBox', '0 0 1400 875');
        svg.setAttribute('preserveAspectRatio', 'none');
        svg.setAttribute('class', 'ux-vis__svg');
        root.appendChild(svg);

        var d = 'M160 430 C 260 470 360 520 480 590 S 700 640 900 600 S 1150 560 1400 580';
        var trail = document.createElementNS(SVGNS, 'path');
        var head = document.createElementNS(SVGNS, 'path');

        trail.setAttribute('d', d);
        trail.setAttribute('class', 'ux-vis__trail');
        head.setAttribute('d', d);
        head.setAttribute('pathLength', '100');
        head.setAttribute('class', 'ux-vis__head');
        svg.appendChild(trail);
        svg.appendChild(head);

        // Nodes the packet "lights" on its way
        [[160, 430], [480, 590], [900, 600]].forEach(function (p, k) {
            var n = visBox(hel('span', { class: 'ux-vis__node' }, root), p[0], p[1], 0, 0);

            n.style.animationDelay = (k * .9) + 's';
        });

        // Headline shine
        visBox(hel('span', { class: 'ux-vis__shine' }, root), 55, 620, 580, 185);
    }

    function buildEye(img, root) {
        // Code flowing over the face (screen blend keeps it as projected light)
        var face = visBox(hel('div', { class: 'ux-vis__face' }, root), 880, 200, 400, 480);

        codeRain(face, ['#9DB8FF', '#FCA5A5', '#E0E7FF', '#93C5FD', '#FDA4AF'], 12);

        // HUD around the eye
        var hud = visBox(hel('div', { class: 'ux-vis__hud' }, root), 960, 290, 230, 230);

        hud.innerHTML = '<svg viewBox="0 0 100 100"><circle class="a" cx="50" cy="50" r="44"/><circle class="b" cx="50" cy="50" r="34"/><path class="x" d="M50 2v12M50 86v12M2 50h12M86 50h12"/></svg><em>MATCH <b data-ux-pct>0</b>%</em>';

        var pct = hud.querySelector('[data-ux-pct]');

        // Terminal in the black half
        var term = visBox(hel('div', { class: 'ux-vis__term' }, root), 60, 300, 560, 380);
        var LINES = ['$ git commit -m "success"', '✓ 128 tests passed', '$ php artisan deploy', '→ phpeitor.live ✓'];

        return { hud: hud, pct: pct, term: term, lines: LINES };
    }

    /* The two GIFs (1400×788) are shown with object-fit: cover, so their overlays live in
     * a box with the GIF's own aspect ratio, centred like the cropped image. */
    function fitBox(node, x, y, w, h) {
        node.style.left = (x / 14) + '%';
        node.style.top = (y / 7.88) + '%';

        if (w) {
            node.style.width = (w / 14) + '%';
            node.style.height = (h / 7.88) + '%';
        }

        return node;
    }

    function moveTo(node, x, y, ms) {
        var from = { left: node.style.left, top: node.style.top };

        fitBox(node, x, y);

        if (node.animate && from.left) {
            node.animate([from, { left: node.style.left, top: node.style.top }], { duration: ms || 900, easing: 'cubic-bezier(.65, 0, .3, 1)' });
        }
    }

    // GIF "Typography": a live Figma-like canvas (multiplayer cursors, selections, eyedropper)
    function buildTypeTool(fit) {
        function cursor(name, color) {
            var c = hel('span', { class: 'ux-fig__cursor' }, fit);

            c.innerHTML = '<svg viewBox="0 0 16 16"><path d="M1 1l5.2 13 1.9-5.4L13.6 6.7Z" fill="' + color + '" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/></svg><b style="background:' + color + '">' + name + '</b>';

            return c;
        }

        function selection(x, y, w, h, label) {
            var sel = fitBox(hel('span', { class: 'ux-fig__sel' }, fit), x, y, w, h);

            sel.innerHTML = '<i></i><i></i><i></i><i></i><em>' + label + '</em>';

            return sel;
        }

        // Rulers with a marker that follows the main cursor
        var rulerX = hel('span', { class: 'ux-fig__ruler is-x' }, fit);
        var rulerY = hel('span', { class: 'ux-fig__ruler is-y' }, fit);
        var markX = hel('i', {}, rulerX);
        var markY = hel('i', {}, rulerY);

        var sels = {
            title: selection(792, 162, 430, 222, 'H1 · Space Grotesk Bold · 96'),
            glyphs: selection(180, 352, 365, 272, 'Body · Regular · 32'),
            frame: selection(150, 133, 1100, 520, 'Frame · 1100 × 520'),
        };

        var drop = fitBox(hel('span', { class: 'ux-fig__drop' }, fit), 760, 470);

        drop.innerHTML = '<i></i><b>#FF6400</b>';

        var me = cursor('PHPEITOR', '#7C3AED');
        var you = cursor('Tú', '#0D99FF');

        fitBox(me, 760, 90);
        fitBox(you, 420, 720);

        function track() {
            markX.style.left = me.style.left;
            markY.style.top = me.style.top;
        }

        function show(name, on) {
            sels[name].classList.toggle('is-on', on);
        }

        function click(c) {
            c.classList.remove('is-click');
            void c.offsetWidth;
            c.classList.add('is-click');
        }

        var steps = [
            function () { moveTo(me, 1010, 290); track(); },
            function () { click(me); show('title', true); },
            function () { moveTo(you, 360, 500); },
            function () { click(you); show('glyphs', true); },
            function () { show('title', false); moveTo(me, 760, 470); track(); },
            function () { click(me); drop.classList.add('is-on'); },
            function () { drop.classList.remove('is-on'); show('glyphs', false); moveTo(me, 1120, 653); track(); },
            function () { click(me); show('frame', true); moveTo(you, 560, 735); },
            function () { show('frame', false); moveTo(me, 760, 90); track(); },
        ];

        return steps;
    }

    // GIF "Social media posts": the post goes viral (hearts, notifications, live reach)
    function buildSocial(fit) {
        var hearts = fitBox(hel('span', { class: 'ux-soc__hearts' }, fit), 840, 560, 120, 90);
        var feed = fitBox(hel('div', { class: 'ux-soc__feed' }, fit), 950, 430, 320, 300);
        var stats = fitBox(hel('div', { class: 'ux-soc__stats' }, fit), 150, 450, 310, 140);

        stats.innerHTML = '<span>Alcance</span><strong data-reach>12.4K</strong><em>▲ 12%</em><svg viewBox="0 0 100 24" preserveAspectRatio="none"><path d="M0 20 L12 17 L24 18 L36 12 L48 14 L60 9 L72 10 L84 5 L100 2"/></svg>';

        var reach = stats.querySelector('[data-reach]');
        var reachN = 12400;
        var NOTES = [
            ['❤', '2.4K me gusta'],
            ['💬', 'Nuevo comentario'],
            ['↗', '318 compartidos'],
            ['＋', '56 seguidores'],
            ['★', 'Guardado 940 veces'],
        ];
        var note = 0;

        function heart() {
            var h = hel('span', { class: 'ux-soc__heart' }, hearts);
            var dx = (Math.random() - .5) * 60;

            h.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.7-9.6-9.4C.8 8.2 3 4.5 6.6 4.5c2.2 0 3.7 1.3 4.4 2.6.7-1.3 2.2-2.6 4.4-2.6 3.6 0 5.8 3.7 4.2 7.1C19.5 16.3 12 21 12 21Z"/></svg>';
            h.style.color = Math.random() < .6 ? '#FF6A2B' : '#FFE1CF';
            h.style.left = (40 + Math.random() * 30) + '%';

            h.animate([
                { transform: 'translate(0,0) scale(.3)', opacity: 0 },
                { transform: 'translate(' + dx * .3 + 'px,-30%) scale(1)', opacity: 1, offset: .2 },
                { transform: 'translate(' + (-dx * .4) + 'px,-220%) scale(.95)', opacity: .9, offset: .6 },
                { transform: 'translate(' + dx + 'px,-380%) scale(.8)', opacity: 0 },
            ], { duration: 1800 + Math.random() * 700, easing: 'ease-out' }).onfinish = function () { h.remove(); };
        }

        function notify() {
            var n = NOTES[note++ % NOTES.length];
            var item = hel('div', { class: 'ux-soc__note' }, feed);

            item.innerHTML = '<i>' + n[0] + '</i><span>' + n[1] + '</span>';
            feed.insertBefore(item, feed.firstChild);

            var all = feed.querySelectorAll('.ux-soc__note');

            if (all.length > 3) {
                var old = all[all.length - 1];

                old.classList.add('is-out');
                setTimeout(function () { old.remove(); }, 300);
            }

            reachN += 300 + Math.floor(Math.random() * 900);
            reach.textContent = (reachN / 1000).toFixed(1) + 'K';
            reach.classList.remove('is-bump');
            void reach.offsetWidth;
            reach.classList.add('is-bump');
        }

        return { heart: heart, notify: notify };
    }

    function runVisual(root, tick, every) {
        var timer = null;
        var running = false;

        whenVisible(root, function (on) {
            root.classList.toggle('is-on', on);

            if (on && ! running) {
                running = true;

                (function loop() {
                    if (! running) {
                        return;
                    }

                    tick();
                    timer = setTimeout(loop, typeof every === 'function' ? every() : every);
                })();
            } else if (! on) {
                running = false;
                clearTimeout(timer);
            }
        });
    }

    function buildVisual(img, kind) {
        var card = img.parentElement;

        if (! card || card.querySelector('.ux-vis')) {
            return;
        }

        card.classList.add('ux-vis-card');

        var root = hel('div', { class: 'ux-vis ux-vis--' + kind, 'aria-hidden': 'true' }, card);

        if (kind === 'type' || kind === 'social') {
            var fit = hel('div', { class: 'ux-vis__fit' }, root);

            if (kind === 'type') {
                var steps = buildTypeTool(fit);
                var at = 0;

                if (reduceMotion) {
                    return;
                }

                runVisual(root, function () { steps[at++ % steps.length](); }, 1150);

                return;
            }

            var soc = buildSocial(fit);
            var beat = 0;

            if (reduceMotion) {
                soc.notify();

                return;
            }

            runVisual(root, function () {
                soc.heart();

                if (Math.random() < .5) {
                    soc.heart();
                }

                if (++beat % 4 === 0) {
                    soc.notify();
                }
            }, function () { return 320 + Math.random() * 260; });

            return;
        }

        if (kind === 'dc') {
            buildDataCenter(img, root);

            whenVisible(root, function (on) { root.classList.toggle('is-on', on && ! reduceMotion); });

            return;
        }

        var eye = buildEye(img, root);
        var timer = null;
        var running = false;

        // HUD scan (0→99 %) then the terminal types its 4 lines, then pause and repeat
        function cycle() {
            if (! running) {
                return;
            }

            eye.hud.classList.remove('is-lock');
            eye.term.innerHTML = '';

            var n = 0;

            (function count() {
                if (! running) {
                    return;
                }

                n = Math.min(99, n + 3 + Math.floor(Math.random() * 7));
                eye.pct.textContent = n;

                if (n < 99) {
                    timer = setTimeout(count, 60);

                    return;
                }

                eye.hud.classList.add('is-lock');

                var li = 0;

                (function type() {
                    if (! running) {
                        return;
                    }

                    if (li >= eye.lines.length) {
                        timer = setTimeout(cycle, 2600);

                        return;
                    }

                    var line = hel('span', { class: 'ux-vis__tline' + (eye.lines[li].charAt(0) === '$' ? '' : ' is-ok') }, eye.term);

                    line.textContent = eye.lines[li];
                    line.style.setProperty('--n', eye.lines[li].length);
                    li++;
                    timer = setTimeout(type, eye.lines[li - 1].length * 38 + 380);
                })();
            })();
        }

        if (reduceMotion) {
            eye.pct.textContent = '99';
            eye.hud.classList.add('is-lock');
            eye.lines.forEach(function (t) { hel('span', { class: 'ux-vis__tline is-static' }, eye.term).textContent = t; });

            return;
        }

        whenVisible(root, function (on) {
            root.classList.toggle('is-on', on);

            if (on && ! running) {
                running = true;
                cycle();
            } else if (! on) {
                running = false;
                clearTimeout(timer);
            }
        });
    }

    function bindVisuals() {
        Object.keys(VIS_IMGS).forEach(function (kind) {
            document.querySelectorAll('img[data-src*="' + VIS_IMGS[kind] + '"], img[src*="' + VIS_IMGS[kind] + '"]').forEach(function (img) {
                buildVisual(img, kind);
            });
        });
    }

    /* ---------- 11. Helmet GIF in "Transformando vidas con tecnología" (static content
     * "Colecciones Audaces"): the helmet becomes an AI assistant. Two eyes in the visor
     * follow the pointer and blink, a scan beam sweeps the visor, and it "talks": a voice
     * wave in the visor while a chat bubble types its lines. Hovering the image makes it
     * notice you. Positions are % of the 1400×788 GIF (shown stretched, object-fit: fill). */
    var HELMET_IMG = '870621212516757.67361766e1212';
    // Each line has the expression the LED eyes show while it is said.
    var HELMET_LINES = [
        ['HOLA, SOY PHPEITOR AI', 'happy'],
        ['ANALIZANDO TU NEGOCIO…', 'load'],
        ['AUTOMATIZAR = MÁS TIEMPO PARA TI', 'wink'],
        ['TRANSFORMANDO VIDAS CON TECNOLOGÍA ✦', 'star'],
    ];
    var HELMET_HI = ['¡TE VI! ¿TE AYUDO?', 'heart'];

    // LED-matrix eyes: 9 × 6 dots per eye ('#' lit). Right eye mirrors the left one.
    var EYE_FACES = {
        idle: ['.........', '.#######.', '#########', '#########', '.#######.', '.........'],
        happy: ['.........', '...###...', '..#...#..', '.#.....#.', '#.......#', '.........'],
        heart: ['.##...##.', '####.####', '#########', '.#######.', '..#####..', '....#....'],
        star: ['....#....', '....#....', '..#####..', '#########', '..#####..', '..#...#..'],
        blink: ['.........', '.........', '.........', '#########', '.........', '.........'],
        wink: ['.........', '.........', '.#######.', '#.......#', '.........', '.........'],
        wide: ['.#######.', '#########', '#########', '#########', '#########', '.#######.'],
    };

    function hBox(node, x, y, w, h) {
        node.style.left = (x / 14) + '%';
        node.style.top = (y / 7.88) + '%';

        if (w) {
            node.style.width = (w / 14) + '%';
            node.style.height = (h / 7.88) + '%';
        }

        return node;
    }

    function buildHelmet(img) {
        var wrap = img.parentElement;

        if (! wrap || wrap.querySelector('.ux-ai')) {
            return;
        }

        wrap.classList.add('ux-ai-host');

        var root = hel('div', { class: 'ux-ai', 'aria-hidden': 'true' }, wrap);

        // Fit the overlay to the image box (the wrapper can be wider than the image)
        function fit() {
            root.style.left = img.offsetLeft + 'px';
            root.style.top = img.offsetTop + 'px';
            root.style.width = img.offsetWidth + 'px';
            root.style.height = img.offsetHeight + 'px';
        }

        fit();
        window.addEventListener('resize', fit);
        img.addEventListener('load', fit);

        var visor = hBox(hel('div', { class: 'ux-ai__visor' }, root), 495, 0, 410, 650);

        hel('span', { class: 'ux-ai__scan' }, visor);

        var eyes = hBox(hel('div', { class: 'ux-ai__eyes' }, root), 560, 168, 280, 96);
        var dots = [[], []];

        [0, 1].forEach(function (side) {
            var svg = document.createElementNS(SVGNS, 'svg');

            svg.setAttribute('viewBox', '0 0 9 6');
            svg.setAttribute('class', 'ux-ai__eye');
            eyes.appendChild(svg);

            for (var r = 0; r < 6; r++) {
                for (var c = 0; c < 9; c++) {
                    var d = document.createElementNS(SVGNS, 'rect');

                    d.setAttribute('x', c + .12);
                    d.setAttribute('y', r + .12);
                    d.setAttribute('width', .76);
                    d.setAttribute('height', .76);
                    d.setAttribute('rx', .22);
                    svg.appendChild(d);
                    dots[side].push(d);
                }
            }
        });

        var face = 'idle';
        var loadT = null;

        function paintFace(rows, sideOnly) {
            [0, 1].forEach(function (side) {
                if (sideOnly !== undefined && side !== sideOnly) {
                    return;
                }

                dots[side].forEach(function (d, k) {
                    var r = Math.floor(k / 9);
                    var c = k % 9;
                    var on = rows[r].charAt(side ? 8 - c : c) === '#';

                    if (d._on !== on) {
                        d._on = on;
                        d.style.transitionDelay = (Math.random() * 120).toFixed(0) + 'ms';
                        d.classList.toggle('on', on);
                    }
                });
            });
        }

        // "Loading": a bar sweeps inside both eyes
        function loading() {
            var col = 0;

            clearInterval(loadT);
            loadT = setInterval(function () {
                var rows = [];

                for (var r = 0; r < 6; r++) {
                    var line = '';

                    for (var c = 0; c < 9; c++) {
                        line += (r > 0 && r < 5 && Math.abs(c - col) <= 1) ? '#' : (r === 5 && c <= col ? '#' : '.');
                    }

                    rows.push(line);
                }

                paintFace(rows);
                col = (col + 1) % 9;
            }, 90);
        }

        function setFace(name) {
            face = name;
            clearInterval(loadT);

            if (name === 'load') {
                loading();

                return;
            }

            if (name === 'wink') {
                paintFace(EYE_FACES.idle, 0);
                paintFace(EYE_FACES.wink, 1);

                return;
            }

            paintFace(EYE_FACES[name] || EYE_FACES.idle);
        }

        setFace('idle');

        var wave = hBox(hel('div', { class: 'ux-ai__wave' }, root), 610, 515, 180, 70);
        var bars = [];

        for (var i = 0; i < 9; i++) {
            bars.push(hel('span', {}, wave));
        }

        var bubble = hBox(hel('div', { class: 'ux-ai__bubble' }, root), 995, 205, 0, 0);
        var head = hel('span', { class: 'ux-ai__head' }, bubble);

        head.innerHTML = '<i></i>PHPEITOR AI <em>· EN LÍNEA</em>';

        var row = hel('span', { class: 'ux-ai__row' }, bubble);
        var text = hel('span', { class: 'ux-ai__text' }, row);

        hel('i', { class: 'ux-ai__caret' }, row);

        // ---- Eyes follow the pointer (or wander when there is none)
        var look = { x: 0, y: 0 };
        var lastMove = 0;

        function aim(x, y) {
            look.x = Math.max(-1, Math.min(1, x));
            look.y = Math.max(-1, Math.min(1, y));
            eyes.style.setProperty('--lx', look.x.toFixed(3));
            eyes.style.setProperty('--ly', look.y.toFixed(3));
        }

        document.addEventListener('pointermove', function (e) {
            var r = eyes.getBoundingClientRect();

            if (! r.width) {
                return;
            }

            lastMove = Date.now();
            aim((e.clientX - (r.left + r.width / 2)) / (window.innerWidth / 2), (e.clientY - (r.top + r.height / 2)) / (window.innerHeight / 2));
        }, { passive: true });

        function blink() {
            if (face !== 'idle') {
                return;
            }

            paintFace(EYE_FACES.blink);
            setTimeout(function () { if (face === 'idle') { paintFace(EYE_FACES.idle); } }, 170);
        }

        // ---- Talking: type a line in the bubble while the voice wave moves
        var talking = null;
        var line = 0;

        var GLYPHS = '▓▒░<>/\\_#01$';

        // Each character "decodes": random glyphs first, then the real letter (left to right)
        function say(entry, done) {
            var msg = Array.from(entry[0]);
            var start = performance.now();

            clearTimeout(talking);
            setFace(entry[1]);
            bubble.classList.add('is-on');
            root.classList.add('is-talking');

            (function frame(now) {
                var t = now - start;
                var out = '';
                var settled = 0;

                msg.forEach(function (ch, k) {
                    var at = k * 38;

                    if (t >= at + 260 || ch === ' ') {
                        out += ch;
                        settled++;
                    } else if (t >= at) {
                        out += GLYPHS.charAt(Math.floor(Math.random() * GLYPHS.length));
                    }
                });

                text.textContent = out;
                bars.forEach(function (b) { b.style.transform = 'scaleY(' + (.2 + Math.random() * .8).toFixed(2) + ')'; });

                if (settled < msg.length) {
                    talking = setTimeout(function () { frame(performance.now()); }, 45);

                    return;
                }

                root.classList.remove('is-talking');
                bars.forEach(function (b) { b.style.transform = ''; });
                talking = setTimeout(function () {
                    bubble.classList.remove('is-on');
                    setFace('idle');

                    if (done) {
                        done();
                    }
                }, 2300);
            })(start);
        }

        // Hover: it notices you
        var greeted = 0;

        wrap.addEventListener('mouseenter', function () {
            if (face === 'idle') {
                setFace('wide');
                setTimeout(function () { if (face === 'wide') { setFace('idle'); } }, 700);
            }


            if (Date.now() - greeted > 8000 && ! reduceMotion) {
                greeted = Date.now();
                say(HELMET_HI);
            }
        });

        if (reduceMotion) {
            text.textContent = HELMET_LINES[0][0];
            setFace('happy');
            bubble.classList.add('is-on');

            return;
        }

        var running = false;
        var loopT = null;

        function loop() {
            if (! running) {
                return;
            }

            if (Math.random() < .35) {
                blink();
            }

            // wander when the pointer has been still for a while
            if (Date.now() - lastMove > 2500) {
                aim(Math.sin(Date.now() / 1700) * .7, Math.cos(Date.now() / 2300) * .4);
            }

            loopT = setTimeout(loop, 900);
        }

        function talkLoop() {
            if (! running) {
                return;
            }

            say(HELMET_LINES[line++ % HELMET_LINES.length], function () {
                setTimeout(talkLoop, 1600);
            });
        }

        whenVisible(root, function (on) {
            root.classList.toggle('is-on', on);

            if (on && ! running) {
                running = true;
                fit();
                loop();
                setTimeout(talkLoop, 900);
            } else if (! on) {
                running = false;
                clearTimeout(loopT);
            }
        });
    }

    function bindKeyboards() {
        document.querySelectorAll('img[data-src*="' + KB_IMG + '"], img[src*="' + KB_IMG + '"]').forEach(buildKeyboard);
        document.querySelectorAll('img[data-src*="' + HW_IMG + '"], img[src*="' + HW_IMG + '"]').forEach(buildHardware);
        bindVisuals();
        document.querySelectorAll('img[data-src*="' + HELMET_IMG + '"], img[src*="' + HELMET_IMG + '"]').forEach(buildHelmet);
    }

    /* ---------- Coupon in the top-bar offer: click copies the code ---------- */
    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        var area = document.createElement('textarea');

        area.value = text;
        area.setAttribute('readonly', '');
        area.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(area);
        area.select();

        try { document.execCommand('copy'); } catch (e) { /* the code stays visible anyway */ }

        area.remove();

        return Promise.resolve();
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest && event.target.closest('[data-ux-coupon]');

        if (! button) {
            return;
        }

        copyText(button.dataset.uxCoupon).then(function () {
            button.classList.add('is-copied');
            clearTimeout(button._copied);
            button._copied = setTimeout(function () { button.classList.remove('is-copied'); }, 1600);
        });
    });

    window.addEventListener('load', function () {
        // Vue mounts on "load" too; give it a moment to replace the DOM.
        setTimeout(function () {
            bindLogos();
            bindAiNets();
            bindKeyboards();
            bindHeader();
            bindTooltips();
            scan();

            new MutationObserver(scheduleScan).observe(document.getElementById('app') || document.body, {
                childList: true,
                subtree: true,
            });
        }, 150);
    });
})();
