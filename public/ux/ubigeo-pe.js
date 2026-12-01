/*
 * Peru ubigeo for address forms (create / edit address, checkout).
 *
 * When the country is PE:
 *  - Department: if Bagisto already lists Peru's states (migration
 *    2026_12_01_000000_add_peru_departments_to_country_states) the native state select is
 *    used; otherwise the free-text state input gets a department picker on top that
 *    writes the chosen name into it.
 *  - City: replaced visually by Province + District pickers; the hidden city input receives
 *    "District, Province" (option (a), no new column). The INEI code of the district is
 *    kept in data-ubigeo on the city input for a future ubigeo column.
 * The pickers are plain selects marked data-combo, so combo-select.js makes them
 * searchable. Data: public/ux/ubigeo-pe.json, fetched only when Peru is chosen.
 *  - Tax ID (vat_id): label "RUC, DNI o CE (opcional)" and a live hint
 *    (valid RUC of a company / person, valid DNI or CE, wrong check digit). Same rules as
 *    Webkul\Customer\Rules\PeruTaxId on the server.
 * Any other country: everything goes back to the original fields.
 */
(function () {
    var script = document.currentScript;
    var URL_JSON = script && script.getAttribute('data-src');
    var TEXT = {
        department: (script && script.getAttribute('data-department')) || 'Department',
        province: (script && script.getAttribute('data-province')) || 'Province',
        district: (script && script.getAttribute('data-district')) || 'District',
        label: (script && script.getAttribute('data-label')) || 'Province and district',
    };

    var TAX = {};

    try {
        TAX = JSON.parse((script && script.getAttribute('data-tax')) || '{}');
    } catch (e) {
        TAX = {};
    }

    var data = null;
    var loading = null;
    var blocks = [];

    function load() {
        if (! loading) {
            loading = fetch(URL_JSON, { credentials: 'same-origin' })
                .then(function (response) { return response.json(); })
                .then(function (json) { data = json.departments || {}; })
                .catch(function () { loading = null; });
        }

        return loading;
    }

    function fold(text) {
        return String(text || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
    }

    // "LIMA", "lima" or "Lima (Metropolitana)" typed before → "Lima".
    function matchKey(object, value) {
        var wanted = fold(value).replace(/\s*\(.*\)$/, '');

        return Object.keys(object || {}).filter(function (key) { return fold(key) === wanted; })[0] || null;
    }

    function fire(input, value) {
        if (input.value === value) {
            return;
        }

        input.value = value;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function makeSelect(label) {
        var select = document.createElement('select');

        select.setAttribute('data-combo', '');
        select.setAttribute('aria-label', label);
        select.className = 'custom-select mb-1.5 w-full rounded-lg border border-zinc-200 bg-white px-5 py-3 text-base text-gray-600 transition-all hover:border-gray-400 focus-visible:outline-none max-md:py-2 max-sm:px-4 max-sm:text-sm';

        return select;
    }

    function fill(select, label, values, current) {
        var key = values.join('|');

        if (select._key === key) {
            return;
        }

        select._key = key;
        select.innerHTML = '';

        var empty = document.createElement('option');
        empty.value = '';
        empty.textContent = label;
        select.appendChild(empty);

        values.forEach(function (value) {
            var option = document.createElement('option');
            option.value = value;
            option.textContent = value;

            // Initials as a search alias: "San Juan de Lurigancho" → SJL, "Villa El Salvador" → VES.
            var words = value.split(/\s+/).filter(function (w) { return ! /^(de|del|y)$/i.test(w); });

            if (words.length >= 3) {
                option.setAttribute('data-alias', words.map(function (w) { return w[0]; }).join(''));
            }

            select.appendChild(option);
        });

        select.value = current && values.indexOf(current) !== -1 ? current : '';
    }

    // The control group that holds a field (the label lives there too).
    function group(field) {
        var node = field.parentElement;

        while (node && node !== document.body && ! node.querySelector('label')) {
            node = node.parentElement;
        }

        return node;
    }

    // Swap the first text node of the field's label; returns how to undo it.
    function relabel(field, text) {
        var g = group(field);
        var label = g ? g.querySelector('label') : null;
        var node = label ? Array.prototype.filter.call(label.childNodes, function (n) {
            return n.nodeType === 3 && n.nodeValue.trim();
        })[0] : null;

        if (! node) {
            return null;
        }

        var original = node.nodeValue;
        node.nodeValue = ' ' + text + ' ';

        return function () { node.nodeValue = original; };
    }

    /* ---------- RUC / DNI (same rules as PeruTaxId.php) ---------- */
    function cleanTax(value) {
        return String(value || '').replace(/[\s.\-]/g, '');
    }

    function validRuc(value) {
        if (! /^\d{11}$/.test(value) || ['10', '15', '16', '17', '20'].indexOf(value.slice(0, 2)) === -1) {
            return false;
        }

        var weights = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2];
        var sum = 0;

        for (var i = 0; i < 10; i++) {
            sum += +value[i] * weights[i];
        }

        var check = 11 - (sum % 11);
        check = check === 10 ? 0 : (check === 11 ? 1 : check);

        return check === +value[10];
    }

    function taxHint(input) {
        var hint = input._tax.hint;
        var value = cleanTax(input.value);
        var text = '';
        var state = '';

        if (! value) {
            text = '';
        } else if (validRuc(value)) {
            state = 'ok';
            text = value.slice(0, 2) === '20' ? TAX['ruc-company'] : value.slice(0, 2) === '10' ? TAX['ruc-person'] : TAX['ruc-other'];
        } else if (/^\d{8}$/.test(value)) {
            state = 'ok';
            text = TAX.dni;
        } else if (/^\d{11}$/.test(value)) {
            state = 'bad';
            text = TAX['bad-ruc'];
        } else if (/^[A-Za-z0-9]{9,12}$/.test(value)) {
            // Same as PeruTaxId::type(): 9–12 letters/digits that are not 11 digits.
            state = 'ok';
            text = TAX.ce;
        } else if (/^\d{1,7}$/.test(value)) {
            text = TAX.typing;
        } else {
            state = 'bad';
            text = TAX.bad;
        }

        hint.textContent = text || '';
        hint.hidden = ! text;
        hint.className = 'ux-taxhint' + (state ? ' is-' + state : '');
    }

    function taxField(block, on) {
        var scope = block.country.closest('form') || block.root();
        var input = scope ? scope.querySelector('input[name$="vat_id"]') : null;

        if (! input) {
            return;
        }

        if (on) {
            if (input._tax) {
                return;
            }

            var hint = document.createElement('p');
            hint.setAttribute('aria-live', 'polite');
            hint.hidden = true;
            input.insertAdjacentElement('afterend', hint);

            input._tax = {
                hint: hint,
                placeholder: input.getAttribute('placeholder'),
                undo: TAX['label-pe'] ? relabel(input, TAX['label-pe']) : null,
                onInput: function () { taxHint(input); },
                onBlur: function () {
                    // "20-13131295 5" → "20131312955", "n12345678" → "N12345678" before it is saved.
                    var clean = cleanTax(input.value).toUpperCase();

                    if (clean !== input.value && /^[A-Za-z0-9]+$/.test(clean)) {
                        fire(input, clean);
                    }

                    taxHint(input);
                },
            };

            if (TAX.placeholder) {
                input.setAttribute('placeholder', TAX.placeholder);
            }

            input.addEventListener('input', input._tax.onInput);
            input.addEventListener('blur', input._tax.onBlur);
            taxHint(input);

            return;
        }

        if (input._tax) {
            var t = input._tax;

            input.removeEventListener('input', t.onInput);
            input.removeEventListener('blur', t.onBlur);

            if (t.placeholder != null) {
                input.setAttribute('placeholder', t.placeholder);
            }

            if (t.undo) {
                t.undo();
            }

            t.hint.remove();
            input._tax = null;
        }
    }

    /* ---------- One address block (country + state + city) ---------- */
    function Block(country) {
        this.country = country;
        this.on = false;
    }

    Block.prototype.root = function () {
        var node = this.country.parentElement;

        while (node && node !== document.body && ! node.querySelector('input[name$="city"]')) {
            node = node.parentElement;
        }

        return node && node !== document.body ? node : null;
    };

    Block.prototype.fields = function () {
        var root = this.root();

        if (! root) {
            return null;
        }

        return {
            state: root.querySelector('select[name$="state"]:not([data-ubigeo]), input[name$="state"]'),
            city: root.querySelector('input[name$="city"]'),
        };
    };

    Block.prototype.update = function () {
        if (! document.contains(this.country)) {
            this.off();

            return false;
        }

        var f = this.fields();

        taxField(this, this.country.value === 'PE');

        if (this.country.value !== 'PE' || ! f || ! f.city || ! f.state) {
            if (this.on) {
                this.leftPeru = Date.now();
            }

            this.off();

            // Vue swaps the state select for a text input a moment later and carries the
            // v-model value over ("Cusco" for Mexico): clear it once it shows up.
            if (this.leftPeru && f && f.state && data && matchKey(data, f.state.value)) {
                fire(f.state, '');
                this.leftPeru = 0;
            } else if (this.leftPeru && Date.now() - this.leftPeru > 3000) {
                this.leftPeru = 0;
            }

            return true;
        }

        if (! data) {
            load().then(this.update.bind(this));

            return true;
        }

        this.mount(f);
        this.refresh(f);

        return true;
    };

    Block.prototype.mount = function (f) {
        // Vue may swap the state field (input ↔ select) or the city input: remount then.
        if (this.on && this.city === f.city && this.state === f.state && document.contains(this.wrap)) {
            return;
        }

        this.off();

        this.on = true;
        this.city = f.city;
        this.state = f.state;

        // Department picker only while the state is free text (before the migration).
        if (f.state.tagName === 'INPUT') {
            this.dept = makeSelect(TEXT.department);
            this.dept.setAttribute('data-ubigeo', 'department');
            this.dept.addEventListener('change', this.onDepartment.bind(this));
            f.state.classList.add('ux-combo__native');
            f.state.insertAdjacentElement('afterend', this.dept);
        }

        this.wrap = document.createElement('div');
        this.wrap.className = 'ux-ubigeo';

        this.prov = makeSelect(TEXT.province);
        this.dist = makeSelect(TEXT.district);
        this.prov.setAttribute('data-ubigeo', 'province');
        this.dist.setAttribute('data-ubigeo', 'district');

        var a = document.createElement('div');
        var b = document.createElement('div');
        a.appendChild(this.prov);
        b.appendChild(this.dist);
        this.wrap.appendChild(a);
        this.wrap.appendChild(b);

        this.prov.addEventListener('change', this.onProvince.bind(this));
        this.dist.addEventListener('change', this.onDistrict.bind(this));

        f.city.classList.add('ux-combo__native');
        f.city.setAttribute('tabindex', '-1');
        f.city.insertAdjacentElement('afterend', this.wrap);

        // "Ciudad" → "Provincia y distrito", "Estado" → "Departamento"
        this.labels = [relabel(f.city, TEXT.label), relabel(f.state, TEXT.department)].filter(Boolean);
        this.lastDep = undefined;

        // Pre-select from what the address already has ("Miraflores, Lima").
        var parts = f.city.value.split(',').map(function (s) { return s.trim(); });
        this.wanted = { province: parts[1] || parts[0] || '', district: parts[1] ? parts[0] : '' };
    };

    Block.prototype.department = function () {
        var value = this.dept ? this.dept.value : this.state.value;

        return matchKey(data, value);
    };

    Block.prototype.refresh = function (f) {
        if (this.dept) {
            fill(this.dept, TEXT.department, Object.keys(data).sort(function (a, b) { return a.localeCompare(b, 'es'); }), matchKey(data, f.state.value) || this.dept.value);

            // "LIMA" typed in an older address is saved back as "Lima".
            if (this.dept.value && this.state.value !== this.dept.value) {
                fire(this.state, this.dept.value);
            }
        }

        var dep = this.department();

        // Department changed in the native state select: province and district start over.
        if (this.lastDep !== undefined && dep !== this.lastDep) {
            this.wanted = { province: '', district: '' };
            this.prov.value = '';
            this.dist.value = '';
            this.city.removeAttribute('data-ubigeo');
            fire(this.city, '');
        }

        this.lastDep = dep;

        var provinces = dep ? Object.keys(data[dep]).sort(function (a, b) { return a.localeCompare(b, 'es'); }) : [];

        fill(this.prov, TEXT.province, provinces, this.prov.value || matchKey(data[dep], this.wanted.province));
        this.prov.disabled = ! dep;

        var prov = matchKey(data[dep], this.prov.value);
        var districts = prov ? Object.keys(data[dep][prov]).sort(function (a, b) { return a.localeCompare(b, 'es'); }) : [];

        fill(this.dist, TEXT.district, districts, this.dist.value || matchKey(prov ? data[dep][prov] : null, this.wanted.district));
        this.dist.disabled = ! prov;

        // Mirror the "required" error of the hidden city input on the district picker.
        var invalid = /border-red-500/.test(this.city.className);
        this.dist.classList.toggle('border-red-500', invalid);
        this.prov.classList.toggle('border-red-500', invalid && ! this.prov.value);
    };

    Block.prototype.onDepartment = function () {
        fire(this.state, this.dept.value);
        this.wanted = { province: '', district: '' };
        this.prov.value = '';
        this.dist.value = '';
        fire(this.city, '');
        this.refresh(this.fields());
    };

    Block.prototype.onProvince = function () {
        this.wanted = { province: '', district: '' };
        this.dist.value = '';
        fire(this.city, '');
        this.refresh(this.fields());
    };

    Block.prototype.onDistrict = function () {
        var dep = this.department();
        var prov = this.prov.value;
        var dist = this.dist.value;

        if (dep && prov && dist) {
            this.city.setAttribute('data-ubigeo', data[dep][prov][dist]);
            fire(this.city, dist + ', ' + prov);
        } else {
            this.city.removeAttribute('data-ubigeo');
            fire(this.city, '');
        }
    };

    Block.prototype.off = function () {
        if (! this.on) {
            return;
        }

        this.on = false;

        if (this.wrap) {
            this.wrap.remove();
        }

        if (this.dept) {
            this.dept.remove();
            this.dept = null;
        }

        if (this.city) {
            this.city.classList.remove('ux-combo__native');
            this.city.removeAttribute('tabindex');
        }

        if (this.state) {
            this.state.classList.remove('ux-combo__native');

            // Leaving Peru with the free-text state: don't keep "Cusco" for Mexico.
            if (this.state.tagName === 'INPUT' && data && matchKey(data, this.state.value)) {
                fire(this.state, '');
            }
        }

        (this.labels || []).forEach(function (undo) { undo(); });
        this.labels = [];
    };

    function scan() {
        document.querySelectorAll('select[name$="country"]').forEach(function (country) {
            if (country._ubigeo) {
                return;
            }

            country._ubigeo = new Block(country);
            blocks.push(country._ubigeo);
            country.addEventListener('change', function () { country._ubigeo.update(); });
        });
    }

    function tick() {
        scan();

        blocks = blocks.filter(function (block) { return block.update(); });
    }

    function init() {
        tick();

        // Vue renders the forms (and swaps state input ↔ select) after load.
        setInterval(function () {
            if (! document.hidden) {
                tick();
            }
        }, 400);
    }

    if (document.readyState === 'complete') {
        setTimeout(init, 50);
    } else {
        window.addEventListener('load', function () { setTimeout(init, 50); });
    }
})();
