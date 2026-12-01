/*
 * CMS pages (footer content): pixel reveal for editor images.
 *
 * Each <img> in .cms-content is wrapped in a figure with:
 *  - an overlay canvas: ink blocks that open in a Bayer-dithered sweep with an
 *    accent wavefront, then a stepped mosaic (24 → 12 → 6 → 3 px) before the real image;
 *  - an 8-bit glyph sticker (heart, smiley, bolt…) that beats on hover;
 *  - a mono caption "FIG.01 ▪ <nearest heading> ··· 600×338 · GIF" that decodes.
 * Hover replays a short mosaic glitch. prefers-reduced-motion: no canvas, static caption.
 * Cross-origin images are fine: the canvas is only drawn, never read.
 */
(function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var GLYPHS = {
        heart: ['........', '.##..##.', '########', '########', '.######.', '..####..', '...##...', '........'],
        smile: ['..####..', '.######.', '##.##.##', '########', '#.####.#', '##....##', '.######.', '..####..'],
        bolt:  ['....###.', '...###..', '..###...', '.######.', '...###..', '..###...', '.##.....', '#.......'],
        ghost: ['..####..', '.######.', '#..##..#', '#..##..#', '########', '########', '########', '#.#..#.#'],
        pac:   ['..####..', '.######.', '####.#..', '#####...', '####....', '######..', '.######.', '..####..'],
        star:  ['...##...', '...##...', '..####..', '########', '.######.', '..####..', '.##..##.', '##....##'],
    };

    var GLYPH_ORDER = ['heart', 'smile', 'bolt', 'ghost', 'pac', 'star'];

    var BAYER = [[0, 8, 2, 10], [12, 4, 14, 6], [3, 11, 1, 9], [15, 7, 13, 5]];

    var SCRAMBLE = '█▓▒░#/<>_01';

    function cssVar(name, fallback) {
        var value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();

        return value || fallback;
    }

    function glyphSvg(name) {
        var rows = GLYPHS[name];
        var rects = '';

        rows.forEach(function (row, y) {
            for (var x = 0; x < row.length; x++) {
                if (row[x] === '#') {
                    rects += '<rect x="' + x + '" y="' + y + '" width="1" height="1"/>';
                }
            }
        });

        return '<svg viewBox="0 0 8 8" fill="currentColor" aria-hidden="true">' + rects + '</svg>';
    }

    // Nearest heading above the image (the editor leaves empty <h3>&nbsp;</h3> spacers).
    function headingFor(node, root) {
        var current = node;

        while (current && current !== root) {
            var sibling = current.previousElementSibling;

            while (sibling) {
                if (/^H[1-4]$/.test(sibling.tagName) && sibling.textContent.trim()) {
                    return sibling.textContent.trim();
                }

                sibling = sibling.previousElementSibling;
            }

            current = current.parentElement;
        }

        return '';
    }

    function kind(src) {
        var match = /\.(gif|png|jpe?g|webp|svg|avif)(?:[?#]|$)/i.exec(src || '');

        return match ? match[1].replace(/jpeg/i, 'jpg').toUpperCase() : 'IMG';
    }

    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }

    /* ---------- Caption: characters decode left to right ---------- */
    function decode(cap) {
        var title = cap.querySelector('.px-fig__title');
        var target = title.getAttribute('data-text');

        if (reduceMotion || ! target) {
            title.textContent = target;

            return;
        }

        var start = performance.now();
        var duration = Math.min(900, 250 + target.length * 18);

        cap.classList.add('is-typing');

        (function frame(now) {
            var p = Math.min(1, (now - start) / duration);
            var shown = Math.floor(target.length * p);
            var out = target.slice(0, shown);

            for (var i = shown; i < target.length; i++) {
                out += target[i] === ' ' ? ' ' : SCRAMBLE[(Math.random() * SCRAMBLE.length) | 0];
            }

            title.textContent = out;

            if (p < 1) {
                requestAnimationFrame(frame);
            } else {
                cap.classList.remove('is-typing');
            }
        })(start);
    }

    /* ---------- Canvas helpers ---------- */
    function mosaic(img, small, w, h, cell) {
        small.width = Math.max(1, Math.ceil(w / cell));
        small.height = Math.max(1, Math.ceil(h / cell));

        var sctx = small.getContext('2d');

        sctx.imageSmoothingEnabled = true;
        sctx.drawImage(img, 0, 0, small.width, small.height);

        return small;
    }

    function blit(ctx, small, w, h) {
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(small, 0, 0, small.width, small.height, 0, 0, small.width * (w / small.width), small.height * (h / small.height));
    }

    function size(fig) {
        var img = fig.querySelector('img');
        var canvas = fig.querySelector('.px-fig__canvas');
        var w = Math.max(1, Math.round(img.clientWidth));
        var h = Math.max(1, Math.round(img.clientHeight));

        if (canvas.width !== w || canvas.height !== h) {
            canvas.width = w;
            canvas.height = h;
        }

        return { img: img, canvas: canvas, ctx: canvas.getContext('2d'), w: w, h: h };
    }

    function cover(fig) {
        var s = size(fig);

        s.ctx.fillStyle = cssVar('--ux-ink', '#26251E');
        s.ctx.fillRect(0, 0, s.w, s.h);
    }

    // Stepped sharpening: hard jumps, no smoothing between them.
    function steps(fig, cells, stepMs, done) {
        var small = document.createElement('canvas');
        var index = 0;

        (function next() {
            if (index >= cells.length) {
                return done();
            }

            var s = size(fig);

            s.ctx.clearRect(0, 0, s.w, s.h);
            blit(s.ctx, mosaic(s.img, small, s.w, s.h, cells[index]), s.w, s.h);

            index++;
            setTimeout(next, stepMs);
        })();
    }

    /* ---------- Reveal: ink blocks open with a dithered sweep ---------- */
    function reveal(fig) {
        var s = size(fig);
        var cell = s.w < 420 ? 16 : 24;
        var cols = Math.ceil(s.w / cell);
        var rows = Math.ceil(s.h / cell);
        var tall = s.h > s.w * 1.4;
        var sweep = tall ? 1300 : 700;
        var wave = 110;
        var ink = cssVar('--ux-ink', '#26251E');
        var accent = cssVar('--ux-accent', '#F54E00');
        var small = document.createElement('canvas');
        var times = new Float32Array(cols * rows);

        for (var y = 0; y < rows; y++) {
            for (var x = 0; x < cols; x++) {
                var along = tall ? y / rows : x / cols;

                times[y * cols + x] = (along * 0.72 + (BAYER[y % 4][x % 4] / 16) * 0.28) * sweep;
            }
        }

        var start = performance.now();

        (function frame(now) {
            var t = now - start;
            var ctx = s.ctx;

            // Redraw the mosaic every frame so animated GIFs keep moving underneath.
            ctx.clearRect(0, 0, s.w, s.h);
            blit(ctx, mosaic(s.img, small, s.w, s.h, cell), s.w, s.h);

            for (var k = 0; k < times.length; k++) {
                var age = t - times[k];

                if (age >= wave) {
                    continue;
                }

                ctx.fillStyle = age < 0 ? ink : accent;
                ctx.fillRect((k % cols) * cell, ((k / cols) | 0) * cell, cell, cell);
            }

            if (t < sweep + wave) {
                return requestAnimationFrame(frame);
            }

            steps(fig, [cell / 2, cell / 4, cell / 8], 95, function () {
                fig.classList.add('is-done');
            });
        })(start);
    }

    // Used by cms-flow.js when a packet reaches a node: reveal it if it is still
    // covered (not scrolled into view yet), otherwise replay the mosaic glitch.
    window.pxProcess = function (fig) {
        if (fig.classList.contains('px-in')) {
            glitch(fig);
        } else {
            start(fig);
        }
    };

    function glitch(fig) {
        if (! fig.classList.contains('is-done') || fig.classList.contains('is-glitch')) {
            return;
        }

        var last = +fig.getAttribute('data-glitch') || 0;

        if (performance.now() - last < 1200) {
            return;
        }

        fig.setAttribute('data-glitch', performance.now());
        fig.classList.add('is-glitch');

        steps(fig, [14, 7, 3], 70, function () {
            fig.classList.remove('is-glitch');
        });
    }

    /* ---------- Build ---------- */
    function build(img, index, root) {
        var host = img.parentElement;
        var alone = host && host !== root && host.tagName === 'P' && host.children.length === 1 && ! host.textContent.trim();
        var anchor = alone ? host : img;

        var fig = document.createElement('figure');
        fig.className = 'px-fig';
        // Opt out of the store's scroll fade (phpeitor-ux.js): the pixel reveal replaces it.
        fig.setAttribute('data-ux-reveal', '1');

        var frame = document.createElement('span');
        frame.className = 'px-fig__frame';

        var title = headingFor(anchor, root) || img.getAttribute('alt') || document.title;

        anchor.parentNode.insertBefore(fig, anchor);
        frame.appendChild(img);
        fig.appendChild(frame);

        if (alone) {
            host.remove();
        }

        var glyph = document.createElement('span');
        glyph.className = 'px-fig__glyph';
        glyph.innerHTML = glyphSvg(GLYPH_ORDER[index % GLYPH_ORDER.length]);
        frame.appendChild(glyph);

        var cap = document.createElement('figcaption');
        cap.className = 'px-fig__cap';
        cap.innerHTML = '<span class="px-fig__num"></span><span class="px-fig__title"></span><span class="px-fig__meta"></span>';
        cap.querySelector('.px-fig__num').textContent = 'FIG.' + pad(index + 1);
        cap.querySelector('.px-fig__title').setAttribute('data-text', title);
        cap.querySelector('.px-fig__title').textContent = reduceMotion ? title : '';
        fig.appendChild(cap);

        var meta = function () {
            if (img.naturalWidth) {
                cap.querySelector('.px-fig__meta').textContent = img.naturalWidth + '×' + img.naturalHeight + ' · ' + kind(img.currentSrc || img.src);
            }
        };

        if (img.complete) {
            meta();
        } else {
            img.addEventListener('load', meta, { once: true });
        }

        if (reduceMotion) {
            fig.classList.add('px-in', 'is-done');

            return null;
        }

        var canvas = document.createElement('canvas');
        canvas.className = 'px-fig__canvas';
        canvas.setAttribute('aria-hidden', 'true');
        frame.insertBefore(canvas, glyph);

        cover(fig);

        fig.addEventListener('mouseenter', function () { glitch(fig); });

        return fig;
    }

    function start(fig) {
        if (fig.classList.contains('px-in')) {
            return;
        }

        var img = fig.querySelector('img');

        fig.classList.add('px-in');
        decode(fig.querySelector('.px-fig__cap'));

        var go = function () { reveal(fig); };

        if (img.complete && img.naturalWidth) {
            go();
        } else {
            img.addEventListener('load', go, { once: true });
            // Broken image: drop the overlay instead of leaving the ink block.
            img.addEventListener('error', function () { fig.classList.add('is-done'); }, { once: true });
        }
    }

    function init() {
        var root = document.querySelector('.cms-content');

        if (! root || root.hasAttribute('data-px-ready')) {
            return;
        }

        root.setAttribute('data-px-ready', '');

        // Pipeline pages (cms-flow.js): regroup the content into nodes first.
        if (window.pxFlow && root.hasAttribute('data-px-flow')) {
            window.pxFlow.build(root);
        }

        var figures = Array.prototype.slice.call(root.querySelectorAll('img'))
            .map(function (img, i) { return build(img, i, root); })
            .filter(Boolean);

        // Packets and wires (also static with reduced motion, so it runs before the early returns).
        if (window.pxFlow && root.hasAttribute('data-px-flow')) {
            window.pxFlow.start(root);
        }

        if (! figures.length) {
            root.querySelectorAll('.px-fig').forEach(function (fig) { decode(fig.querySelector('.px-fig__cap')); });

            return;
        }

        if (! ('IntersectionObserver' in window)) {
            return figures.forEach(start);
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    start(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -12% 0px', threshold: 0.12 });

        figures.forEach(function (fig) { observer.observe(fig); });

        // Keep the ink cover sized while waiting (responsive layout changes).
        window.addEventListener('resize', function () {
            figures.forEach(function (fig) {
                if (! fig.classList.contains('px-in')) {
                    cover(fig);
                }
            });
        });
    }

    // The layout mounts Vue on window "load", which replaces the #app DOM: build afterwards.
    if (document.readyState === 'complete') {
        setTimeout(init, 80);
    } else {
        window.addEventListener('load', function () { setTimeout(init, 80); });
    }
})();
