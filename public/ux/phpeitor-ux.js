/*
 * PHPEITOR storefront UX layer (see phpeitor-ux.css).
 * Works on top of Vue: elements rendered later (product carousels loaded by API)
 * are picked up by a MutationObserver.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

    function buildAiNet(box) {
        if (box.dataset.uxBuilt) {
            return;
        }

        box.dataset.uxBuilt = '1';

        var inputs = (box.dataset.inputs || 'WhatsApp,CRM,Ventas,Reportes').split(',');
        var output = box.dataset.output || 'Agente IA';
        var status = box.dataset.status || 'Entrenando modelo';

        var svg = el('svg', { viewBox: '0 0 632 510', 'aria-hidden': 'true' }, box);
        var defs = el('defs', {}, svg);
        var grad = el('linearGradient', { id: 'ux-ai-grad', x1: '0', y1: '0', x2: '1', y2: '1' }, defs);

        el('stop', { offset: '0', 'stop-color': '#67E8F9' }, grad);
        el('stop', { offset: '1', 'stop-color': '#A78BFA' }, grad);

        // Layers: inputs (chips) -> hidden 1 -> hidden 2 -> core
        var inY = inputs.slice(0, 5).map(function (_, i, all) { return 280 + (i - (all.length - 1) / 2) * 80; });
        var layers = [
            inY.map(function (y) { return { x: 160, y: y }; }),
            [140, 210, 280, 350, 420].map(function (y) { return { x: 270, y: y }; }),
            [160, 240, 320, 400].map(function (y) { return { x: 385, y: y }; }),
            [{ x: 505, y: 270 }],
        ];

        var edgesGroup = el('g', {}, svg);
        var edges = {};

        for (var l = 0; l < layers.length - 1; l++) {
            layers[l].forEach(function (a, i) {
                layers[l + 1].forEach(function (b, j) {
                    edges[l + ':' + i + ':' + j] = el('line', { class: 'edge', x1: a.x, y1: a.y, x2: b.x, y2: b.y }, edgesGroup);
                });
            });
        }

        // Input chips
        inputs.slice(0, 5).forEach(function (label, i) {
            var g = el('g', { class: 'chip' }, svg);

            el('rect', { x: 28, y: inY[i] - 18, width: 132, height: 36, rx: 10 }, g);
            el('text', { x: 94, y: inY[i] + 5, 'text-anchor': 'middle' }, g).textContent = label.trim();
        });

        var nodes = [[], [], []];

        [1, 2].forEach(function (l) {
            layers[l].forEach(function (p) {
                nodes[l].push(el('circle', { class: 'node', cx: p.x, cy: p.y, r: 8 }, svg));
            });
        });

        // Core + rings + output chip
        var core = layers[3][0];

        el('circle', { class: 'ring', cx: core.x, cy: core.y, r: 24 }, svg);
        el('circle', { class: 'ring', cx: core.x, cy: core.y, r: 24 }, svg);
        el('circle', { class: 'core', cx: core.x, cy: core.y, r: 24 }, svg);

        var outChip = el('g', { class: 'chip out' }, svg);

        el('rect', { x: core.x - 70, y: core.y + 44, width: 140, height: 38, rx: 12 }, outChip);
        el('text', { x: core.x, y: core.y + 68, 'text-anchor': 'middle' }, outChip).textContent = output;

        // Training status + bar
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

        // Signals: a dot travels input -> h1 -> h2 -> core lighting what it crosses.
        var running = false;
        var progress = 0;

        function hot(node, ms) {
            node.classList.add('is-hot');
            setTimeout(function () { node.classList.remove('is-hot'); }, ms);
        }

        function fire() {
            var i = Math.floor(Math.random() * layers[0].length);
            var j = Math.floor(Math.random() * layers[1].length);
            var k = Math.floor(Math.random() * layers[2].length);
            var points = [layers[0][i], layers[1][j], layers[2][k], core];
            var keys = ['0:' + i + ':' + j, '1:' + j + ':' + k, '2:' + k + ':0'];
            var dot = el('circle', { class: 'pulse', r: 4, cx: points[0].x, cy: points[0].y }, svg);
            var segMs = 420;
            var start = null;

            keys.forEach(function (key, n) {
                setTimeout(function () { hot(edges[key], segMs + 200); }, n * segMs);
            });

            function step(now) {
                if (! start) {
                    start = now;
                }

                var t = (now - start) / segMs;
                var seg = Math.min(Math.floor(t), 2);
                var f = Math.min(t - seg, 1);
                var a = points[seg];
                var b = points[seg + 1];

                dot.setAttribute('cx', a.x + (b.x - a.x) * f);
                dot.setAttribute('cy', a.y + (b.y - a.y) * f);

                if (t < 3) {
                    window.requestAnimationFrame(step);
                } else {
                    dot.remove();
                }
            }

            setTimeout(function () { hot(nodes[1][j], 500); }, segMs);
            setTimeout(function () { hot(nodes[2][k], 500); }, segMs * 2);

            window.requestAnimationFrame(step);
        }

        function tick() {
            if (! running) {
                return;
            }

            fire();

            progress = (progress + 1.5) % 101;
            pct.textContent = Math.round(progress) + '%';
            fill.setAttribute('width', (230 * progress / 100).toFixed(1));

            setTimeout(tick, 380);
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

    function bindAiNets() {
        document.querySelectorAll('[data-ux-ai-net]').forEach(buildAiNet);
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

    window.addEventListener('load', function () {
        // Vue mounts on "load" too; give it a moment to replace the DOM.
        setTimeout(function () {
            bindLogos();
            bindAiNets();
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
