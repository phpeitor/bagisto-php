/*
 * Cerebro 3D «Entrenando modelo» (sección «¡Prepárate para algo nuevo!» del inicio).
 *
 * Fuente de public/ux/ai-brain-3d.js. Three.js dibuja un cerebro de partículas con su
 * red neuronal y un núcleo «AI»; GSAP arma la entrada y el panel de entrenamiento.
 * phpeitor-ux.js lo carga solo si hay WebGL y no está activo «reducir movimiento»;
 * si no, queda el cerebro-circuito SVG de siempre.
 *
 * Compilar (en una carpeta aparte con `npm i three gsap esbuild`):
 *   npx esbuild resources/ux/ai-brain-3d.js --bundle --minify --format=esm \
 *       --target=es2019 --outfile=public/ux/ai-brain-3d.js
 * y dejar el archivo de salida como www-data.
 */
import {
    AdditiveBlending,
    BufferAttribute,
    BufferGeometry,
    CanvasTexture,
    Color,
    CubicBezierCurve3,
    Group,
    IcosahedronGeometry,
    LineSegments,
    Mesh,
    MeshBasicMaterial,
    PerspectiveCamera,
    RingGeometry,
    Points,
    Scene,
    ShaderMaterial,
    Sprite,
    SpriteMaterial,
    Vector3,
    WebGLRenderer,
    WireframeGeometry,
} from 'three';
import { gsap } from 'gsap';

const INK = new Color('#26251E');
const ACCENT = new Color('#F54E00');
const GOLD = new Color('#FF9A3C');

/* ---------- Utilidades ---------- */
function seeded(seed) {
    return function () {
        seed |= 0; seed = seed + 0x6D2B79F5 | 0;
        let t = Math.imul(seed ^ seed >>> 15, 1 | seed);
        t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
        return ((t ^ t >>> 14) >>> 0) / 4294967296;
    };
}

function h(tag, cls, parent, text) {
    const node = document.createElement(tag);

    if (cls) node.className = cls;
    if (text != null) node.textContent = text;
    if (parent) parent.appendChild(node);

    return node;
}

// Pliegues de la corteza: suma de senos en 3D (barata y estable, sin texturas).
function gyri(x, y, z) {
    return Math.sin(x * 7.1 + Math.sin(y * 3.3) * 1.7) * 0.5
        + Math.sin(y * 8.3 + Math.sin(z * 4.1) * 1.9) * 0.3
        + Math.sin(z * 9.7 + Math.sin(x * 3.7) * 1.3) * 0.2;
}

/*
 * Un punto del cerebro visto de lado (frente a la izquierda): dos hemisferios con la
 * cisura central, base aplanada, cerebelo atrás-abajo y el tronco. `surface` = corteza.
 */
function brainPoint(rnd, surface) {
    const u = rnd() * 2 - 1;
    const a = rnd() * Math.PI * 2;
    const s = Math.sqrt(1 - u * u);
    let x = s * Math.cos(a);
    let y = u;
    let z = s * Math.sin(a);
    const pick = rnd();

    // 12 %: cerebelo; 3 %: tronco
    if (pick < 0.03) {
        const t = rnd();

        return new Vector3(0.28 + t * 0.12 + (rnd() - 0.5) * 0.1, -0.62 - t * 0.55, (rnd() - 0.5) * 0.18);
    }

    let r = surface ? 1 : Math.cbrt(rnd()) * 0.92;

    if (pick < 0.15) {
        r *= 1 + gyri(x * 2, y * 2, z * 2) * 0.05 * (surface ? 1 : 0);

        return new Vector3(0.62 + x * 0.38 * r, -0.55 + y * 0.22 * r, z * 0.5 * r);
    }

    if (surface) {
        r *= 1 + gyri(x, y, z) * 0.075;
    }

    // Hemisferios: elipsoide más largo que alto, separados por la cisura longitudinal
    x *= 1.28 * r;
    y *= 0.92 * r;
    z *= 0.92 * r;

    if (y < -0.35) y = -0.35 + (y + 0.35) * 0.45; // base aplanada
    z += Math.sign(z || 1) * 0.06;                  // cisura entre hemisferios
    if (surface && Math.abs(z) < 0.16 && y > 0.4) y -= 0.05; // surco arriba
    if (x < -0.6) y += (x + 0.6) * 0.18;           // lóbulo frontal un poco más bajo

    return new Vector3(x, y + 0.08, z);
}

// Textura redonda con halo (para núcleo, paquetes y chispas)
function glowTexture() {
    const c = document.createElement('canvas');

    c.width = c.height = 64;

    const g = c.getContext('2d');
    const grad = g.createRadialGradient(32, 32, 0, 32, 32, 32);

    grad.addColorStop(0, 'rgba(255,255,255,1)');
    grad.addColorStop(0.25, 'rgba(255,255,255,.75)');
    grad.addColorStop(1, 'rgba(255,255,255,0)');
    g.fillStyle = grad;
    g.fillRect(0, 0, 64, 64);

    return new CanvasTexture(c);
}

/* ---------- Shaders ---------- */
const POINTS_VS = /* glsl */`
    uniform float uProgress;
    uniform float uTime;
    uniform float uWave;
    uniform float uSize;
    uniform float uPixelRatio;
    uniform float uGlow;
    uniform float uBurst;
    attribute vec3 aScatter;
    attribute float aRand;
    attribute float aSurface;
    varying float vHeat;
    varying float vAlpha;

    void main() {
        // Cada partícula llega desde su posición dispersa con un pequeño retraso propio
        float p = clamp((uProgress - aRand * 0.35) / 0.65, 0.0, 1.0);
        p = 1.0 - pow(1.0 - p, 3.0);
        vec3 pos = mix(aScatter, position, p);
        pos += normalize(position + 0.0001) * sin(uTime * 1.6 + aRand * 40.0) * 0.008 * aSurface;
        // Final del entrenamiento: estallido hacia afuera que vuelve a su lugar
        pos += normalize(position + 0.0001) * uBurst * (0.25 + aRand * 0.55);

        // Onda de «época»: un anillo que sale del núcleo y enciende la corteza
        float d = length(position);
        float band = smoothstep(0.18, 0.0, abs(d - uWave));
        float twinkle = smoothstep(0.994, 1.0, sin(uTime * 0.9 + aRand * 600.0));
        float glow = uGlow * (0.55 + 0.45 * sin(uTime * 5.0 + aRand * 12.0 + position.y * 4.0));
        vHeat = max(max(band, twinkle * 0.8), glow * mix(0.6, 1.0, aSurface));
        vAlpha = mix(0.0, mix(0.38, 0.72, aSurface), p);

        vec4 mv = modelViewMatrix * vec4(pos, 1.0);
        gl_Position = projectionMatrix * mv;
        gl_PointSize = uSize * uPixelRatio * (1.0 + vHeat * 1.3) * (0.55 + aSurface * 0.45) / -mv.z;
    }
`;

const POINTS_FS = /* glsl */`
    uniform vec3 uInk;
    uniform vec3 uAccent;
    varying float vHeat;
    varying float vAlpha;

    void main() {
        float r = length(gl_PointCoord - 0.5);
        if (r > 0.5) discard;
        float edge = smoothstep(0.5, 0.28, r);
        gl_FragColor = vec4(mix(uInk, uAccent, vHeat), edge * clamp(vAlpha + vHeat * 0.4, 0.0, 1.0));
    }
`;

const LINES_VS = /* glsl */`
    attribute float aHeat;
    varying float vHeat;

    void main() {
        vHeat = aHeat;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`;

const LINES_FS = /* glsl */`
    uniform vec3 uInk;
    uniform vec3 uAccent;
    uniform float uOpacity;
    varying float vHeat;

    void main() {
        gl_FragColor = vec4(mix(uInk, uAccent, vHeat), (0.09 + vHeat * 0.85) * uOpacity);
    }
`;

/* ---------- Montaje ---------- */
export default function mount(box) {
    if (box.dataset.ux3d) return;

    const canvas = document.createElement('canvas');
    let renderer;

    try {
        renderer = new WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch (e) {
        return false;
    }

    box.dataset.ux3d = '1';

    const en = /^en/i.test(document.documentElement.lang || '');
    const T = en
        ? { epoch: 'Epoch', loss: 'loss', acc: 'accuracy', ready: 'Model ready', deployed: 'deployed' }
        : { epoch: 'Época', loss: 'pérdida', acc: 'precisión', ready: 'Modelo listo', deployed: 'desplegado' };
    const inputs = (box.dataset.inputs || 'WhatsApp,CRM,Ventas,Reportes').split(',').slice(0, 5).map((s) => s.trim());
    const output = box.dataset.output || 'Agente IA';
    const status = box.dataset.status || (en ? 'Training model' : 'Entrenando modelo');
    const small = box.clientWidth < 480;
    const rnd = seeded(7);

    /* ---- Capa HTML: panel, entradas y salida ---- */
    const stage = h('div', 'ux-ai3d', box);

    stage.setAttribute('aria-hidden', 'true');
    stage.appendChild(canvas);

    const hud = h('div', 'ux-ai3d__hud', stage);
    const hudTop = h('div', 'ux-ai3d__status', hud);

    h('span', 'ux-ai3d__live', hudTop);
    h('span', '', hudTop, status + ' · ');

    const pctEl = h('b', 'ux-ai3d__pct', hudTop, '0%');
    const bar = h('div', 'ux-ai3d__bar', hud);
    const barFill = h('i', '', bar);
    const meta = h('div', 'ux-ai3d__meta', hud);
    const epochEl = h('span', '', meta, T.epoch + ' 1');
    const lossEl = h('span', '', meta, T.loss + ' 2.31');
    const spark = document.createElementNS('http://www.w3.org/2000/svg', 'svg');

    spark.setAttribute('viewBox', '0 0 120 28');
    spark.setAttribute('class', 'ux-ai3d__spark');

    const sparkLine = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');

    spark.appendChild(sparkLine);
    hud.appendChild(spark);

    const inWrap = h('div', 'ux-ai3d__inputs', stage);
    const chips = inputs.map((label) => {
        const c = h('div', 'ux-ai3d__chip', inWrap);

        h('i', 'ux-ai3d__led', c);
        h('span', '', c, label);

        return c;
    });
    const outChip = h('div', 'ux-ai3d__chip ux-ai3d__chip--out', stage);

    h('i', 'ux-ai3d__check', outChip);
    h('span', '', outChip, output);

    const deployedEl = h('small', 'ux-ai3d__deployed', outChip, T.deployed);

    const accEl = h('div', 'ux-ai3d__acc', stage, T.acc + ' 0%');

    h('div', 'ux-ai3d__ready', hud, '✓ ' + T.ready);

    /* ---- Escena ---- */
    const scene = new Scene();
    const camera = new PerspectiveCamera(32, 1, 0.1, 50);

    camera.position.set(0, 0, 6.2);
    renderer.setClearColor(0x000000, 0);

    const pivot = new Group();   // inclinación por el mouse
    const brain = new Group();   // giro lento

    pivot.add(brain);
    scene.add(pivot);

    // Partículas del cerebro: corteza densa + volumen tenue
    const N = small ? 1700 : 3000;
    const pos = new Float32Array(N * 3);
    const scatter = new Float32Array(N * 3);
    const rand = new Float32Array(N);
    const surf = new Float32Array(N);

    for (let i = 0; i < N; i++) {
        const isSurface = rnd() < 0.78;
        const p = brainPoint(rnd, isSurface);
        const s = new Vector3(rnd() - 0.5, rnd() - 0.5, rnd() - 0.5).normalize().multiplyScalar(2.2 + rnd() * 2.6);

        pos.set([p.x, p.y, p.z], i * 3);
        scatter.set([s.x, s.y, s.z], i * 3);
        rand[i] = rnd();
        surf[i] = isSurface ? 1 : 0;
    }

    const pGeo = new BufferGeometry();

    pGeo.setAttribute('position', new BufferAttribute(pos, 3));
    pGeo.setAttribute('aScatter', new BufferAttribute(scatter, 3));
    pGeo.setAttribute('aRand', new BufferAttribute(rand, 1));
    pGeo.setAttribute('aSurface', new BufferAttribute(surf, 1));

    const pMat = new ShaderMaterial({
        vertexShader: POINTS_VS,
        fragmentShader: POINTS_FS,
        transparent: true,
        depthWrite: false,
        uniforms: {
            uProgress: { value: 0 },
            uTime: { value: 0 },
            uWave: { value: -1 },
            uSize: { value: small ? 13 : 15 },
            uPixelRatio: { value: 1 },
            uGlow: { value: 0 },
            uBurst: { value: 0 },
            uInk: { value: INK },
            uAccent: { value: ACCENT },
        },
    });

    brain.add(new Points(pGeo, pMat));

    // Red neuronal interior: neuronas unidas con sus vecinas más cercanas
    const neurons = [];

    while (neurons.length < (small ? 70 : 110)) {
        const p = brainPoint(rnd, false).multiplyScalar(0.92);

        if (p.y > -0.5) neurons.push(p);
    }

    const edges = [];
    const adj = neurons.map(() => []);

    neurons.forEach((a, i) => {
        neurons
            .map((b, j) => ({ j, d: a.distanceTo(b) }))
            .filter((o) => o.j !== i && o.d < 0.62)
            .sort((x, y) => x.d - y.d)
            .slice(0, 3)
            .forEach((o) => {
                if (! edges.some((e) => (e[0] === o.j && e[1] === i))) {
                    adj[i].push(edges.length);
                    adj[o.j].push(edges.length);
                    edges.push([i, o.j]);
                }
            });
    });

    const lPos = new Float32Array(edges.length * 6);
    const lHeat = new Float32Array(edges.length * 2);

    edges.forEach((e, k) => {
        lPos.set([neurons[e[0]].x, neurons[e[0]].y, neurons[e[0]].z, neurons[e[1]].x, neurons[e[1]].y, neurons[e[1]].z], k * 6);
    });

    const lGeo = new BufferGeometry();

    lGeo.setAttribute('position', new BufferAttribute(lPos, 3));
    lGeo.setAttribute('aHeat', new BufferAttribute(lHeat, 1));

    const lMat = new ShaderMaterial({
        vertexShader: LINES_VS,
        fragmentShader: LINES_FS,
        transparent: true,
        depthWrite: false,
        uniforms: { uInk: { value: INK }, uAccent: { value: ACCENT }, uOpacity: { value: 0 } },
    });

    brain.add(new LineSegments(lGeo, lMat));

    // Núcleo «AI»: icosaedro de alambre + corazón brillante + halo
    const core = new Group();
    const coreWire = new LineSegments(
        new WireframeGeometry(new IcosahedronGeometry(0.2, 1)),
        new MeshBasicMaterial({ color: ACCENT, transparent: true, opacity: 0.85 }),
    );
    const coreHeart = new Mesh(new IcosahedronGeometry(0.085, 2), new MeshBasicMaterial({ color: ACCENT }));
    const tex = glowTexture();
    const halo = new Sprite(new SpriteMaterial({ map: tex, color: ACCENT, transparent: true, opacity: 0.55, depthWrite: false }));

    halo.scale.setScalar(0.9);
    core.add(coreWire, coreHeart, halo);
    core.scale.setScalar(0.001);
    brain.add(core);

    // Pulsos que recorren la red (sprites aditivos reciclados)
    const pulseMat = new SpriteMaterial({ map: tex, color: GOLD, transparent: true, blending: AdditiveBlending, depthWrite: false });
    const pool = [];

    function sprite(scale, mat) {
        let s = pool.pop();

        if (! s) {
            s = new Sprite(mat || pulseMat);
        }

        s.material = mat || pulseMat;
        s.scale.setScalar(scale);
        s.visible = true;

        return s;
    }

    function release(s) {
        s.visible = false;
        s.parent && s.parent.remove(s);
        pool.push(s);
    }

    const heat = new Float32Array(edges.length);

    // Un impulso salta de neurona en neurona `hops` veces, encendiendo cada conexión
    function spike(from, hops, done) {
        const list = adj[from];

        if (! hops || ! list.length) {
            done && done(from);

            return;
        }

        const k = list[Math.floor(Math.random() * list.length)];
        const to = edges[k][0] === from ? edges[k][1] : edges[k][0];
        const s = sprite(0.11);
        const a = neurons[from];
        const b = neurons[to];
        const o = { t: 0 };

        brain.add(s);
        s.position.copy(a);
        gsap.to(o, {
            t: 1,
            duration: 0.32 + a.distanceTo(b) * 0.4,
            ease: 'sine.inOut',
            onUpdate() {
                s.position.lerpVectors(a, b, o.t);
                heat[k] = Math.max(heat[k], 1 - Math.abs(o.t - 0.5));
            },
            onComplete() {
                heat[k] = 1;
                release(s);
                spike(to, hops - 1, done);
            },
        });
    }

    // Neurona más cercana al núcleo (por ahí entra/sale todo lo que pasa por el centro)
    function nearest(p) {
        let best = 0;
        let bd = Infinity;

        neurons.forEach((n, i) => {
            const d = n.distanceToSquared(p);

            if (d < bd) { bd = d; best = i; }
        });

        return best;
    }

    const coreNeuron = nearest(new Vector3());

    /* ---- Paquetes de datos: de la entrada (HTML) al cerebro en 3D ---- */
    const tmp = new Vector3();

    // Punto del mundo (plano z = 0) bajo una posición de pantalla dentro del lienzo
    function screenToWorld(x, y) {
        const w = canvas.clientWidth || 1;
        const hgt = canvas.clientHeight || 1;

        tmp.set((x / w) * 2 - 1, -(y / hgt) * 2 + 1, 0.5).unproject(camera);
        tmp.sub(camera.position).normalize();

        return camera.position.clone().add(tmp.multiplyScalar(-camera.position.z / tmp.z));
    }

    function anchorOf(el, side) {
        const r = el.getBoundingClientRect();
        const c = canvas.getBoundingClientRect();
        const x = (side === 'right' ? r.right : r.left + r.width / 2) - c.left;
        const y = (side === 'top' ? r.top : r.top + r.height / 2) - c.top;

        return screenToWorld(x, y);
    }

    const trailMat = new SpriteMaterial({ map: tex, color: ACCENT, transparent: true, depthWrite: false });

    // Un paquete con estela viaja por una curva Bézier en coordenadas de escena
    function packet(from, to, dur, done, color) {
        const mid = from.clone().lerp(to, 0.5);
        const curve = new CubicBezierCurve3(
            from,
            from.clone().add(new Vector3((to.x - from.x) * 0.45, 0.35 * (Math.random() - 0.2), 0.3)),
            mid.clone().add(new Vector3(0, (Math.random() - 0.5) * 0.5, 0.4)),
            to,
        );
        const trail = [];

        for (let i = 0; i < 7; i++) {
            const s = sprite(0.16 - i * 0.017, i ? trailMat : (color || pulseMat));

            s.material.opacity = 1;
            scene.add(s);
            trail.push(s);
        }

        const o = { t: 0 };

        gsap.to(o, {
            t: 1,
            duration: dur,
            ease: 'power2.inOut',
            onUpdate() {
                trail.forEach((s, i) => {
                    curve.getPoint(Math.max(0, o.t - i * 0.03), s.position);
                });
            },
            onComplete() {
                trail.forEach(release);
                done && done();
            },
        });
    }

    let pumping = 0;

    function corePulse(strength) {
        gsap.fromTo(core.scale, { x: 1 + 0.35 * strength, y: 1 + 0.35 * strength, z: 1 + 0.35 * strength },
            { x: 1, y: 1, z: 1, duration: 0.7, ease: 'elastic.out(1, .45)', overwrite: 'auto' });
        gsap.fromTo(halo.material, { opacity: 0.95 }, { opacity: 0.55, duration: 0.9, ease: 'power2.out', overwrite: 'auto' });
        pumping = 1;
    }

    // Entrada → cerebro → impulso que llega al núcleo
    function feed(i) {
        const chip = chips[i];

        if (! chip || ! visible || celebrating) return;

        chip.classList.add('is-hot');
        setTimeout(() => chip.classList.remove('is-hot'), 500);

        brain.updateMatrixWorld();

        const start = anchorOf(chip, 'right');
        const n = Math.floor(Math.random() * neurons.length);
        const target = neurons[n].clone().applyMatrix4(brain.matrixWorld);

        packet(start, target, 0.9, () => {
            spike(n, 2 + Math.floor(Math.random() * 2), () => {
                corePulse(0.5);
                spike(coreNeuron, 2, null);
            });
        });
    }

    // Núcleo → «Agente IA» cuando se cierra una época
    function emit() {
        brain.updateMatrixWorld();

        const from = new Vector3().applyMatrix4(core.matrixWorld);
        const to = anchorOf(outChip, 'top');

        [0, 0.12, 0.24].forEach((d) => {
            setTimeout(() => packet(from, to, 0.85, d === 0.24 ? () => {
                outChip.classList.add('is-hot');
                setTimeout(() => outChip.classList.remove('is-hot'), 650);
            } : null), d * 1000);
        });
    }

    chips.forEach((c, i) => c.addEventListener('pointerenter', () => feed(i)));

    /* ---- Entrenamiento: épocas, pérdida y precisión ---- */
    const EPOCHS = Math.max(2, parseInt(box.dataset.epochs, 10) || 50);
    const train = { epoch: 0, pct: 0, loss: 2.31, acc: 0 };
    const losses = [];

    function drawSpark() {
        const max = 2.4;
        const pts = losses.map((l, i) => (i * 120 / (EPOCHS - 1)).toFixed(1) + ',' + (2 + (1 - l / max) * 24).toFixed(1));

        sparkLine.setAttribute('points', pts.join(' '));
    }

    function renderHud() {
        pctEl.textContent = Math.round(train.pct) + '%';
        barFill.style.transform = 'scaleX(' + (train.pct / 100).toFixed(3) + ')';
        epochEl.textContent = T.epoch + ' ' + Math.max(1, Math.round(train.epoch)) + '/' + EPOCHS;
        lossEl.textContent = T.loss + ' ' + train.loss.toFixed(3);
        accEl.textContent = T.acc + ' ' + train.acc.toFixed(1) + '%';
    }

    function epoch() {
        if (! running || celebrating) return;

        const e = losses.length + 1;
        // Curva de pérdida que baja con algo de ruido, y precisión que sube hasta ~97 %
        // (proporcional al total de épocas, así siempre cierra en ~97 %)
        const f = e / EPOCHS;
        const loss = 0.06 + 2.25 * Math.exp(-f * 5.5) + (Math.random() - 0.5) * 0.04;
        const acc = e >= EPOCHS ? 97.2 + Math.random() * 0.6 : Math.min(97.8, 100 * (1 - Math.exp(-f * 5)) - Math.random() * 1.2);

        losses.push(Math.max(0.04, loss));
        drawSpark();

        gsap.to(train, {
            epoch: e,
            pct: (e / EPOCHS) * 100,
            loss: Math.max(0.04, loss),
            acc: Math.max(0, acc),
            duration: 0.9,
            ease: 'power2.out',
            onUpdate: renderHud,
        });

        // Onda por la corteza + flujo de salida
        gsap.fromTo(pMat.uniforms.uWave, { value: 0 }, { value: 1.9, duration: 1.4, ease: 'power1.out' });
        corePulse(1);
        emit();

        if (e >= EPOCHS) {
            celebrate();

            return;
        }

        schedule();
    }

    /* ---- 100 %: el modelo «se gradúa» ----
     * 1) la red se enciende en cascada desde el núcleo y la corteza brilla;
     * 2) dos aros de onda expansiva, giro completo con latido y chispas;
     * 3) «Modelo listo» + «Agente IA ✓ desplegado»;
     * 4) el cerebro se deshace en partículas y se vuelve a armar (nuevo ciclo).
     * Es una línea de tiempo de GSAP: termina aunque se salga de la pantalla a la mitad. */
    let celebrating = false;
    const rings = [0, 1].map(() => {
        const m = new Mesh(new RingGeometry(0.92, 1, 64), new MeshBasicMaterial({ color: ACCENT, transparent: true, opacity: 0, depthWrite: false }));

        m.visible = false;
        pivot.add(m); // en el pivote: mira siempre a la cámara aunque el cerebro gire

        return m;
    });
    const sparkMats = [];

    function sparks(n) {
        brain.updateMatrixWorld();

        const origin = new Vector3().applyMatrix4(core.matrixWorld);

        for (let i = 0; i < n; i++) {
            const mat = sparkMats[i] || (sparkMats[i] = new SpriteMaterial({ map: tex, color: i % 3 ? ACCENT : GOLD, transparent: true, blending: AdditiveBlending, depthWrite: false }));
            const s = sprite(0.07 + Math.random() * 0.08, mat);
            const dir = new Vector3(Math.random() - 0.5, Math.random() - 0.3, Math.random() - 0.5).normalize();
            const dist = 1.1 + Math.random() * 1.3;

            mat.opacity = 1;
            s.position.copy(origin);
            scene.add(s);
            gsap.to(s.position, { x: origin.x + dir.x * dist, y: origin.y + dir.y * dist - 0.35, z: origin.z + dir.z * dist, duration: 1.3 + Math.random() * 0.6, ease: 'power3.out' });
            gsap.to(mat, { opacity: 0, duration: 1.5, delay: 0.4, ease: 'power1.in', onComplete: () => release(s) });
        }
    }

    function celebrate() {
        celebrating = true;

        const u = pMat.uniforms;
        const order = neurons.map((n, i) => i).sort((a, b) => neurons[a].length() - neurons[b].length());
        const tl = gsap.timeline({
            onComplete() {
                celebrating = false;
                losses.length = 0;
                gsap.set(train, { epoch: 0, pct: 0, loss: 2.31, acc: 0 });
                renderHud();
                drawSpark();

                if (running) {
                    feedLoop();
                    schedule();
                }
            },
        });

        // 1) Cascada por la red (cada neurona enciende sus conexiones) + brillo de la corteza
        tl.add(() => {
            order.forEach((ni, rank) => {
                setTimeout(() => adj[ni].forEach((k) => { heat[k] = 1; }), rank * 9);
            });
        }, 0.3)
            .to(u.uGlow, { value: 1, duration: 0.9, ease: 'power2.out' }, 0.3)

        // 2) Onda expansiva, latido, giro y chispas
            .add(() => {
                corePulse(1.6);
                sparks(small ? 22 : 40);
                rings.forEach((r, i) => {
                    r.visible = true;
                    gsap.fromTo(r.scale, { x: 0.15, y: 0.15, z: 0.15 }, { x: 2, y: 2, z: 2, duration: 1.4, delay: i * 0.22, ease: 'power2.out' });
                    gsap.fromTo(r.material, { opacity: 0.75 }, { opacity: 0, duration: 1.4, delay: i * 0.22, ease: 'power1.in', onComplete: () => { r.visible = false; } });
                });
            }, 1.1)
            .to(u.uBurst, { value: 0.32, duration: 0.35, ease: 'power3.out' }, 1.1)
            .to(u.uBurst, { value: 0, duration: 1.1, ease: 'elastic.out(1, .4)' }, 1.45)
            .to(brain.rotation, { y: '+=' + Math.PI * 2, duration: 1.8, ease: 'power3.inOut' }, 1.1)

        // 3) Modelo listo y agente desplegado
            .add(() => { stage.classList.add('is-done'); outChip.classList.add('is-deployed'); }, 1.3)
            .fromTo(outChip.querySelector('.ux-ai3d__check'), { scale: 0, rotation: -90 }, { scale: 1, rotation: 0, duration: 0.6, ease: 'back.out(3)' }, 1.4)
            .fromTo(deployedEl, { autoAlpha: 0, y: 4 }, { autoAlpha: 1, y: 0, duration: 0.4 }, 1.55)
            .to(u.uGlow, { value: 0, duration: 1.2, ease: 'power1.inOut' }, 2.6)

        // 4) Se deshace y vuelve a armarse para el siguiente entrenamiento
            .add(() => { stage.classList.remove('is-done'); outChip.classList.remove('is-deployed'); }, 4.6)
            .to(deployedEl, { autoAlpha: 0, duration: 0.3 }, 4.6)
            .to(lMat.uniforms.uOpacity, { value: 0, duration: 0.6 }, 4.6)
            .to(core.scale, { x: 0.001, y: 0.001, z: 0.001, duration: 0.6, ease: 'back.in(2)', overwrite: 'auto' }, 4.6)
            .to(u.uProgress, { value: 0, duration: 1.3, ease: 'power2.in' }, 4.7)
            .to(u.uProgress, { value: 1, duration: 2, ease: 'power2.inOut' }, 6.1)
            .to(lMat.uniforms.uOpacity, { value: 1, duration: 1 }, 7.2)
            .to(core.scale, { x: 1, y: 1, z: 1, duration: 0.9, ease: 'back.out(2.2)' }, 7.4);
    }

    const timers = [];

    function schedule() {
        if (timers.length > 40) timers.splice(0, 20); // the oldest already fired
        timers.push(setTimeout(epoch, 2600));
    }

    function feedLoop() {
        if (! running) return;

        feed(Math.floor(Math.random() * chips.length));
        timers.push(setTimeout(feedLoop, 650 + Math.random() * 600));
    }

    /* ---- Interacción: inclinación con el mouse ---- */
    const tiltX = gsap.quickTo(pivot.rotation, 'x', { duration: 0.9, ease: 'power3.out' });
    const tiltY = gsap.quickTo(pivot.rotation, 'y', { duration: 0.9, ease: 'power3.out' });

    box.addEventListener('pointermove', (ev) => {
        const r = box.getBoundingClientRect();

        tiltY(((ev.clientX - r.left) / r.width - 0.5) * 0.7);
        tiltX(((ev.clientY - r.top) / r.height - 0.5) * 0.45);
    });
    box.addEventListener('pointerleave', () => { tiltX(0); tiltY(0); });

    /* ---- Tamaño ---- */
    function layout() {
        const w = box.clientWidth;
        const hh = box.clientHeight;

        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(w, hh, false);
        pMat.uniforms.uPixelRatio.value = renderer.getPixelRatio() * (w / 632);
        camera.aspect = w / hh;
        camera.updateProjectionMatrix();
        camera.updateMatrixWorld();

        // El cerebro a la derecha de las entradas, un poco por encima del centro
        const at = screenToWorld(w * 0.645, hh * 0.47);

        pivot.position.set(at.x, at.y, 0);
        pivot.scale.setScalar(w < 480 ? 0.78 : 0.86);
    }

    new ResizeObserver(layout).observe(box);
    layout();

    /* ---- Bucle ---- */
    let running = false;
    let visible = false;
    let started = false;
    let last = performance.now();

    function frame(now) {
        if (! running) return;

        const dt = Math.min((now - last) / 1000, 0.05);

        last = now;
        pMat.uniforms.uTime.value += dt;
        brain.rotation.y += dt * 0.18;
        brain.rotation.x = Math.sin(pMat.uniforms.uTime.value * 0.3) * 0.06;
        coreWire.rotation.x += dt * 0.6;
        coreWire.rotation.y += dt * 0.9;
        pumping = Math.max(0, pumping - dt * 1.5);
        coreHeart.scale.setScalar(1 + Math.sin(pMat.uniforms.uTime.value * 7) * 0.06 + pumping * 0.25);

        for (let k = 0; k < heat.length; k++) {
            heat[k] = Math.max(0, heat[k] - dt * 1.1);
            lHeat[k * 2] = lHeat[k * 2 + 1] = heat[k];
        }

        lGeo.attributes.aHeat.needsUpdate = true;
        renderer.render(scene, camera);
        requestAnimationFrame(frame);
    }

    // Entrada: las partículas se juntan, aparecen la red y el núcleo, entran los chips
    function intro() {
        started = true;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        tl.to(pMat.uniforms.uProgress, { value: 1, duration: 2.4, ease: 'power2.inOut' }, 0)
            .from(brain.rotation, { y: -1.6, duration: 2.6, ease: 'power2.out' }, 0)
            .to(lMat.uniforms.uOpacity, { value: 1, duration: 1.2 }, 1.3)
            .to(core.scale, { x: 1, y: 1, z: 1, duration: 1, ease: 'back.out(2.2)' }, 1.6)
            .from(chips, { x: -28, autoAlpha: 0, duration: 0.7, stagger: 0.09 }, 0.5)
            .from(hud, { y: -10, autoAlpha: 0, duration: 0.7 }, 0.3)
            .from([outChip, accEl], { y: 16, autoAlpha: 0, duration: 0.7, stagger: 0.08 }, 1.9)
            .add(() => { corePulse(1); feedLoop(); schedule(); }, 2.3);
    }

    function sync() {
        const should = visible && ! document.hidden;

        if (should && ! running) {
            running = true;
            last = performance.now();
            requestAnimationFrame(frame);

            if (! started) {
                intro();
            } else {
                feedLoop();
                schedule();
            }

        } else if (! should && running) {
            running = false;
            timers.splice(0).forEach(clearTimeout);
        }
    }

    document.addEventListener('visibilitychange', sync);
    new IntersectionObserver((entries) => {
        visible = entries[0].isIntersecting;
        sync();
    }, { threshold: 0.15 }).observe(box);

    renderHud();
    drawSpark();

    // Fundido desde el SVG (si estaba dibujado) a la escena 3D
    const svg = box.querySelector(':scope > svg');

    if (box._uxSvgStop) box._uxSvgStop();

    gsap.fromTo(stage, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.6, ease: 'power1.out' });

    if (svg) gsap.to(svg, { autoAlpha: 0, duration: 0.4, onComplete: () => svg.remove() });

    return true;
}
