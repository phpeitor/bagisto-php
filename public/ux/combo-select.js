/*
 * Searchable select ("combobox") for long native selects marked with data-combo
 * (country / state in addresses, checkout and shipping estimate).
 *
 * Progressive enhancement: the native <select> stays in the DOM (visually hidden) and
 * keeps its name, Vue v-model and VeeValidate field; choosing an option sets its value
 * and dispatches input + change, exactly like a user pick. Search ignores case and
 * accents and also matches the ISO code ("pe" → Perú). data-combo-top="PE,..." pins
 * options at the top while the box is empty (country lists pin PE by default).
 *
 * Vue mounts on window "load" and renders some selects later (v-if), so a
 * MutationObserver enhances new ones and drops widgets whose select is gone.
 */
(function () {
    var script = document.currentScript;
    var TEXT = {
        search: (script && script.getAttribute('data-search')) || 'Search…',
        empty: (script && script.getAttribute('data-empty')) || 'No results',
    };

    var uid = 0;
    var widgets = [];

    function fold(text) {
        return String(text || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
    }

    // Country names come from the database in English ("Spain"): show them in the page
    // language from the ISO code ("España") and keep the original name as a search alias.
    var lang = document.documentElement.lang || navigator.language || 'en';
    var regions = null;

    try {
        regions = new Intl.DisplayNames([lang], { type: 'region' });
    } catch (e) {
        regions = null;
    }

    function isCountry(select) {
        return /country\]?$/.test(select.name || '');
    }

    function label(option) {
        if (option._label === undefined) {
            var name = option.text.trim();
            var local = null;

            if (regions && option.parentNode && isCountry(option.closest('select') || {}) && /^[A-Z]{2}$/.test(option.value)) {
                try {
                    local = regions.of(option.value);
                } catch (e) {
                    local = null;
                }
            }

            option._label = local && local !== option.value ? local : name;
            option._search = fold(option._label) + ' ' + fold(name) + ' ' + fold(option.getAttribute('data-alias'));
        }

        return option._label;
    }

    function options(select) {
        return Array.prototype.filter.call(select.options, function (option) {
            return option.value !== '' && ! option.disabled;
        });
    }

    function selectedText(select) {
        var option = select.options[select.selectedIndex];

        return option && option.value !== '' ? label(option) : '';
    }

    function placeholder(select) {
        var first = select.options[0];

        return first && first.value === '' ? first.text.trim() : TEXT.search;
    }

    function enhance(select) {
        if (select._combo) {
            return;
        }

        var id = 'ux-combo-' + (++uid);
        var wrap = document.createElement('div');
        wrap.className = 'ux-combo';

        var input = document.createElement('input');
        input.type = 'text';
        input.className = 'ux-combo__input ' + select.className.replace(/\bcustom-select\b/, '');
        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-controls', id + '-list');
        input.setAttribute('autocomplete', 'off');
        input.setAttribute('spellcheck', 'false');

        var label = select.getAttribute('aria-label') || select.getAttribute('label');

        if (label) {
            input.setAttribute('aria-label', label);
        }

        // Keep <label for="..."> working: the visible control takes the id.
        if (select.id) {
            input.id = select.id + '-combo';

            document.querySelectorAll('label[for="' + select.id + '"]').forEach(function (l) {
                l.setAttribute('for', input.id);
            });
        }

        var chevron = document.createElement('span');
        chevron.className = 'ux-combo__chevron';
        chevron.setAttribute('aria-hidden', 'true');

        var list = document.createElement('ul');
        list.className = 'ux-combo__list';
        list.id = id + '-list';
        list.setAttribute('role', 'listbox');
        list.hidden = true;

        wrap.appendChild(input);
        wrap.appendChild(chevron);
        wrap.appendChild(list);

        select.classList.add('ux-combo__native');
        select.setAttribute('tabindex', '-1');
        select.setAttribute('aria-hidden', 'true');
        select.insertAdjacentElement('afterend', wrap);

        var state = { select: select, wrap: wrap, input: input, list: list, items: [], active: -1, open: false };

        select._combo = state;
        widgets.push(state);

        sync(state);
        bind(state);
    }

    function sync(state) {
        var select = state.select;

        if (! state.open) {
            state.input.value = selectedText(select);
        }

        if (! state.open) {
            state.input.placeholder = placeholder(select);
        }

        state.input.disabled = select.disabled;

        // Mirror the validation error border the form adds to the native select.
        state.input.classList.toggle('is-invalid', /border-red-500/.test(select.className));
    }

    function render(state, query) {
        var select = state.select;
        var q = fold(query);
        var all = options(select);
        // The store sells mostly in Peru: pin it for country lists unless told otherwise.
        var top = (select.getAttribute('data-combo-top') || (isCountry(select) ? 'PE' : ''))
            .split(',').filter(Boolean);
        var ranked;

        if (! q) {
            var pinned = top.map(function (code) {
                return all.filter(function (o) { return o.value === code; })[0];
            }).filter(Boolean);

            // Alphabetical in the page language (the native order follows the English names).
            ranked = pinned.concat(all
                .filter(function (o) { return pinned.indexOf(o) === -1; })
                .sort(function (a, b) { return label(a).localeCompare(label(b), lang); }));
            state.pinned = pinned.length;
        } else {
            state.pinned = 0;
            ranked = all
                .map(function (o) {
                    label(o);

                    var name = fold(o._label);
                    var code = fold(o.value);
                    var any = o._search;
                    var alias = fold(o.getAttribute('data-alias'));
                    var score = code === q || (alias && alias === q) ? 0
                        : name.indexOf(q) === 0 ? 1
                        : any.split(/[\s(,-]+/).some(function (w) { return w.indexOf(q) === 0; }) ? 2
                        : any.indexOf(q) !== -1 ? 3
                        : -1;

                    return { o: o, score: score };
                })
                .filter(function (r) { return r.score !== -1; })
                .sort(function (a, b) { return a.score - b.score || label(a.o).localeCompare(label(b.o), lang); })
                .map(function (r) { return r.o; });
        }

        state.items = ranked;
        state.list.innerHTML = '';

        if (! ranked.length) {
            var empty = document.createElement('li');
            empty.className = 'ux-combo__empty';
            empty.textContent = TEXT.empty;
            state.list.appendChild(empty);
            setActive(state, -1);

            return;
        }

        var fragment = document.createDocumentFragment();

        ranked.forEach(function (option, index) {
            var li = document.createElement('li');
            li.id = state.list.id + '-' + index;
            li.className = 'ux-combo__option';
            li.setAttribute('role', 'option');
            li.setAttribute('data-index', index);
            li.setAttribute('aria-selected', option.value === select.value ? 'true' : 'false');

            if (index === state.pinned - 1) {
                li.classList.add('is-last-pinned');
            }

            var code = document.createElement('span');
            code.className = 'ux-combo__code';
            code.textContent = option.value.length <= 3 ? option.value : '';

            var text = document.createElement('span');
            text.className = 'ux-combo__text';
            highlight(text, label(option), q);

            li.appendChild(code);
            li.appendChild(text);
            fragment.appendChild(li);
        });

        state.list.appendChild(fragment);

        var current = ranked.indexOf(select.options[select.selectedIndex]);

        setActive(state, q ? 0 : Math.max(0, current));
    }

    // Bold the matched part (accent-insensitive: positions are the same after folding
    // because NFD marks are removed one-to-one for Latin letters).
    function highlight(node, text, q) {
        var at = q ? fold(text).indexOf(q) : -1;

        if (at === -1 || fold(text).length !== text.length) {
            node.textContent = text;

            return;
        }

        node.appendChild(document.createTextNode(text.slice(0, at)));

        var mark = document.createElement('mark');
        mark.textContent = text.slice(at, at + q.length);
        node.appendChild(mark);

        node.appendChild(document.createTextNode(text.slice(at + q.length)));
    }

    function setActive(state, index) {
        var previous = state.list.querySelector('.is-active');

        if (previous) {
            previous.classList.remove('is-active');
        }

        state.active = index;

        var li = index >= 0 ? state.list.children[index] : null;

        if (li && li.classList.contains('ux-combo__option')) {
            li.classList.add('is-active');
            state.input.setAttribute('aria-activedescendant', li.id);

            var top = li.offsetTop;
            var bottom = top + li.offsetHeight;

            if (top < state.list.scrollTop) {
                state.list.scrollTop = top;
            } else if (bottom > state.list.scrollTop + state.list.clientHeight) {
                state.list.scrollTop = bottom - state.list.clientHeight;
            }
        } else {
            state.input.removeAttribute('aria-activedescendant');
        }
    }

    function open(state) {
        if (state.open || state.select.disabled) {
            return;
        }

        state.open = true;
        state.wrap.classList.add('is-open');
        state.input.setAttribute('aria-expanded', 'true');
        state.list.hidden = false;

        // Show everything on open; the current value stays as a hint until typing.
        state.input.placeholder = selectedText(state.select) || placeholder(state.select);
        state.input.value = '';

        render(state, '');

        // Open upwards when there is no room below (bottom of the checkout form).
        var rect = state.wrap.getBoundingClientRect();
        state.wrap.classList.toggle('is-up', window.innerHeight - rect.bottom < 280 && rect.top > 320);
    }

    function close(state) {
        if (! state.open) {
            return;
        }

        state.open = false;
        state.wrap.classList.remove('is-open', 'is-up');
        state.input.setAttribute('aria-expanded', 'false');
        state.input.removeAttribute('aria-activedescendant');
        state.list.hidden = true;

        sync(state);
    }

    function choose(state, option) {
        var select = state.select;

        if (option && select.value !== option.value) {
            select.value = option.value;
            select.dispatchEvent(new Event('input', { bubbles: true }));
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        close(state);
    }

    function bind(state) {
        var input = state.input;

        input.addEventListener('focus', function () { open(state); });
        input.addEventListener('click', function () { open(state); });

        state.wrap.querySelector('.ux-combo__chevron').addEventListener('mousedown', function (event) {
            event.preventDefault();

            if (state.open) {
                close(state);
            } else {
                input.focus();
                open(state);
            }
        });

        input.addEventListener('input', function () {
            open(state);
            render(state, input.value);
        });

        input.addEventListener('keydown', function (event) {
            var count = state.items.length;

            switch (event.key) {
                case 'ArrowDown':
                    event.preventDefault();
                    open(state);
                    setActive(state, Math.min(count - 1, state.active + 1));
                    break;

                case 'ArrowUp':
                    event.preventDefault();
                    setActive(state, Math.max(0, state.active - 1));
                    break;

                case 'PageDown':
                    event.preventDefault();
                    setActive(state, Math.min(count - 1, state.active + 8));
                    break;

                case 'PageUp':
                    event.preventDefault();
                    setActive(state, Math.max(0, state.active - 8));
                    break;

                case 'Enter':
                    if (state.open) {
                        // Never submit the form while picking.
                        event.preventDefault();

                        if (state.active >= 0 && state.items[state.active]) {
                            choose(state, state.items[state.active]);
                        }
                    }
                    break;

                case 'Escape':
                    if (state.open) {
                        event.preventDefault();
                        close(state);
                    }
                    break;

                case 'Tab':
                    // Typed something and tabbed away: take the best match.
                    if (state.open && input.value.trim() && state.items[state.active]) {
                        choose(state, state.items[state.active]);
                    } else {
                        close(state);
                    }
                    break;
            }
        });

        // mousedown (not click) so the input does not blur before the pick.
        state.list.addEventListener('mousedown', function (event) {
            event.preventDefault();

            var li = event.target.closest('.ux-combo__option');

            if (li) {
                choose(state, state.items[+li.getAttribute('data-index')]);
            }
        });

        state.list.addEventListener('mousemove', function (event) {
            var li = event.target.closest('.ux-combo__option');

            if (li && ! li.classList.contains('is-active')) {
                setActive(state, +li.getAttribute('data-index'));
            }
        });

        input.addEventListener('blur', function () {
            setTimeout(function () { close(state); }, 0);
        });

        state.select.addEventListener('change', function () { sync(state); });
    }

    function scan(root) {
        (root.querySelectorAll ? root : document).querySelectorAll('select[data-combo]').forEach(enhance);
    }

    function cleanup() {
        widgets = widgets.filter(function (state) {
            if (document.contains(state.select)) {
                return true;
            }

            state.wrap.remove();

            return false;
        });
    }

    function init() {
        scan(document);

        new MutationObserver(function (mutations) {
            var added = mutations.some(function (m) { return m.addedNodes.length; });

            cleanup();

            if (added) {
                scan(document);
            }
        }).observe(document.body, { childList: true, subtree: true });

        // v-model can change the value without events (old() values, address edit, Vue resets).
        setInterval(function () {
            if (! document.hidden) {
                widgets.forEach(sync);
            }
        }, 400);
    }

    if (document.readyState === 'complete') {
        init();
    } else {
        window.addEventListener('load', function () { setTimeout(init, 0); });
    }
})();
