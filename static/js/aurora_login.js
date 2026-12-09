(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const $ = (id) => document.getElementById(id);
  const bgCanvas = $('aurora-bg-canvas');
  const fxCanvas = $('aurora-fx-canvas');
  const card = $('aurora-card');
  const form = $('aurora-login-form') || $('aurora-register-form');
  if (!bgCanvas || !fxCanvas || !card || !form) return;

  const mode = form.dataset.auroraMode || (form.id === 'aurora-register-form' ? 'register' : 'login');
  const fxCtx = fxCanvas.getContext('2d');

  // Login fields
  const loginInput = $('login_id');
  const passInput = $('pass');
  const loginErr = $('login-err');
  const passErr = $('pass-err');

  // Register fields
  const regUserInput = $('reg_username');
  const regEmailInput = $('reg_email');
  const regPassInput = $('reg_password');
  const regConfirmInput = $('reg_confirm_password');
  const regUserErr = $('username-err');
  const regEmailErr = $('email-err');
  const regPassErr = $('password-err');
  const regConfirmErr = $('confirm-err');

  const formAlert = $('aurora-form-alert');
  const formAlertText = $('aurora-form-alert-text');
  const togglePassBtn = $('aurora-toggle-pass');
  const eyeButtons = form.querySelectorAll('.aurora-eye-btn[data-toggle-target]');
  const submitBtn = $('aurora-submit-btn');
  const submitLabel = $('aurora-submit-label');
  const welcomeEl = $('aurora-welcome');
  const statusText = $('aurora-status-text');
  const welcomeTitle = $('aurora-welcome-title');
  const welcomeSub = $('aurora-welcome-sub');
  const soundToggle = $('aurora-sound-toggle');
  const vig = $('aurora-vig');

  const idleSubmitText = mode === 'register' ? 'Kayıt Ol' : 'Giriş Yap';
  const loadingSubmitText = mode === 'register' ? 'Kayıt Oluşturuluyor...' : 'Doğrulanıyor...';

  const fx = {
    storm: 0,
    flood: 0,
    starStreak: 0,
    mouseX: 0,
    mouseY: 0,
    targetMouseX: 0,
    targetMouseY: 0
  };

  const MAX_PULSES = 8;
  const pulses = Array.from({ length: MAX_PULSES }, () => ({
    x: 0.5,
    age: 10.0,
    strength: 0.0
  }));
  let pulseCursor = 0;

  function triggerSkyPulse(normX) {
    const slot = pulses[pulseCursor];
    slot.x = Math.min(0.92, Math.max(0.08, normX));
    slot.age = 0.0;
    slot.strength = 1.0;
    pulseCursor = (pulseCursor + 1) % MAX_PULSES;
  }

  // ---------------------------------------------------------------------------
  // Web Audio API Synthesizer (sfx)
  // ---------------------------------------------------------------------------
  const sfx = (() => {
    let ctx = null;
    let muted = false;

    function ensureCtx() {
      if (muted) return null;
      if (!ctx) {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return null;
        ctx = new AudioCtx();
      }
      if (ctx.state === 'suspended') {
        ctx.resume().catch(() => {});
      }
      return ctx;
    }

    function play(kind) {
      const ac = ensureCtx();
      if (!ac) return;
      const now = ac.currentTime;

      if (kind === 'key') {
        const osc = ac.createOscillator();
        const gain = ac.createGain();
        const notes = [659.25, 739.99, 880, 987.77, 1174.66];
        osc.type = 'sine';
        osc.frequency.setValueAtTime(
          notes[Math.floor(Math.random() * notes.length)] * (0.98 + Math.random() * 0.04),
          now
        );
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(0.024, now + 0.012);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.14);
        osc.connect(gain);
        gain.connect(ac.destination);
        osc.start(now);
        osc.stop(now + 0.15);
      } else if (kind === 'buzz') {
        const osc1 = ac.createOscillator();
        const osc2 = ac.createOscillator();
        const filter = ac.createBiquadFilter();
        const gain = ac.createGain();

        osc1.type = 'sawtooth';
        osc2.type = 'triangle';
        osc1.frequency.setValueAtTime(92, now);
        osc1.frequency.exponentialRampToValueAtTime(54, now + 0.36);
        osc2.frequency.setValueAtTime(97, now);
        osc2.frequency.exponentialRampToValueAtTime(58, now + 0.36);

        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(560, now);
        filter.frequency.exponentialRampToValueAtTime(160, now + 0.36);

        gain.gain.setValueAtTime(0.001, now);
        gain.gain.exponentialRampToValueAtTime(0.11, now + 0.025);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.42);

        osc1.connect(filter);
        osc2.connect(filter);
        filter.connect(gain);
        gain.connect(ac.destination);

        osc1.start(now);
        osc2.start(now);
        osc1.stop(now + 0.44);
        osc2.stop(now + 0.44);
      } else if (kind === 'flood') {
        const chord = [261.63, 329.63, 392.0, 493.88, 587.33];
        chord.forEach((freq, i) => {
          const osc = ac.createOscillator();
          const gain = ac.createGain();
          const start = now + i * 0.065;
          osc.type = i % 2 === 0 ? 'sine' : 'triangle';
          osc.frequency.setValueAtTime(freq, start);
          gain.gain.setValueAtTime(0.0001, start);
          gain.gain.exponentialRampToValueAtTime(0.045, start + 0.22);
          gain.gain.exponentialRampToValueAtTime(0.0001, start + 1.9);
          osc.connect(gain);
          gain.connect(ac.destination);
          osc.start(start);
          osc.stop(start + 1.95);
        });
      }
    }

    function setMuted(next) {
      muted = next;
      if (soundToggle) {
        soundToggle.classList.toggle('is-muted', muted);
        soundToggle.setAttribute('aria-pressed', String(!muted));
      }
    }

    return { play, isMuted: () => muted, setMuted };
  })();

  if (soundToggle) {
    soundToggle.addEventListener('click', () => {
      sfx.setMuted(!sfx.isMuted());
    });
  }

  // ---------------------------------------------------------------------------
  // 2D Additive Particle Engine (#aurora-fx-canvas)
  // ---------------------------------------------------------------------------
  const particles = [];
  let fxW = window.innerWidth;
  let fxH = window.innerHeight;
  let fxDpr = Math.min(window.devicePixelRatio || 1, 2);

  function resizeFxCanvas() {
    fxW = window.innerWidth;
    fxH = window.innerHeight;
    fxDpr = Math.min(window.devicePixelRatio || 1, 2);
    fxCanvas.width = Math.floor(fxW * fxDpr);
    fxCanvas.height = Math.floor(fxH * fxDpr);
    fxCtx.setTransform(fxDpr, 0, 0, fxDpr, 0, 0);
  }

  const CYBER_AURORA_COLORS = [
    '34, 211, 238',
    '59, 130, 246',
    '2, 132, 199',
    '168, 85, 247',
    '244, 63, 94'
  ];

  const FLOOD_COLORS = [
    '34, 211, 238',
    '59, 130, 246',
    '168, 85, 247',
    '16, 185, 129'
  ];

  const RED_STORM_COLORS = [
    '220, 38, 38',
    '239, 68, 68',
    '251, 146, 60',
    '251, 191, 36'
  ];

  function pickColor(palette) {
    return palette[Math.floor(Math.random() * palette.length)];
  }

  function spawnKeySpark(inputEl) {
    if (reduceMotion || !inputEl) return;
    const rect = inputEl.getBoundingClientRect();
    const baseX = rect.left + Math.min(rect.width - 28, 42 + inputEl.value.length * 7.2);
    const baseY = rect.top + rect.height * 0.5;
    for (let i = 0; i < 5; i++) {
      particles.push({
        mode: 'free',
        x: baseX + (Math.random() - 0.5) * 14,
        y: baseY + (Math.random() - 0.5) * 8,
        vx: (Math.random() - 0.5) * 32,
        vy: -45 - Math.random() * 85,
        size: 1.8 + Math.random() * 2.6,
        alpha: 0.9,
        life: 0,
        maxLife: 0.55 + Math.random() * 0.45,
        drag: 0.97,
        gravity: -18,
        rgb: pickColor(CYBER_AURORA_COLORS)
      });
    }
  }

  function burst(cx, cy, isStorm = false) {
    const count = reduceMotion ? 16 : 95;
    const palette = isStorm ? RED_STORM_COLORS : FLOOD_COLORS;
    for (let i = 0; i < count; i++) {
      const angle = Math.random() * Math.PI * 2;
      const speed = (isStorm ? 95 : 70) + Math.random() * (isStorm ? 320 : 260);
      particles.push({
        mode: 'free',
        x: cx + (Math.random() - 0.5) * 26,
        y: cy + (Math.random() - 0.5) * 18,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed - (isStorm ? 25 : 55),
        size: 1.8 + Math.random() * 3.8,
        alpha: 1,
        life: 0,
        maxLife: 0.65 + Math.random() * 0.75,
        drag: 0.94,
        gravity: isStorm ? 140 : 40,
        rgb: pickColor(palette)
      });
    }
  }

  function coalesceToCard() {
    const rect = card.getBoundingClientRect();
    const cw = rect.width || 420;
    const ch = rect.height || 430;
    const left = rect.left || (fxW - cw) * 0.5;
    const top = rect.top || (fxH - ch) * 0.5;

    if (reduceMotion || typeof gsap === 'undefined') {
      card.style.opacity = '1';
      card.style.transform = 'scale(1)';
      card.style.filter = 'none';
      return;
    }

    gsap.killTweensOf(card);
    gsap.set(card, { opacity: 0, scale: 0.93, x: 0, filter: 'blur(8px)' });

    const count = 260;
    for (let i = 0; i < count; i++) {
      let tx, ty;
      if (Math.random() < 0.62) {
        const side = Math.floor(Math.random() * 4);
        if (side === 0) {
          tx = left + Math.random() * cw;
          ty = top + (Math.random() - 0.5) * 14;
        } else if (side === 1) {
          tx = left + cw + (Math.random() - 0.5) * 14;
          ty = top + Math.random() * ch;
        } else if (side === 2) {
          tx = left + Math.random() * cw;
          ty = top + ch + (Math.random() - 0.5) * 14;
        } else {
          tx = left + (Math.random() - 0.5) * 14;
          ty = top + Math.random() * ch;
        }
      } else {
        tx = left + Math.random() * cw;
        ty = top + Math.random() * ch;
      }

      const sx = fxW * (0.1 + Math.random() * 0.8);
      const sy = fxH * (0.06 + Math.random() * 0.65);
      const angle = Math.atan2(sy - (top + ch * 0.5), sx - (left + cw * 0.5));

      particles.push({
        mode: 'attract',
        x: sx + Math.cos(angle) * 60,
        y: sy + Math.sin(angle) * 40,
        sx,
        sy,
        tx,
        ty,
        swirl: (Math.random() - 0.5) * 120,
        size: 1.6 + Math.random() * 3.2,
        life: -Math.random() * 0.22,
        maxLife: 0.88 + Math.random() * 0.42,
        rgb: pickColor(CYBER_AURORA_COLORS)
      });
    }

    gsap.to(card, {
      opacity: 1,
      scale: 1,
      filter: 'blur(0px)',
      duration: 0.85,
      delay: 0.35,
      ease: 'power3.out'
    });
  }

  function dissolveCard() {
    if (reduceMotion) return;
    const rect = card.getBoundingClientRect();
    const count = 400;
    for (let i = 0; i < count; i++) {
      const px = rect.left + Math.random() * rect.width;
      const py = rect.top + Math.random() * rect.height;
      const dx = px - (rect.left + rect.width * 0.5);
      const dy = py - (rect.top + rect.height * 0.5);
      const dist = Math.hypot(dx, dy) || 1;
      const radialSpeed = 55 + Math.random() * 210;
      particles.push({
        mode: 'free',
        x: px,
        y: py,
        vx: (dx / dist) * radialSpeed + (Math.random() - 0.5) * 80,
        vy: (dy / dist) * radialSpeed * 0.7 - 95 - Math.random() * 170,
        size: 1.8 + Math.random() * 3.6,
        alpha: 1,
        life: 0,
        maxLife: 0.9 + Math.random() * 0.95,
        drag: 0.96,
        gravity: -35,
        rgb: pickColor(FLOOD_COLORS)
      });
    }
  }

  function updateAndDrawParticles(dt) {
    fxCtx.clearRect(0, 0, fxW, fxH);
    if (particles.length === 0) return;

    fxCtx.save();
    fxCtx.globalCompositeOperation = 'lighter';

    for (let i = particles.length - 1; i >= 0; i--) {
      const p = particles[i];
      p.life += dt;
      if (p.life < 0) continue;

      if (p.life >= p.maxLife) {
        particles.splice(i, 1);
        continue;
      }

      const t = p.life / p.maxLife;
      let alpha = 0;

      if (p.mode === 'attract') {
        const ease = 1 - Math.pow(1 - t, 3);
        const arc = Math.sin(t * Math.PI) * p.swirl;
        p.x = p.sx + (p.tx - p.sx) * ease + arc * 0.45;
        p.y = p.sy + (p.ty - p.sy) * ease - Math.sin(t * Math.PI) * 32;
        alpha = Math.sin(t * Math.PI) * 0.95;
      } else {
        const damp = Math.pow(p.drag, dt * 60);
        p.vx *= damp;
        p.vy = p.vy * damp + p.gravity * dt;
        p.x += p.vx * dt;
        p.y += p.vy * dt;
        alpha = (1 - t) * (1 - t * 0.35) * p.alpha;
      }

      if (alpha <= 0.01) continue;

      const r = p.size;
      const grad = fxCtx.createRadialGradient(p.x, p.y, 0, p.x, p.y, r * 2.4);
      grad.addColorStop(0, `rgba(${p.rgb}, ${alpha})`);
      grad.addColorStop(0.45, `rgba(${p.rgb}, ${alpha * 0.45})`);
      grad.addColorStop(1, `rgba(${p.rgb}, 0)`);

      fxCtx.fillStyle = grad;
      fxCtx.beginPath();
      fxCtx.arc(p.x, p.y, r * 2.4, 0, Math.PI * 2);
      fxCtx.fill();
    }

    fxCtx.restore();
  }

  // ---------------------------------------------------------------------------
  // Three.js WebGL CyberHub Aurora + Snowy Mountains + Exact Mirror Lake
  // ---------------------------------------------------------------------------
  let renderer, scene, camera, mirrorCamera, reflectionRT;
  let skyMesh, mountainGroup, lakeMesh;
  let skyUniforms, mountainUniforms, lakeUniforms;

  function createMountainGeometry(width, depth, segX, segZ, seedOffset, heightScale, valleyWidth) {
    const geom = new THREE.PlaneGeometry(width, depth, segX, segZ);
    geom.rotateX(-Math.PI / 2);

    const pos = geom.attributes.position;

    function hash2(x, z) {
      const s = Math.sin(x * 127.1 + z * 311.7 + seedOffset) * 43758.5453123;
      return s - Math.floor(s);
    }

    function noise2(x, z) {
      const ix = Math.floor(x);
      const iz = Math.floor(z);
      const fx = x - ix;
      const fz = z - iz;
      const ux = fx * fx * (3 - 2 * fx);
      const uz = fz * fz * (3 - 2 * fz);
      const a = hash2(ix, iz);
      const b = hash2(ix + 1, iz);
      const c = hash2(ix, iz + 1);
      const d = hash2(ix + 1, iz + 1);
      return a + (b - a) * ux + (c - a) * uz + (a - b - c + d) * ux * uz;
    }

    function ridgedFbm(x, z) {
      let sum = 0;
      let amp = 0.56;
      let freq = 1.0;
      for (let i = 0; i < 4; i++) {
        const n = noise2(x * freq, z * freq);
        const ridge = 1.0 - Math.abs(n * 2.0 - 1.0);
        sum += ridge * ridge * amp;
        freq *= 2.08;
        amp *= 0.48;
      }
      return sum;
    }

    for (let i = 0; i < pos.count; i++) {
      const x = pos.getX(i);
      const z = pos.getZ(i);

      const zNorm = (z + depth * 0.5) / depth;
      const ridgeEnvelope = Math.sin(Math.min(1, Math.max(0, zNorm)) * Math.PI);

      const centerDist = Math.abs(x) / valleyWidth;
      const valleyFactor = 0.24 + 0.76 * (1.0 - Math.exp(-centerDist * centerDist * 1.45));

      const edgeX = 1.0 - Math.pow(Math.min(1.0, Math.abs(x) / (width * 0.52)), 3.0);

      const h = ridgedFbm(x * 0.14 + seedOffset, z * 0.18 - seedOffset * 0.5);
      const elevation = Math.max(0, h * heightScale * ridgeEnvelope * valleyFactor * edgeX - 0.12);

      pos.setY(i, elevation);
    }

    geom.computeVertexNormals();
    return geom;
  }

  function initThreeScene() {
    if (typeof THREE === 'undefined') return false;

    const w = window.innerWidth;
    const h = window.innerHeight;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    try {
      renderer = new THREE.WebGLRenderer({
        canvas: bgCanvas,
        antialias: true,
        powerPreference: 'high-performance'
      });
    } catch (err) {
      return false;
    }

    renderer.setPixelRatio(dpr);
    renderer.setSize(w, h);
    renderer.setClearColor(0x06090f, 1);

    scene = new THREE.Scene();

    camera = new THREE.PerspectiveCamera(46, w / h, 0.1, 220);
    camera.position.set(0, 2.35, 19.5);
    camera.lookAt(0, 1.05, -20);

    mirrorCamera = new THREE.PerspectiveCamera(46, w / h, 0.1, 220);

    reflectionRT = new THREE.WebGLRenderTarget(
      Math.max(256, Math.floor(w * dpr * 0.65)),
      Math.max(256, Math.floor(h * dpr * 0.65)),
      {
        minFilter: THREE.LinearFilter,
        magFilter: THREE.LinearFilter,
        format: THREE.RGBAFormat
      }
    );

    const pulseVecArray = Array.from({ length: MAX_PULSES }, () => new THREE.Vector3(0.5, 10.0, 0.0));

    skyUniforms = {
      uTime: { value: 0 },
      uResolution: { value: new THREE.Vector2(w, h) },
      uStorm: { value: 0 },
      uFlood: { value: 0 },
      uStarStreak: { value: 0 },
      uPulses: { value: pulseVecArray }
    };

    const skyMat = new THREE.ShaderMaterial({
      uniforms: skyUniforms,
      depthWrite: false,
      vertexShader: `
        varying vec2 vUv;
        void main() {
          vUv = uv;
          gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
        }
      `,
      fragmentShader: `
        precision highp float;
        varying vec2 vUv;

        uniform float uTime;
        uniform vec2 uResolution;
        uniform float uStorm;
        uniform float uFlood;
        uniform float uStarStreak;
        uniform vec3 uPulses[8];

        float hash21(vec2 p) {
          p = fract(p * vec2(123.34, 456.21));
          p += dot(p, p + 45.32);
          return fract(p.x * p.y);
        }

        float noise(vec2 p) {
          vec2 i = floor(p);
          vec2 f = fract(p);
          vec2 u = f * f * (3.0 - 2.0 * f);
          float a = hash21(i);
          float b = hash21(i + vec2(1.0, 0.0));
          float c = hash21(i + vec2(0.0, 1.0));
          float d = hash21(i + vec2(1.0, 1.0));
          return mix(mix(a, b, u.x), mix(c, d, u.x), u.y);
        }

        float fbm(vec2 p) {
          float v = 0.0;
          float a = 0.5;
          mat2 m = mat2(0.8, 0.6, -0.6, 0.8);
          for (int i = 0; i < 4; i++) {
            v += a * noise(p);
            p = m * p * 2.04;
            a *= 0.5;
          }
          return v;
        }

        float starLayer(vec2 uv, float scale, float density) {
          vec2 gv = fract(uv * scale) - 0.5;
          vec2 id = floor(uv * scale);
          float rnd = hash21(id);
          if (rnd < density) return 0.0;
          vec2 offset = vec2(hash21(id + 13.7), hash21(id + 29.1)) - 0.5;
          float d = length(gv - offset * 0.65);
          float twinkle = 0.55 + 0.45 * sin(uTime * (1.8 + rnd * 3.5) + rnd * 60.0);
          return smoothstep(0.08, 0.0, d) * twinkle;
        }

        void main() {
          vec2 uv = vUv;
          float aspect = uResolution.x / max(uResolution.y, 1.0);

          vec3 skyTop = mix(vec3(0.024, 0.035, 0.059), vec3(0.075, 0.012, 0.018), uStorm);
          vec3 skyHorizon = mix(vec3(0.031, 0.090, 0.180), vec3(0.24, 0.035, 0.038), uStorm);
          skyHorizon = mix(skyHorizon, vec3(0.04, 0.16, 0.27), uFlood * 0.6);
          vec3 col = mix(skyHorizon, skyTop, smoothstep(0.12, 0.92, uv.y));

          vec2 starUv = vec2(uv.x * aspect, uv.y);
          float stars = starLayer(starUv, 34.0, 0.86) * 0.85
                      + starLayer(starUv + 4.2, 68.0, 0.91) * 0.65;
          stars *= smoothstep(0.18, 0.58, uv.y);
          col += stars * mix(vec3(0.82, 0.92, 1.0), vec3(1.0, 0.62, 0.55), uStorm * 0.72);

          float speed = mix(0.22, 0.92, uStorm) + uFlood * 0.2;
          float t = uTime * speed;

          float xWarp = fbm(vec2(uv.x * 4.5 + t * 0.25, uv.y * 0.6 - t * 0.1));
          float ribbon1 = sin(uv.x * 13.0 + xWarp * 5.2 + t * 0.6) * 0.5 + 0.5;
          float ribbon2 = sin(uv.x * 23.0 - xWarp * 4.1 - t * 0.45 + 1.4) * 0.5 + 0.5;
          float fineRays = noise(vec2(uv.x * 58.0 + xWarp * 3.0 + t * 0.35, uv.y * 1.15 - t * 0.22));
          float microRays = noise(vec2(uv.x * 110.0 - t * 0.4, uv.y * 1.4));

          float curtainBase = pow(ribbon1, 1.35) * 0.65 + pow(ribbon2, 1.7) * 0.45;
          curtainBase *= (0.42 + 0.78 * fineRays) * (0.75 + 0.35 * microRays);

          float lowEdge = smoothstep(0.14, 0.31, uv.y + xWarp * 0.06);
          float highFade = 1.0 - smoothstep(mix(0.64, 0.90, uFlood), 1.02, uv.y);
          float auroraMask = curtainBase * lowEdge * highFade * (1.0 + uFlood * 1.15);

          vec3 cCyan = vec3(0.13, 0.83, 0.93);
          vec3 cCobalt = vec3(0.15, 0.44, 0.95);
          vec3 cPurple = vec3(0.66, 0.33, 0.97);
          vec3 cRose = vec3(0.95, 0.25, 0.37);
          vec3 cEmerald = vec3(0.06, 0.73, 0.51);

          float hMix = smoothstep(0.22, 0.84, uv.y);
          vec3 calmPalette = mix(cCyan, cCobalt, smoothstep(0.0, 0.42, hMix));
          calmPalette = mix(calmPalette, cPurple, smoothstep(0.36, 0.78, hMix));
          calmPalette = mix(calmPalette, cRose, smoothstep(0.70, 1.0, hMix) * (0.35 + 0.45 * ribbon2));

          vec3 floodPalette = mix(calmPalette, cEmerald, (0.35 + 0.35 * ribbon1) * smoothstep(0.18, 0.48, uv.y) * uFlood);
          vec3 auroraCol = mix(calmPalette, floodPalette, uFlood);

          vec3 sLow = vec3(0.98, 0.24, 0.16);
          vec3 sHigh = vec3(0.86, 0.10, 0.20);
          vec3 stormPalette = mix(sLow, sHigh, hMix);
          auroraCol = mix(auroraCol, stormPalette, uStorm);

          vec3 floodCore = mix(auroraCol, vec3(0.55, 0.92, 1.0), smoothstep(0.48, 1.35, auroraMask) * uFlood * 0.36);
          auroraCol = mix(auroraCol, floodCore, uFlood);

          col += auroraCol * auroraMask * mix(0.95, 1.35, uStorm);

          float horizonGlow = exp(-pow((uv.y - 0.22) * 5.2, 2.0));
          vec3 glowCol = mix(vec3(0.08, 0.52, 0.72), vec3(0.88, 0.16, 0.14), uStorm);
          glowCol = mix(glowCol, vec3(0.16, 0.78, 0.84), uFlood * 0.55);
          col += glowCol * horizonGlow * (0.34 + uFlood * 0.38 + uStorm * 0.42);

          for (int i = 0; i < 8; i++) {
            vec3 p = uPulses[i];
            float age = p.y;
            if (age < 1.5 && p.z > 0.01) {
              float width = 0.022 + age * 0.032;
              float colMask = exp(-pow((uv.x - p.x) / width, 2.0));
              float travelY = 0.22 + age * 0.78;
              float beamTrail = smoothstep(0.16, 0.34, uv.y) * exp(-pow((uv.y - travelY) * 3.8, 2.0));
              float fade = (1.0 - smoothstep(0.0, 1.45, age)) * p.z;
              vec3 pulseCol = mix(vec3(0.13, 0.83, 0.93), vec3(0.23, 0.51, 0.96), smoothstep(0.3, 0.85, uv.y));
              pulseCol = mix(pulseCol, vec3(0.98, 0.25, 0.25), uStorm);
              col += pulseCol * colMask * (beamTrail * 1.15 + 0.24 * smoothstep(0.18, 0.75, uv.y)) * fade;
            }
          }

          if (uStarStreak > 0.005) {
            float prog = 1.0 - uStarStreak;
            vec2 head = mix(vec2(0.12, 0.88), vec2(0.56, 0.52), prog);
            vec2 dir = normalize(vec2(0.44, -0.36));
            vec2 delta = uv - head;
            delta.x *= aspect;
            vec2 dirA = normalize(vec2(dir.x * aspect, dir.y));
            float proj = dot(delta, dirA);
            float perp = length(delta - dirA * proj);

            float tailLen = 0.24;
            float along = clamp(-proj / tailLen, 0.0, 1.0);
            float inTail = step(proj, 0.0) * step(-tailLen, proj);
            float lineGlow = exp(-perp * 155.0) * (1.0 - along) * inTail;
            float headGlow = exp(-length(delta) * 58.0);
            float envelope = sin(clamp(prog, 0.0, 1.0) * 3.14159);
            col += vec3(0.92, 0.98, 1.0) * (headGlow * 1.6 + lineGlow * 1.2) * envelope;
          }

          col = col / (1.0 + col * 0.34);

          gl_FragColor = vec4(col, 1.0);
        }
      `
    });

    skyMesh = new THREE.Mesh(new THREE.PlaneGeometry(140, 62), skyMat);
    skyMesh.position.set(0, 14.5, -48);
    scene.add(skyMesh);

    mountainGroup = new THREE.Group();
    scene.add(mountainGroup);

    mountainUniforms = {
      uTime: { value: 0 },
      uStorm: { value: 0 },
      uFlood: { value: 0 }
    };

    const mountainMat = new THREE.ShaderMaterial({
      uniforms: mountainUniforms,
      vertexShader: `
        varying vec3 vNormal;
        varying vec3 vWorldPos;
        void main() {
          vec4 worldPos = modelMatrix * vec4(position, 1.0);
          vWorldPos = worldPos.xyz;
          vNormal = normalize(mat3(modelMatrix) * normal);
          gl_Position = projectionMatrix * viewMatrix * worldPos;
        }
      `,
      fragmentShader: `
        precision highp float;
        varying vec3 vNormal;
        varying vec3 vWorldPos;

        uniform float uTime;
        uniform float uStorm;
        uniform float uFlood;

        void main() {
          vec3 N = normalize(vNormal);
          vec3 V = normalize(cameraPosition - vWorldPos);

          vec3 rockCol = vec3(0.024, 0.042, 0.082);
          vec3 snowCol = vec3(0.17, 0.25, 0.38);
          float snowMask = smoothstep(0.46, 0.78, N.y) * smoothstep(0.45, 2.4, vWorldPos.y);
          vec3 baseCol = mix(rockCol, snowCol, snowMask);

          vec3 calmAurora = mix(vec3(0.13, 0.83, 0.93), vec3(0.46, 0.38, 0.97), clamp((vWorldPos.x + 14.0) / 28.0, 0.0, 1.0));
          vec3 stormAurora = vec3(0.95, 0.22, 0.16);
          vec3 auroraLight = mix(calmAurora, stormAurora, uStorm);
          auroraLight = mix(auroraLight, vec3(0.45, 0.92, 0.96), uFlood * 0.55);

          vec3 lightDir = normalize(vec3(0.15, 0.75, -0.65));
          float diff = max(dot(N, lightDir), 0.0);
          float rim = pow(1.0 - max(dot(N, V), 0.0), 2.8);

          vec3 col = baseCol * (0.45 + 0.55 * diff);
          col += auroraLight * (diff * (0.28 + uFlood * 0.35 + uStorm * 0.25) + rim * (0.55 + uFlood * 0.5 + uStorm * 0.45));

          float mist = exp(-max(vWorldPos.y, 0.0) * 1.4);
          vec3 mistCol = mix(vec3(0.03, 0.095, 0.18), vec3(0.28, 0.045, 0.05), uStorm);
          mistCol = mix(mistCol, vec3(0.10, 0.30, 0.40), uFlood * 0.55);
          col = mix(col, mistCol, mist * 0.48);

          gl_FragColor = vec4(col, 1.0);
        }
      `
    });

    const farMountains = new THREE.Mesh(
      createMountainGeometry(88, 16, 130, 32, 4.7, 7.6, 8.2),
      mountainMat
    );
    farMountains.position.set(0, -0.08, -22);
    mountainGroup.add(farMountains);

    const nearMountains = new THREE.Mesh(
      createMountainGeometry(72, 12, 130, 32, 11.3, 5.8, 6.2),
      mountainMat
    );
    nearMountains.position.set(0, -0.05, -13.5);
    mountainGroup.add(nearMountains);

    lakeUniforms = {
      uReflection: { value: reflectionRT.texture },
      uMirrorMatrix: { value: new THREE.Matrix4() },
      uTime: { value: 0 },
      uStorm: { value: 0 },
      uFlood: { value: 0 },
      uResolution: { value: new THREE.Vector2(w, h) }
    };

    const lakeMat = new THREE.ShaderMaterial({
      uniforms: lakeUniforms,
      vertexShader: `
        varying vec3 vWorldPos;
        varying vec4 vMirrorPos;
        uniform mat4 uMirrorMatrix;
        void main() {
          vec4 worldPos = modelMatrix * vec4(position, 1.0);
          vWorldPos = worldPos.xyz;
          vMirrorPos = uMirrorMatrix * worldPos;
          gl_Position = projectionMatrix * viewMatrix * worldPos;
        }
      `,
      fragmentShader: `
        precision highp float;
        varying vec3 vWorldPos;
        varying vec4 vMirrorPos;

        uniform sampler2D uReflection;
        uniform float uTime;
        uniform float uStorm;
        uniform float uFlood;
        uniform vec2 uResolution;

        float hash21(vec2 p) {
          p = fract(p * vec2(127.1, 311.7));
          p += dot(p, p + 34.2);
          return fract(p.x * p.y);
        }

        float noise(vec2 p) {
          vec2 i = floor(p);
          vec2 f = fract(p);
          vec2 u = f * f * (3.0 - 2.0 * f);
          return mix(
            mix(hash21(i), hash21(i + vec2(1.0, 0.0)), u.x),
            mix(hash21(i + vec2(0.0, 1.0)), hash21(i + vec2(1.0, 1.0)), u.x),
            u.y
          );
        }

        void main() {
          vec2 reflUv = (vMirrorPos.xy / max(vMirrorPos.w, 0.0001)) * 0.5 + 0.5;

          float distFactor = clamp((-vWorldPos.z + 18.0) / 36.0, 0.08, 1.0);
          float waveA = sin(vWorldPos.z * 2.8 - uTime * 1.9 + vWorldPos.x * 0.45);
          float waveB = noise(vec2(vWorldPos.x * 1.4 + uTime * 0.35, vWorldPos.z * 3.4 - uTime * 0.9)) - 0.5;
          float rippleScale = (0.0035 + uStorm * 0.0045) * (1.25 - distFactor * 0.55);

          reflUv.x += (waveA * 0.45 + waveB) * rippleScale;
          reflUv.y += waveB * rippleScale * 0.7;
          reflUv = clamp(reflUv, vec2(0.002), vec2(0.998));

          vec3 refl = texture2D(uReflection, reflUv).rgb;

          vec3 waterBase = mix(vec3(0.024, 0.035, 0.059), vec3(0.075, 0.012, 0.016), uStorm);
          vec3 V = normalize(cameraPosition - vWorldPos);
          float fresnel = mix(0.62, 0.92, pow(1.0 - max(V.y, 0.0), 2.5));

          vec3 col = mix(waterBase, refl * 0.88, fresnel);

          float glint = smoothstep(0.68, 0.96, noise(vec2(vWorldPos.x * 3.6, vWorldPos.z * 7.5 - uTime * 1.4)));
          vec3 glintCol = mix(vec3(0.13, 0.83, 0.93), vec3(0.95, 0.28, 0.24), uStorm);
          col += glintCol * glint * (0.06 + uFlood * 0.08) * (1.0 - distFactor * 0.6);

          gl_FragColor = vec4(col, 1.0);
        }
      `
    });

    const lakeGeom = new THREE.PlaneGeometry(110, 56, 1, 1);
    lakeGeom.rotateX(-Math.PI / 2);
    lakeMesh = new THREE.Mesh(lakeGeom, lakeMat);
    lakeMesh.position.set(0, 0, -4);
    scene.add(lakeMesh);

    return true;
  }

  function resizeThree() {
    if (!renderer) return;
    const w = window.innerWidth;
    const h = window.innerHeight;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    camera.aspect = w / h;
    camera.updateProjectionMatrix();

    renderer.setPixelRatio(dpr);
    renderer.setSize(w, h);

    reflectionRT.setSize(
      Math.max(256, Math.floor(w * dpr * 0.65)),
      Math.max(256, Math.floor(h * dpr * 0.65))
    );

    skyUniforms.uResolution.value.set(w, h);
    lakeUniforms.uResolution.value.set(w * dpr, h * dpr);
  }

  window.addEventListener('pointermove', (e) => {
    if (reduceMotion) return;
    fx.targetMouseX = (e.clientX / window.innerWidth - 0.5) * 2;
    fx.targetMouseY = (e.clientY / window.innerHeight - 0.5) * 2;
  });

  // ---------------------------------------------------------------------------
  // Field Map + Gerçek Flask Backend Doğrulaması & Animasyon Koreografisi
  // ---------------------------------------------------------------------------
  const fieldMap = {
    login_id: { input: loginInput, err: loginErr },
    password: { input: mode === 'register' ? regPassInput : passInput, err: mode === 'register' ? regPassErr : passErr },
    username: { input: regUserInput, err: regUserErr },
    email: { input: regEmailInput, err: regEmailErr },
    confirm_password: { input: regConfirmInput, err: regConfirmErr }
  };

  let busy = false;
  let stormTimer = null;

  function clearErrors() {
    Object.values(fieldMap).forEach(({ input, err }) => {
      if (input) input.classList.remove('is-invalid');
      if (err) {
        err.textContent = '';
        err.classList.remove('is-shown');
      }
    });
    if (formAlert && formAlertText) {
      formAlertText.textContent = '';
      formAlert.classList.remove('is-shown');
    }
  }

  function showFieldError(field, message) {
    const entry = fieldMap[field];
    if (entry && entry.input && entry.err) {
      entry.input.classList.add('is-invalid');
      entry.err.textContent = message;
      entry.err.classList.add('is-shown');
      entry.input.focus();
    } else if (formAlert && formAlertText) {
      formAlertText.textContent = message;
      formAlert.classList.add('is-shown');
    }
  }

  function setSubmitting(loading) {
    submitBtn.disabled = loading;
    if (submitLabel) {
      submitLabel.textContent = loading ? loadingSubmitText : idleSubmitText;
    }
  }

  function wireInputEffects(inputEl, errEl) {
    if (!inputEl) return;
    inputEl.addEventListener('input', () => {
      inputEl.classList.remove('is-invalid');
      if (errEl) {
        errEl.textContent = '';
        errEl.classList.remove('is-shown');
      }
      if (formAlert && formAlert.classList.contains('is-shown')) {
        formAlert.classList.remove('is-shown');
      }
      const ratio = Math.min(1, 0.25 + (inputEl.value.length % 18) / 24);
      triggerSkyPulse(ratio);
      spawnKeySpark(inputEl);
      sfx.play('key');
    });
  }

  Object.values(fieldMap).forEach(({ input, err }) => wireInputEffects(input, err));

  // Password visibility toggles (supports login's #aurora-toggle-pass and register's data-toggle-target)
  function wireEyeButton(btn, targetInput) {
    if (!btn || !targetInput) return;
    btn.addEventListener('click', () => {
      const showing = targetInput.type === 'text';
      targetInput.type = showing ? 'password' : 'text';
      btn.classList.toggle('is-visible', !showing);
      btn.setAttribute('aria-pressed', String(!showing));
      btn.setAttribute('aria-label', showing ? 'Şifreyi göster' : 'Şifreyi gizle');
    });
  }

  if (togglePassBtn && passInput) {
    wireEyeButton(togglePassBtn, passInput);
  }
  eyeButtons.forEach((btn) => {
    const targetId = btn.getAttribute('data-toggle-target');
    wireEyeButton(btn, $(targetId));
  });

  function storm(anchorInput = card) {
    sfx.play('buzz');
    card.classList.add('lv-storm');
    clearTimeout(stormTimer);
    stormTimer = setTimeout(() => card.classList.remove('lv-storm'), 1150);

    const r = (anchorInput || card).getBoundingClientRect();
    burst(r.left + r.width * 0.5, r.top + r.height * 0.5, true);

    if (reduceMotion || typeof gsap === 'undefined') {
      fx.storm = 0.65;
      if (vig) vig.style.opacity = '0.45';
      setTimeout(() => {
        fx.storm = 0;
        if (vig) vig.style.opacity = '0';
      }, 900);
      return;
    }

    gsap.killTweensOf(fx, 'storm');
    if (vig) gsap.killTweensOf(vig);
    gsap.killTweensOf(card, 'x');

    gsap.timeline()
      .to(fx, { storm: 1, duration: 0.12, ease: 'power2.out' })
      .to(fx, { storm: 0, duration: 1.55, ease: 'power2.out' });

    if (vig) {
      gsap.fromTo(
        vig,
        { opacity: 0 },
        {
          keyframes: [
            { opacity: 0.85, duration: 0.1 },
            { opacity: 0.35, duration: 0.25 },
            { opacity: 0.72, duration: 0.12 },
            { opacity: 0, duration: 1.15 }
          ],
          ease: 'power2.out'
        }
      );
    }

    gsap.fromTo(
      card,
      { x: 0 },
      {
        keyframes: [
          { x: -10, duration: 0.06 },
          { x: 10, duration: 0.06 },
          { x: -8, duration: 0.06 },
          { x: 8, duration: 0.06 },
          { x: -5, duration: 0.06 },
          { x: 4, duration: 0.06 },
          { x: -2, duration: 0.06 },
          { x: 0, duration: 0.06 }
        ],
        ease: 'none'
      }
    );
  }

  function triggerAuroraFlood(data) {
    busy = true;
    sfx.play('flood');
    dissolveCard();

    const fallbackName = (regUserInput && regUserInput.value.trim()) || (loginInput && loginInput.value.trim()) || 'Ajan';
    const username = data.username || fallbackName;

    if (statusText) {
      statusText.textContent = mode === 'register'
        ? 'NÖHÜ SİBER LAB • KAYIT OLUŞTURULDU'
        : 'NÖHÜ SİBER LAB • ERİŞİM ONAYLANDI';
    }
    if (welcomeTitle) {
      welcomeTitle.textContent = `Hoş geldin, Ajan ${username}`;
    }
    if (welcomeSub) {
      if (data.status === 'verify') {
        welcomeSub.textContent = 'E-posta doğrulama ekranına yönlendiriliyorsunuz...';
      } else if (data.status === '2fa') {
        welcomeSub.textContent = 'İki adımlı doğrulama ekranına yönlendiriliyorsunuz...';
      } else {
        welcomeSub.textContent = 'Sisteme güvenli bağlantı kuruldu. Panele yönlendiriliyorsunuz...';
      }
    }

    const redirectUrl = data.redirect_url || '/dashboard';

    if (reduceMotion || typeof gsap === 'undefined') {
      fx.flood = 0.85;
      card.style.opacity = '0';
      card.style.pointerEvents = 'none';
      if (welcomeEl) {
        welcomeEl.classList.add('is-active');
        welcomeEl.setAttribute('aria-hidden', 'false');
        welcomeEl.style.opacity = '1';
      }
      setTimeout(() => {
        window.location.assign(redirectUrl);
      }, 350);
      return;
    }

    gsap.killTweensOf(card);
    gsap.to(card, {
      opacity: 0,
      scale: 0.92,
      filter: 'blur(10px)',
      duration: 0.5,
      ease: 'power2.in',
      onComplete: () => {
        card.style.pointerEvents = 'none';
      }
    });

    gsap.to(fx, {
      flood: 1,
      duration: 1.35,
      ease: 'power2.out'
    });

    gsap.fromTo(
      fx,
      { starStreak: 1.0 },
      { starStreak: 0.0, duration: 1.1, delay: 0.25, ease: 'power1.inOut' }
    );

    if (welcomeEl) {
      welcomeEl.classList.add('is-active');
      welcomeEl.setAttribute('aria-hidden', 'false');
      gsap.fromTo(
        welcomeEl,
        { opacity: 0, y: 14 },
        { opacity: 1, y: 0, duration: 0.75, delay: 0.42, ease: 'power3.out' }
      );
    }

    setTimeout(() => {
      window.location.assign(redirectUrl);
    }, 1450);
  }

  function validateClientSide() {
    if (mode === 'register') {
      const normalizedUsername = ((regUserInput && regUserInput.value) || '').trim().replace(/\s+/g, '_');
      const emailVal = ((regEmailInput && regEmailInput.value) || '').trim().toLowerCase();
      const pwVal = ((regPassInput && regPassInput.value) || '').trim();
      const confirmVal = ((regConfirmInput && regConfirmInput.value) || '').trim();

      if (normalizedUsername.length < 3 || normalizedUsername.length > 64) {
        showFieldError('username', 'Kullanıcı adı 3-64 karakter uzunluğunda olmalıdır.');
        storm(regUserInput);
        return false;
      }
      if (!/^[a-zA-Z0-9_çğıöşüÇĞİÖŞÜ.\-]+$/.test(normalizedUsername)) {
        showFieldError('username', 'Kullanıcı adı yalnızca harf, rakam, alt çizgi (_), nokta (.) ve tire (-) içerebilir.');
        storm(regUserInput);
        return false;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        showFieldError('email', 'Geçerli bir e-posta adresi giriniz.');
        storm(regEmailInput);
        return false;
      }
      if (pwVal.length < 6 || !/[A-Za-zçğıöşüÇĞİÖŞÜ]/.test(pwVal) || !/\d/.test(pwVal)) {
        showFieldError('password', 'Şifreniz en az 6 karakter olmalı, en az bir harf ve bir rakam içermelidir.');
        storm(regPassInput);
        return false;
      }
      if (pwVal !== confirmVal) {
        showFieldError('confirm_password', 'Girilen şifreler birbiriyle uyuşmuyor.');
        storm(regConfirmInput);
        return false;
      }
      return true;
    }

    const idVal = ((loginInput && loginInput.value) || '').trim();
    const pw = ((passInput && passInput.value) || '').trim();

    if (!idVal) {
      showFieldError('login_id', 'Lütfen kullanıcı adı veya e-posta adresinizi girin.');
      storm(loginInput);
      return false;
    }
    if (!pw) {
      showFieldError('password', 'Lütfen şifrenizi girin.');
      storm(passInput);
      return false;
    }
    return true;
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (busy) return;

    clearErrors();
    if (!validateClientSide()) return;

    setSubmitting(true);

    const csrfInput = form.querySelector('input[name="csrf_token"]');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = (csrfInput && csrfInput.value) || (csrfMeta && csrfMeta.getAttribute('content')) || '';

    try {
      const response = await fetch(form.getAttribute('action') || (mode === 'register' ? '/register' : '/login'), {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          ...(csrfToken ? { 'X-CSRFToken': csrfToken } : {})
        }
      });

      if (response.status === 429) {
        showFieldError('form', 'Çok fazla deneme yaptınız. Lütfen biraz bekleyin.');
        storm(card);
        setSubmitting(false);
        return;
      }

      const contentType = response.headers.get('content-type') || '';
      if (!contentType.includes('application/json')) {
        form.submit();
        return;
      }

      const data = await response.json();

      if (response.ok && data && data.success) {
        triggerAuroraFlood(data);
        return;
      }

      const errMsg = (data && data.message) || 'İşlem tamamlanamadı. Lütfen bilgilerinizi kontrol edin.';
      const targetField = (data && data.field) || 'form';
      showFieldError(targetField, errMsg);
      const anchor = (fieldMap[targetField] && fieldMap[targetField].input) || card;
      storm(anchor);
      setSubmitting(false);

      if (data && data.reload) {
        setTimeout(() => window.location.reload(), 1500);
      }
    } catch (err) {
      showFieldError('form', 'Sunucuyla bağlantı kurulamadı. Lütfen tekrar deneyin.');
      storm(card);
      setSubmitting(false);
    }
  });

  // ---------------------------------------------------------------------------
  // Main Render Loop
  // ---------------------------------------------------------------------------
  let lastTime = performance.now();
  const hasWebGL = initThreeScene();
  resizeFxCanvas();

  window.addEventListener('resize', () => {
    resizeFxCanvas();
    resizeThree();
  });

  function animate(now) {
    requestAnimationFrame(animate);
    const dt = Math.min(0.05, (now - lastTime) / 1000);
    lastTime = now;

    for (let i = 0; i < MAX_PULSES; i++) {
      const p = pulses[i];
      if (p.age < 2.0) {
        p.age += dt;
      }
      if (skyUniforms) {
        skyUniforms.uPulses.value[i].set(p.x, p.age, p.strength);
      }
    }

    fx.mouseX += (fx.targetMouseX - fx.mouseX) * Math.min(1, dt * 4.5);
    fx.mouseY += (fx.targetMouseY - fx.mouseY) * Math.min(1, dt * 4.5);

    if (hasWebGL) {
      const elapsed = now * 0.001;
      skyUniforms.uTime.value = elapsed;
      skyUniforms.uStorm.value = fx.storm;
      skyUniforms.uFlood.value = fx.flood;
      skyUniforms.uStarStreak.value = fx.starStreak;

      mountainUniforms.uTime.value = elapsed;
      mountainUniforms.uStorm.value = fx.storm;
      mountainUniforms.uFlood.value = fx.flood;

      lakeUniforms.uTime.value = elapsed;
      lakeUniforms.uStorm.value = fx.storm;
      lakeUniforms.uFlood.value = fx.flood;

      const camX = fx.mouseX * 0.75;
      const camY = 2.35 - fx.mouseY * 0.28;
      camera.position.set(camX, camY, 19.5);
      camera.lookAt(camX * 0.25, 1.05, -20);

      mirrorCamera.fov = camera.fov;
      mirrorCamera.aspect = camera.aspect;
      mirrorCamera.near = camera.near;
      mirrorCamera.far = camera.far;
      mirrorCamera.updateProjectionMatrix();
      mirrorCamera.position.set(camX, -camY, 19.5);
      mirrorCamera.lookAt(camX * 0.25, -1.05, -20);
      mirrorCamera.updateMatrixWorld();

      lakeUniforms.uMirrorMatrix.value.multiplyMatrices(
        mirrorCamera.projectionMatrix,
        mirrorCamera.matrixWorldInverse
      );

      lakeMesh.visible = false;
      renderer.setRenderTarget(reflectionRT);
      renderer.clear();
      renderer.render(scene, mirrorCamera);
      renderer.setRenderTarget(null);
      lakeMesh.visible = true;

      renderer.render(scene, camera);
    }

    updateAndDrawParticles(dt);
  }

  requestAnimationFrame((t) => {
    lastTime = t;
    animate(t);
    coalesceToCard();
  });
})();
