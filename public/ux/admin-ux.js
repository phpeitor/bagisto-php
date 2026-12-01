/*
 * Metadatape admin UX layer (see admin-ux.css).
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Logo sweep: once on load, again on hover / keyboard focus */
    function sweep(svg) {
        var anim = svg.querySelector('animateTransform');

        if (reduceMotion || ! anim || typeof anim.beginElement !== 'function' || Date.now() - (svg._amvLast || 0) < 2600) {
            return;
        }

        svg._amvLast = Date.now();

        anim.beginElement();
    }

    function bindLogos() {
        document.querySelectorAll('svg.amv-logo').forEach(function (svg) {
            if (svg.dataset.amvBound) {
                return;
            }

            svg.dataset.amvBound = '1';

            var target = svg.closest('a') || svg.parentElement;

            target.addEventListener('mouseenter', function () { sweep(svg); });
            target.addEventListener('focusin', function () { sweep(svg); });

            if (svg.getBoundingClientRect().width > 0) {
                setTimeout(function () { sweep(svg); }, 400);
            }
        });
    }

    /* 2. Sticky page action bar (title + Volver / Guardar). The title row is
          nested differently per screen, so mark the outermost wrapper that is
          still a direct child of the page form / content box (admin-ux.css §8). */
    function stickActionBar() {
        var title = document.querySelector('[class*="min-h-[calc(100vh-62px)]"] p.text-xl.font-bold');
        var row = title && title.closest('div.flex.justify-between');

        if (! row || document.querySelector('.ux-sticky-bar')) {
            return;
        }

        var el = row;

        for (var i = 0; i < 3 && el.parentElement; i++) {
            var parent = el.parentElement;

            if (parent.tagName === 'FORM' || parent.matches('.w-full.overflow-x-hidden')) {
                break;
            }

            el = parent;
        }

        // Only a short wrapper (title + locale switcher), never a whole form section.
        if (el.offsetHeight > 160) {
            el = row;
        }

        el.classList.add('ux-sticky-bar');
    }

    /* 3. "Desarrollado por amvsoft.tech❤️": the emoji becomes a spinning 3D heart.
          Seven stacked SVG layers along Z give it thickness while it turns
          (admin-ux.css §10). Text nodes only inside the footer lines. */
    var HEART_PATH = 'M12 21.2s-7.6-4.6-10.1-9.4C.3 8.4 2 4.3 5.9 3.9c2.4-.3 4.2 1.1 6.1 3.2 1.9-2.1 3.7-3.5 6.1-3.2 3.9.4 5.6 4.5 4 7.9-2.5 4.8-10.1 9.4-10.1 9.4z';

    function heartMarkup() {
        var layers = '';

        for (var i = 0; i < 7; i++) {
            var face = i === 0 ? ' ux-heart__layer--front' : (i === 6 ? ' ux-heart__layer--back' : '');

            layers += '<svg class="ux-heart__layer' + face + '" style="--z:' + i + '" viewBox="0 0 24 24" aria-hidden="true">'
                + '<path d="' + HEART_PATH + '"/>'
                + (i === 0 ? '<ellipse class="ux-heart__shine" cx="7.6" cy="8.2" rx="2.3" ry="1.5" transform="rotate(-35 7.6 8.2)"/>' : '')
                + '</svg>';
        }

        return '<span class="ux-heart" role="img" aria-label="amor"><span class="ux-heart__spin">' + layers + '</span></span>';
    }

    function spinHearts() {
        document.querySelectorAll('.adm-login__powered, [class*="min-h-[calc(100vh-62px)]"] > .mt-auto > div').forEach(function (box) {
            var walker = document.createTreeWalker(box, NodeFilter.SHOW_TEXT);
            var nodes = [];

            while (walker.nextNode()) {
                if (/\u2764\uFE0F?/.test(walker.currentNode.nodeValue)) {
                    nodes.push(walker.currentNode);
                }
            }

            nodes.forEach(function (node) {
                var parts = node.nodeValue.split(/\u2764\uFE0F?/);
                var frag = document.createDocumentFragment();

                parts.forEach(function (text, index) {
                    if (text) {
                        frag.appendChild(document.createTextNode(text));
                    }

                    if (index < parts.length - 1) {
                        var holder = document.createElement('span');

                        holder.innerHTML = heartMarkup();
                        frag.appendChild(holder.firstChild);
                    }
                });

                node.parentNode.replaceChild(frag, node);
            });
        });
    }

    // Vue mounts #app on window load and replaces the server DOM, so bind after
    // that; the drawer logo appears later, hence the observer.
    function start() {
        bindLogos();
        stickActionBar();
        spinHearts();

        new MutationObserver(function () { bindLogos(); stickActionBar(); spinHearts(); }).observe(document.body, { childList: true, subtree: true });
    }

    window.addEventListener('load', function () { setTimeout(start, 250); });
})();
