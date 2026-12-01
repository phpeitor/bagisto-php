/*
 * CMS pipeline ("dataflow") for pages listed in cms/page.blade.php ($pxFlow, e.g. whats-new).
 *
 * The editor content keeps its intro; every "heading + text + image" block becomes a node
 * of a live pipeline:  IN ($ laravel new) → 01 → 02 → 03 ↓ 06 ← 05 ← 04 → OUT (production).
 * Nodes are laid out in a snake on a CSS grid (3 / 2 / 1 columns), wires are an SVG drawn
 * from the real node boxes, and a pixel packet with a trail runs along them: each node it
 * reaches goes waiting → processing (LED, progress bar; its GIF is revealed or glitched) → OK.
 * The last paragraph after the final image becomes the OUT node text.
 *
 * cms-pixel.js calls pxFlow.build(root) before wrapping the images and pxFlow.start(root)
 * after. Pauses off-screen / in background tabs; prefers-reduced-motion shows the final state.
 */
(function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var SVGNS = 'http://www.w3.org/2000/svg';

    function el(tag, className, text) {
        var node = document.createElement(tag);

        if (className) {
            node.className = className;
        }

        if (text != null) {
            node.textContent = text;
        }

        return node;
    }

    function isBlank(node) {
        return ! node.querySelector('img') && ! node.textContent.replace(/ /g, ' ').trim();
    }

    function hasImage(node) {
        return node.tagName === 'IMG' || !! node.querySelector('img');
    }

    function pad(n, size) {
        n = String(n);

        while (n.length < size) {
            n = '0' + n;
        }

        return n;
    }

    /* ---------- Parse the editor content into intro / items / outro ---------- */
    function parse(root) {
        var items = [];
        var current = null;

        Array.prototype.slice.call(root.children).forEach(function (node) {
            var heading = /^H[2-4]$/.test(node.tagName) && ! isBlank(node);

            if (heading && (current || /^H[34]$/.test(node.tagName))) {
                current = { heading: node, text: [], image: null, after: [] };
                items.push(current);

                return;
            }

            if (! current) {
                return;
            }

            if (isBlank(node)) {
                node.remove();

                return;
            }

            if (hasImage(node) && ! current.image) {
                current.image = node;
            } else if (current.image) {
                current.after.push(node);
            } else {
                current.text.push(node);
            }
        });

        items = items.filter(function (item) { return item.image; });

        // Text after the last image closes the page: it goes to the OUT node.
        var outro = items.length ? items[items.length - 1].after.splice(0) : [];

        return { items: items, outro: outro };
    }

    /* ---------- Build the board ---------- */
    function build(root) {
        var L;

        try {
            L = JSON.parse(root.getAttribute('data-px-flow') || '{}');
        } catch (e) {
            L = {};
        }

        var parsed = parse(root);

        if (parsed.items.length < 3) {
            root.removeAttribute('data-px-flow');

            return;
        }

        var section = el('section', 'pxf');
        section.setAttribute('aria-label', L.label || '');
        // Opt out of the store's scroll fade (phpeitor-ux.js).
        section.setAttribute('data-ux-reveal', '1');

        var bar = el('header', 'pxf__bar');
        bar.appendChild(el('span', 'pxf__kicker', L.kicker || 'Pipeline'));

        var live = el('span', 'pxf__live');
        live.appendChild(el('i'));
        live.appendChild(document.createTextNode(L.live || 'Live'));
        bar.appendChild(live);
        section.appendChild(bar);

        var board = el('div', 'pxf__board');
        var wires = document.createElementNS(SVGNS, 'svg');
        wires.setAttribute('class', 'pxf__wires');
        wires.setAttribute('aria-hidden', 'true');
        board.appendChild(wires);

        // IN
        var src = el('div', 'pxf__node pxf__node--src');
        src.appendChild(el('span', 'pxf__tag', '/ IN · ' + (L.source || 'Input')));

        var cmd = el('code', 'pxf__cmd');
        cmd.appendChild(el('span', 'pxf__prompt', '$'));
        cmd.appendChild(document.createTextNode(' ' + (L.command || '')));
        cmd.appendChild(el('i', 'pxf__caret'));
        src.appendChild(cmd);
        src.appendChild(el('p', 'pxf__note', L['source-text'] || ''));
        board.appendChild(src);

        // Steps
        var steps = parsed.items.map(function (item, index) {
            var node = el('article', 'pxf__node pxf__step');
            node.setAttribute('data-state', 'idle');

            // The editor colored each heading: keep it as the node's pixel color only.
            var colored = item.heading.querySelector('[style*="color"]');

            if (colored) {
                node.style.setProperty('--node-c', colored.style.color);
            }

            item.heading.querySelectorAll('[style]').forEach(function (span) { span.style.color = ''; });

            var head = el('div', 'pxf__head');
            head.appendChild(el('span', 'pxf__num', '/ ' + pad(index + 1, 2)));
            head.appendChild(el('span', 'pxf__led'));
            head.appendChild(el('span', 'pxf__state', L.idle || 'Waiting'));
            node.appendChild(head);

            var prog = el('div', 'pxf__prog');
            prog.appendChild(el('span'));
            node.appendChild(prog);

            node.appendChild(item.heading);
            item.text.forEach(function (p) { node.appendChild(p); });
            node.appendChild(item.image);
            item.after.forEach(function (p) { node.appendChild(p); });

            board.appendChild(node);

            return node;
        });

        // OUT
        var sink = el('div', 'pxf__node pxf__node--sink');
        sink.appendChild(el('span', 'pxf__tag', '/ OUT · ' + (L.sink || 'Production')));

        var stats = el('div', 'pxf__stats');
        var count = el('span', 'pxf__count');
        count.appendChild(el('b', null, '0000'));
        count.appendChild(document.createTextNode(' ' + (L.builds || 'Builds')));
        stats.appendChild(count);

        var checks = el('span', 'pxf__checks');
        checks.appendChild(el('b', null, '0/' + steps.length));
        checks.appendChild(document.createTextNode(' ' + (L.checks || 'checks')));
        stats.appendChild(checks);
        sink.appendChild(stats);

        parsed.outro.forEach(function (p) { sink.appendChild(p); });
        board.appendChild(sink);

        section.appendChild(board);

        // The steps left the editor flow, so the intro stays above the board.
        root.appendChild(section);

        root._pxf = { section: section, board: board, wires: wires, src: src, steps: steps, sink: sink, L: L };
    }

    /* ---------- Layout: snake on the grid ---------- */
    function columns(board) {
        return parseInt(getComputedStyle(board).getPropertyValue('--cols'), 10) || 1;
    }

    function place(f) {
        var cols = columns(f.board);

        if (f.cols === cols) {
            return;
        }

        f.cols = cols;

        f.steps.forEach(function (node, i) {
            var row = Math.floor(i / cols);
            var col = i % cols;

            if (row % 2 === 1) {
                col = cols - 1 - col;
            }

            node.style.gridRow = String(row + 2);
            node.style.gridColumn = String(col + 1);
        });

        f.src.style.gridRow = '1';
        f.sink.style.gridRow = String(Math.ceil(f.steps.length / cols) + 2);
    }

    /* ---------- Wires ---------- */
    function box(node, origin) {
        var r = node.getBoundingClientRect();

        return {
            left: r.left - origin.left,
            right: r.right - origin.left,
            top: r.top - origin.top,
            bottom: r.bottom - origin.top,
        };
    }

    // Straight orthogonal segment between two neighbouring nodes.
    function segment(a, b, headY) {
        if (b.top >= a.bottom - 1) {
            var x = (Math.max(a.left, b.left) + Math.min(a.right, b.right)) / 2;

            return { d: 'M' + x + ' ' + a.bottom + 'V' + b.top, ends: [[x, a.bottom], [x, b.top]] };
        }

        var y = Math.max(a.top, b.top) + headY;

        if (b.left >= a.right - 1) {
            return { d: 'M' + a.right + ' ' + y + 'H' + b.left, ends: [[a.right, y], [b.left, y]] };
        }

        return { d: 'M' + a.left + ' ' + y + 'H' + b.right, ends: [[a.left, y], [b.right, y]] };
    }

    function draw(f) {
        place(f);

        var origin = f.board.getBoundingClientRect();
        var chain = [f.src].concat(f.steps, [f.sink]);
        var svg = f.wires;

        svg.setAttribute('width', origin.width);
        svg.setAttribute('height', origin.height);
        svg.setAttribute('viewBox', '0 0 ' + origin.width + ' ' + origin.height);

        if (! f.paths) {
            f.paths = [];
            f.lit = [];
            for (var i = 0; i < chain.length - 1; i++) {
                var base = document.createElementNS(SVGNS, 'path');
                base.setAttribute('class', 'pxf__wire');
                svg.appendChild(base);

                var lit = document.createElementNS(SVGNS, 'path');
                lit.setAttribute('class', 'pxf__wire pxf__wire--lit');
                svg.appendChild(lit);

                f.paths.push(base);
                f.lit.push(lit);
            }

            f.portGroup = document.createElementNS(SVGNS, 'g');
            f.portGroup.setAttribute('class', 'pxf__ports');
            svg.appendChild(f.portGroup);

            f.packet = document.createElementNS(SVGNS, 'g');
            f.packet.setAttribute('class', 'pxf__packet');

            [10, 7, 5, 3].forEach(function (size, k) {
                var rect = document.createElementNS(SVGNS, 'rect');
                rect.setAttribute('width', size);
                rect.setAttribute('height', size);
                rect.setAttribute('opacity', [1, .7, .45, .25][k]);
                f.packet.appendChild(rect);
            });

            svg.appendChild(f.packet);
        }

        var headY = 22;
        var ports = '';

        for (var j = 0; j < chain.length - 1; j++) {
            var s = segment(box(chain[j], origin), box(chain[j + 1], origin), headY);

            f.paths[j].setAttribute('d', s.d);
            f.lit[j].setAttribute('d', s.d);

            s.ends.forEach(function (p) {
                ports += '<rect x="' + (p[0] - 3) + '" y="' + (p[1] - 3) + '" width="6" height="6"/>';
            });
        }

        f.portGroup.innerHTML = ports;
    }

    /* ---------- Runner ---------- */
    function setState(f, node, state) {
        var L = f.L;

        node.setAttribute('data-state', state);
        node.querySelector('.pxf__state').textContent =
            state === 'run' ? (L.running || 'Processing') : state === 'ok' ? (L.ok || 'OK') : (L.idle || 'Waiting');
    }

    function travel(f, index, done) {
        var path = f.paths[index];
        var length = path.getTotalLength();
        var duration = Math.max(380, Math.min(950, length * 2.4));
        var rects = f.packet.children;
        var start = null;

        f.packet.style.display = '';

        (function frame(now) {
            if (f.stopped) {
                return;
            }

            if (start === null) {
                start = now;
            }

            var p = Math.min(1, (now - start) / duration);

            for (var k = 0; k < rects.length; k++) {
                // The trail lags behind the head by a few pixels per square.
                var at = Math.max(0, p * length - k * 9);
                var pt = path.getPointAtLength(at);
                var size = +rects[k].getAttribute('width');

                // Snap to a 2px grid: the packet moves like a sprite, not a vector.
                rects[k].setAttribute('x', Math.round((pt.x - size / 2) / 2) * 2);
                rects[k].setAttribute('y', Math.round((pt.y - size / 2) / 2) * 2);
            }

            f.lit[index].style.strokeDashoffset = String(length * (1 - p));
            f.lit[index].style.strokeDasharray = String(length);

            if (p < 1) {
                requestAnimationFrame(frame);
            } else {
                done();
            }
        })(performance.now());
    }

    function active(f) {
        return f.visible && ! document.hidden;
    }

    function later(f, fn, ms) {
        setTimeout(function () {
            if (f.stopped) {
                return;
            }

            if (active(f)) {
                fn();
            } else {
                f.pending = fn;
            }
        }, ms);
    }

    function cycle(f) {
        var total = f.steps.length;
        var ok = 0;
        var checks = f.sink.querySelector('.pxf__checks b');

        f.steps.forEach(function (node) { setState(f, node, 'idle'); });
        // Lit wires off: one dash as long as the path, pushed fully out.
        f.lit.forEach(function (lit) {
            var length = lit.getTotalLength();

            lit.style.strokeDasharray = String(length);
            lit.style.strokeDashoffset = String(length);
        });
        f.sink.classList.remove('is-ok');
        checks.textContent = '0/' + total;

        (function hop(i) {
            travel(f, i, function () {
                if (i === total) {
                    f.builds++;
                    f.sink.querySelector('.pxf__count b').textContent = pad(f.builds, 4);
                    f.sink.classList.add('is-ok');
                    f.packet.style.display = 'none';

                    return later(f, function () { cycle(f); }, 2600);
                }

                var node = f.steps[i];
                var fig = node.querySelector('.px-fig');

                setState(f, node, 'run');

                if (fig && window.pxProcess) {
                    window.pxProcess(fig);
                }

                later(f, function () {
                    setState(f, node, 'ok');
                    checks.textContent = (++ok) + '/' + total;
                    hop(i + 1);
                }, 950);
            });
        })(0);
    }

    function start(root) {
        var f = root._pxf;

        if (! f) {
            return;
        }

        draw(f);

        var redraw = function () { draw(f); };

        if ('ResizeObserver' in window) {
            new ResizeObserver(redraw).observe(f.board);
        } else {
            window.addEventListener('resize', redraw);
        }

        // Images change height while loading (and when the pixel reveal wraps them).
        f.board.querySelectorAll('img').forEach(function (img) {
            img.addEventListener('load', redraw);
        });

        if (reduceMotion) {
            f.steps.forEach(function (node) { setState(f, node, 'ok'); });
            f.lit.forEach(function (lit) { lit.style.strokeDasharray = 'none'; });
            f.packet.style.display = 'none';
            f.sink.classList.add('is-ok');
            f.sink.querySelector('.pxf__checks b').textContent = f.steps.length + '/' + f.steps.length;
            f.sink.querySelector('.pxf__count b').textContent = pad(1, 4);

            return;
        }

        f.builds = 0;
        f.visible = false;

        var resume = function () {
            if (f.pending && active(f)) {
                var fn = f.pending;

                f.pending = null;
                fn();
            }
        };

        document.addEventListener('visibilitychange', resume);

        var begun = false;

        new IntersectionObserver(function (entries) {
            f.visible = entries[0].isIntersecting;

            if (f.visible && ! begun) {
                begun = true;
                draw(f);
                cycle(f);
            }

            resume();
        }, { threshold: 0.05 }).observe(f.board);
    }

    window.pxFlow = { build: build, start: start };
})();
