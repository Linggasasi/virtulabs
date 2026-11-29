import * as THREE from 'three';
import { initializeAiTutor } from './ai-tutor';
import { initializeJakartaClocks } from './jakarta-clock';
import { initializeMentorCall } from './mentor-call';

initializeJakartaClocks();
initializeMentorCall();
initializeAiTutor();

(() => {
    const toast = (message) => {
        const node = document.getElementById('vlToast');
        if (!node) return;
        node.textContent = message;
        node.classList.add('is-visible');
        window.clearTimeout(toast.timer);
        toast.timer = window.setTimeout(() => node.classList.remove('is-visible'), 2800);
    };

    const mobileMenu = document.getElementById('vlMobileMenu');
    const sidebar = document.getElementById('vlSidebar');
    mobileMenu?.addEventListener('click', () => sidebar?.classList.toggle('is-open'));
    document.addEventListener('click', (event) => {
        if (window.innerWidth <= 900 && sidebar?.classList.contains('is-open') && !sidebar.contains(event.target) && !mobileMenu?.contains(event.target)) sidebar.classList.remove('is-open');
    });
    document.querySelector('.vl-help-button')?.addEventListener('click', () => {
        toast('Pilih laboratorium, atur parameter eksperimen di panel kanan, lalu amati hasilnya.');
    });

    // Subject-specific sidebar click animations (Physics, Chemistry, Biology, Electrical)
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('.vl-sidebar .vl-nav-link[data-nav-fx]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (reducedMotion || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                return;
            }
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#')) {
                return;
            }

            event.preventDefault();
            const fx = link.getAttribute('data-nav-fx') || 'default';
            link.classList.remove('is-animating');
            void link.offsetWidth;
            link.classList.add('is-animating');

            const burst = document.createElement('span');
            burst.className = 'vl-nav-fx-burst';

            if (fx === 'physics') {
                for (let i = 0; i < 2; i++) {
                    const wave = document.createElement('span');
                    wave.className = 'vl-fx-wave';
                    wave.style.animationDelay = `${i * 90}ms`;
                    burst.appendChild(wave);
                }
            } else if (fx === 'chemistry') {
                [16, 23, 30, 40].forEach((leftPx, idx) => {
                    const bubble = document.createElement('span');
                    bubble.className = 'vl-fx-bubble';
                    bubble.style.left = `${leftPx}px`;
                    bubble.style.animationDelay = `${idx * 45}ms`;
                    burst.appendChild(bubble);
                });
            } else if (fx === 'biology') {
                const bio = document.createElement('span');
                bio.className = 'vl-fx-bio';
                burst.appendChild(bio);
            } else {
                const spark = document.createElement('span');
                spark.className = 'vl-fx-spark';
                burst.appendChild(spark);
            }

            link.appendChild(burst);
            window.setTimeout(() => {
                window.location.href = href;
            }, 260);
        });
    });

    const labRoot = document.getElementById('virtulabLab');
    if (!labRoot) return;

    const slug = labRoot.dataset.lab;
    const tabButtons = [...document.querySelectorAll('[data-mode]')];
    const panels = [...document.querySelectorAll('[data-panel]')];
    const switchMode = (mode) => {
        tabButtons.forEach((button) => {
            const active = button.dataset.mode === mode;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => {
            const active = panel.dataset.panel === mode;
            panel.classList.toggle('is-active', active);
            panel.hidden = !active;
        });
        if (mode === 'practice') window.setTimeout(() => scene?.resize(), 80);
        document.querySelector('.vl-mode-tabs')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };
    tabButtons.forEach((button) => button.addEventListener('click', () => switchMode(button.dataset.mode)));
    document.querySelector('[data-go-practice]')?.addEventListener('click', () => switchMode('practice'));

    const resultGrid = document.getElementById('vlResultGrid');
    const resultState = document.getElementById('vlResultState');
    const setResults = (cards, state = 'Hasil diperbarui') => {
        if (!resultGrid) return;
        resultGrid.innerHTML = cards.map((card) => `<div class="vl-result-card"><small>${card.label}</small><strong>${card.value}</strong><span>${card.note}</span></div>`).join('');
        if (resultState) resultState.textContent = state;
    };

    // 3D scene: deliberately lightweight geometry to keep the Laravel page responsive.
    let scene = null;
    const viewport = document.getElementById('vlSceneViewport');
    const loading = document.getElementById('vlSceneLoading');
    const selectedLabel = document.getElementById('vlSelectedObject');

    if (viewport) {
        try {
            scene = createLabScene(viewport, slug, {
                onSelect: (name) => { if (selectedLabel) selectedLabel.textContent = `Objek dipilih: ${name}`; },
                onReady: () => loading?.classList.add('is-hidden'),
                onError: (message) => { if (loading) loading.innerHTML = `<strong>3D tidak dapat dimuat</strong><small>${message}</small>`; },
                onToast: toast,
            });
        } catch (error) {
            if (loading) loading.innerHTML = '<strong>Browser tidak mendukung WebGL</strong><small>Coba gunakan Microsoft Edge atau Chrome versi terbaru.</small>';
            console.error(error);
        }
    }

    const read = (id) => Number(document.getElementById(id)?.value ?? 0);
    const bindRange = (id, outputId, formatter) => {
        const input = document.getElementById(id);
        const output = document.getElementById(outputId);
        if (!input || !output) return;
        const update = () => { output.textContent = formatter(Number(input.value)); };
        input.addEventListener('input', update);
        update();
    };

    if (slug === 'physics') {
        bindRange('physicsSpeed', 'physicsSpeedValue', (v) => `${v} m/s`);
        bindRange('physicsAngle', 'physicsAngleValue', (v) => `${v}°`);
        const updateScene = () => scene?.setPhysics?.({ speed: read('physicsSpeed'), angle: read('physicsAngle'), gravity: read('physicsGravity') });
        ['physicsSpeed', 'physicsAngle', 'physicsGravity'].forEach((id) => document.getElementById(id)?.addEventListener('input', updateScene));
        document.getElementById('runPhysics')?.addEventListener('click', () => {
            const speed = read('physicsSpeed'); const angle = read('physicsAngle') * Math.PI / 180; const gravity = read('physicsGravity');
            const time = (2 * speed * Math.sin(angle)) / gravity;
            const range = (speed * speed * Math.sin(2 * angle)) / gravity;
            const height = (speed * speed * Math.sin(angle) ** 2) / (2 * gravity);
            scene?.animateProjectile?.({ speed, angle: read('physicsAngle'), gravity, time, range, height });
            setResults([
                { label: 'JARAK HORIZONTAL', value: `${range.toFixed(2)} m`, note: 'Jarak saat proyektil kembali ke ketinggian awal.' },
                { label: 'TINGGI MAKSIMUM', value: `${height.toFixed(2)} m`, note: 'Ketinggian tertinggi dari titik peluncuran.' },
                { label: 'WAKTU TOTAL', value: `${time.toFixed(2)} s`, note: 'Waktu hingga proyektil kembali ke ketinggian awal.' },
            ], 'Simulasi selesai');
            toast('Peluncuran berhasil dijalankan. Amati lintasan 3D.');
        });
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            const speedInput = document.getElementById('physicsSpeed');
            const angleInput = document.getElementById('physicsAngle');
            const gravitySelect = document.getElementById('physicsGravity');
            if (speedInput) { speedInput.value = '18'; speedInput.dispatchEvent(new Event('input', { bubbles: true })); }
            if (angleInput) { angleInput.value = '45'; angleInput.dispatchEvent(new Event('input', { bubbles: true })); }
            if (gravitySelect) { gravitySelect.value = '9.81'; gravitySelect.dispatchEvent(new Event('input', { bubbles: true })); }
            scene?.resetPhysics?.();
            updateScene();
            setResults([
                { label: 'STATUS', value: 'Siap', note: 'Parameter dikembalikan ke nilai awal.' },
                { label: 'DATA', value: '—', note: 'Hasil akan muncul di sini.' },
                { label: 'CATATAN', value: '0', note: 'Eksperimen direset.' },
            ], 'Percobaan direset');
            toast('Parameter peluncuran dikembalikan ke awal.');
        });
        updateScene();
    }

    if (slug === 'chemistry') {
        bindRange('vinegarVolume', 'vinegarValue', (v) => `${v} mL`);
        bindRange('bakingSoda', 'sodaValue', (v) => `${v} g`);
        let vinegarAdded = false; let sodaAdded = false;
        const updateMaterials = () => scene?.setChemistryMaterials?.({ vinegar: vinegarAdded, soda: sodaAdded, volume: read('vinegarVolume'), mass: read('bakingSoda') });
        document.getElementById('vinegarVolume')?.addEventListener('input', updateMaterials);
        document.getElementById('bakingSoda')?.addEventListener('input', updateMaterials);
        document.getElementById('addVinegar')?.addEventListener('click', () => { vinegarAdded = true; updateMaterials(); toast('Larutan cuka ditambahkan ke beaker.'); });
        document.getElementById('addSoda')?.addEventListener('click', () => { sodaAdded = true; updateMaterials(); toast('Soda kue ditambahkan ke beaker.'); });
        document.getElementById('runChemistry')?.addEventListener('click', () => {
            if (!vinegarAdded || !sodaAdded) { toast('Tambahkan cuka dan soda kue terlebih dahulu.'); return; }
            const acidMoles = (0.83 * (read('vinegarVolume') / 1000)); // 5% w/v vinegar approximation
            const baseMoles = read('bakingSoda') / 84.0066;
            const co2Moles = Math.min(acidMoles, baseMoles);
            const gasMl = co2Moles * 24.0 * 1000; // approximate molar gas volume at room conditions
            scene?.runChemistry?.({ gasMl, vinegar: read('vinegarVolume'), soda: read('bakingSoda') });
            setResults([
                { label: 'PEREAKSI PEMBATAS', value: acidMoles < baseMoles ? 'Asam asetat' : 'Natrium bikarbonat', note: 'Berdasarkan pendekatan jumlah mol 1:1.' },
                { label: 'ESTIMASI CO₂', value: `${gasMl.toFixed(0)} mL`, note: 'Perkiraan volume gas pada kondisi ruang asumsi.' },
                { label: 'STATUS REAKSI', value: 'Berlangsung', note: 'Visualisasi gelembung ditampilkan di beaker.' },
            ], 'Reaksi disimulasikan');
            toast('Reaksi dimulai. Perhatikan pembentukan gelembung.');
        });
        document.getElementById('resetExperiment')?.addEventListener('click', () => { vinegarAdded = false; sodaAdded = false; scene?.resetChemistry?.(); updateMaterials(); setResults([{label:'STATUS',value:'Siap',note:'Beaker telah dibersihkan.'},{label:'BAHAN',value:'0',note:'Belum ada bahan ditambahkan.'},{label:'PENGAMATAN',value:'—',note:'Mulai eksperimen baru.'}], 'Menunggu eksperimen'); });
    }

    if (slug === 'electrical') {
        bindRange('circuitVoltage', 'voltageValue', (v) => `${v} V`);
        bindRange('resistorOne', 'resistorOneValue', (v) => `${v} Ω`);
        bindRange('resistorTwo', 'resistorTwoValue', (v) => `${v} Ω`);
        let circuitType = 'series'; let isOn = false;
        document.querySelectorAll('[data-circuit]').forEach((button) => button.addEventListener('click', () => {
            circuitType = button.dataset.circuit;
            document.querySelectorAll('[data-circuit]').forEach((item) => item.classList.toggle('is-active', item === button));
            isOn = false;
            const runBtn = document.getElementById('runCircuit');
            if (runBtn) runBtn.innerHTML = '<i class="vl-icon vl-icon-power"></i> Tutup sakelar';
            scene?.setCircuit?.({ on: false, type: circuitType });
            setResults([
                { label: 'STATUS', value: 'Terbuka', note: `Konfigurasi ${circuitType === 'series' ? 'seri' : 'paralel'} siap.` },
                { label: 'ARUS', value: '0 A', note: 'Tutup sakelar untuk mengalirkan arus.' },
                { label: 'DAYA', value: '0 W', note: 'Sumber belum menyalurkan daya.' },
            ], 'Konfigurasi diubah');
        }));
        const update = () => scene?.setCircuit?.({ on: isOn, type: circuitType, voltage: read('circuitVoltage'), r1: read('resistorOne'), r2: read('resistorTwo') });
        ['circuitVoltage','resistorOne','resistorTwo'].forEach((id) => document.getElementById(id)?.addEventListener('input', update));
        document.getElementById('runCircuit')?.addEventListener('click', (event) => {
            isOn = !isOn; update();
            const button = event.currentTarget;
            button.innerHTML = isOn ? '<i class="vl-icon vl-icon-power"></i> Buka sakelar' : '<i class="vl-icon vl-icon-power"></i> Tutup sakelar';
            const r1 = read('resistorOne'); const r2 = read('resistorTwo'); const voltage = read('circuitVoltage');
            const total = circuitType === 'series' ? r1 + r2 : (r1 * r2) / (r1 + r2);
            const current = voltage / total; const power = voltage * current;
            setResults([
                { label: 'HAMBATAN TOTAL', value: `${total.toFixed(2)} Ω`, note: `Konfigurasi ${circuitType === 'series' ? 'seri' : 'paralel'}.` },
                { label: 'ARUS TOTAL', value: `${isOn ? current.toFixed(3) : '0.000'} A`, note: 'Arus berdasarkan Hukum Ohm.' },
                { label: 'DAYA TOTAL', value: `${isOn ? power.toFixed(2) : '0.00'} W`, note: 'Daya sumber pada kondisi simulasi.' },
            ], isOn ? 'Sakelar tertutup · arus mengalir' : 'Sakelar terbuka');
            toast(isOn ? 'Sirkuit aktif. Amati aliran elektron dan lampu.' : 'Sirkuit dimatikan.');
        });
        document.getElementById('resetExperiment')?.addEventListener('click', () => { isOn = false; update(); document.getElementById('runCircuit').innerHTML = '<i class="vl-icon vl-icon-power"></i> Tutup sakelar'; setResults([{label:'STATUS',value:'Terbuka',note:'Sakelar belum diaktifkan.'},{label:'ARUS',value:'0 A',note:'Tidak ada arus mengalir.'},{label:'DAYA',value:'0 W',note:'Sumber belum menyalurkan daya.'}], 'Rangkaian direset'); });
        update();
    }

    if (slug === 'biology') {
        bindRange('bioFocus', 'bioFocusValue', (v) => `${v}%`);
        let bioMag = 100;
        let bioStain = 'natural';

        const getBioState = () => ({
            specimen: document.getElementById('bioSpecimen')?.value || 'plant',
            magnification: bioMag,
            focus: read('bioFocus'),
            staining: bioStain,
        });

        const describeOrganelles = (s) => {
            const sharpness = Math.abs(s.focus - 75);
            if (sharpness > 25) return 'Bayangan kabur (atur fokus ke ~75%)';
            if (s.specimen === 'plant') {
                if (s.magnification === 40) return 'Dinding sel & jaringan daun';
                if (s.magnification === 100) return 'Dinding sel, vakuola, kloroplas';
                return s.staining === 'stained'
                    ? 'Nukleus (biru), dinding sel, kloroplas, vakuola'
                    : 'Dinding sel, kloroplas hijau, vakuola sentral';
            }
            if (s.magnification === 40) return 'Lapisan sel epitel pipi';
            if (s.magnification === 100) return s.staining === 'stained' ? 'Membran sel, sitoplasma, nukleus jelas' : 'Membran sel & sitoplasma pucat';
            return s.staining === 'stained'
                ? 'Nukleus biru tua, membran sel, mitokondria'
                : 'Membran sel, nukleus samar, sitoplasma';
        };

        const updateBiology = (showToast = false) => {
            const s = getBioState();
            scene?.setBiology?.(s);
            const totalMag = s.magnification;
            const objMag = s.magnification / 10;
            const sharpness = Math.abs(s.focus - 75);
            const focusNote = sharpness <= 10 ? 'Fokus tajam optimal.' : 'Geser mikrometer mendekati 75% agar tajam.';
            setResults([
                {
                    label: 'JENIS PREPARAT',
                    value: s.specimen === 'plant' ? 'Sel Tumbuhan' : 'Sel Hewan',
                    note: s.specimen === 'plant' ? 'Memiliki dinding sel kaku & kloroplas.' : 'Membran sel fleksibel tanpa dinding sel.',
                },
                {
                    label: 'PERBESARAN TOTAL',
                    value: `${totalMag}×`,
                    note: `Okuler 10× × Objektif ${objMag}× · ${focusNote}`,
                },
                {
                    label: 'ORGANEL TERLIHAT',
                    value: sharpness <= 25 ? (s.magnification >= 400 ? 'Detail Tinggi' : 'Struktur Dasar') : 'Kabur',
                    note: describeOrganelles(s),
                },
            ], sharpness <= 10 ? 'Fokus tajam' : 'Menyesuaikan fokus');
            if (showToast) {
                toast(`Pengamatan ${s.specimen === 'plant' ? 'Sel Tumbuhan' : 'Sel Hewan'} pada perbesaran total ${totalMag}×.`);
            }
        };

        document.getElementById('bioSpecimen')?.addEventListener('change', () => updateBiology(false));
        document.getElementById('bioFocus')?.addEventListener('input', () => updateBiology(false));

        document.querySelectorAll('#bioMagnification [data-mag]').forEach((button) => {
            button.addEventListener('click', () => {
                bioMag = Number(button.dataset.mag || 100);
                document.querySelectorAll('#bioMagnification [data-mag]').forEach((item) => item.classList.toggle('is-active', item === button));
                updateBiology(false);
            });
        });

        document.querySelectorAll('#bioStaining [data-stain]').forEach((button) => {
            button.addEventListener('click', () => {
                bioStain = button.dataset.stain || 'natural';
                document.querySelectorAll('#bioStaining [data-stain]').forEach((item) => item.classList.toggle('is-active', item === button));
                updateBiology(false);
            });
        });

        document.getElementById('runBiology')?.addEventListener('click', () => {
            scene?.runBiology?.(getBioState());
            updateBiology(true);
        });

        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            const spec = document.getElementById('bioSpecimen');
            const focus = document.getElementById('bioFocus');
            if (spec) spec.value = 'plant';
            if (focus) { focus.value = '75'; focus.dispatchEvent(new Event('input', { bubbles: true })); }
            bioMag = 100;
            bioStain = 'natural';
            document.querySelectorAll('#bioMagnification [data-mag]').forEach((item) => item.classList.toggle('is-active', item.dataset.mag === '100'));
            document.querySelectorAll('#bioStaining [data-stain]').forEach((item) => item.classList.toggle('is-active', item.dataset.stain === 'natural'));
            updateBiology(false);
            toast('Pengamatan mikroskop dikembalikan ke setelan awal.');
        });

        updateBiology(false);
    }

    document.querySelectorAll('[data-camera]').forEach((button) => button.addEventListener('click', () => scene?.cameraAction?.(button.dataset.camera)));

    const worksheetKey = `virtulab:worksheet:${slug}`;
    const prediction = document.getElementById('experimentPrediction');
    const conclusion = document.getElementById('experimentConclusion');
    const status = document.getElementById('worksheetStatus');
    try {
        const saved = JSON.parse(localStorage.getItem(worksheetKey) || '{}');
        if (prediction) prediction.value = saved.prediction || '';
        if (conclusion) conclusion.value = saved.conclusion || '';
        if (saved.savedAt && status) status.textContent = `Catatan terakhir disimpan ${saved.savedAt}.`;
    } catch (_) { /* Ignore malformed local browser data. */ }
    document.getElementById('saveWorksheet')?.addEventListener('click', () => {
        const now = new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
        localStorage.setItem(worksheetKey, JSON.stringify({ prediction: prediction?.value || '', conclusion: conclusion?.value || '', savedAt: now }));
        if (status) status.textContent = `Tersimpan pada ${now}.`;
        toast('Catatan eksperimen berhasil disimpan di browser ini.');
    });
})();

function createLabScene(container, type, callbacks) {
    const width = Math.max(container.clientWidth, 320);
    const height = Math.max(container.clientHeight, 300);
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#dde8e3');
    scene.fog = new THREE.Fog('#dde8e3', 14, 26);

    const camera = new THREE.PerspectiveCamera(28, width / height, 0.1, 100);
    const baseTarget = new THREE.Vector3(0, 1.55, 0);
    let zoomDistance = 10.2;
    let parallaxX = 0;
    let parallaxY = 0;
    let targetParallaxX = 0;
    let targetParallaxY = 0;

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(width, height);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    renderer.domElement.setAttribute('aria-label', 'Ruang laboratorium interaktif realistis');
    container.appendChild(renderer.domElement);

    // Procedural studio environment map so glass, chrome, and brass reflect realistically
    const pmrem = new THREE.PMREMGenerator(renderer);
    const envScene = new THREE.Scene();
    envScene.background = new THREE.Color('#cfdcd6');
    const softbox1 = new THREE.Mesh(new THREE.PlaneGeometry(10, 6), new THREE.MeshBasicMaterial({ color: 0xffffff, side: THREE.DoubleSide }));
    softbox1.position.set(-4, 6, 4);
    softbox1.lookAt(0, 0, 0);
    envScene.add(softbox1);
    const softbox2 = new THREE.Mesh(new THREE.PlaneGeometry(8, 5), new THREE.MeshBasicMaterial({ color: 0xdff5ee, side: THREE.DoubleSide }));
    softbox2.position.set(5, 4, -3);
    softbox2.lookAt(0, 0, 0);
    envScene.add(softbox2);
    scene.environment = pmrem.fromScene(envScene, 0.04).texture;
    pmrem.dispose();

    // Lighting: warm window key light, cool sky hemisphere, subtle rim light
    scene.add(new THREE.HemisphereLight(0xf6fffc, 0x6f8279, 1.55));
    const keyLight = new THREE.DirectionalLight(0xfff5e6, 2.7);
    keyLight.position.set(-4.2, 8.2, 5.5);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(2048, 2048);
    keyLight.shadow.camera.near = 1;
    keyLight.shadow.camera.far = 22;
    keyLight.shadow.camera.left = -4.8;
    keyLight.shadow.camera.right = 4.8;
    keyLight.shadow.camera.top = 4.5;
    keyLight.shadow.camera.bottom = -3.5;
    keyLight.shadow.bias = -0.0004;
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xbbe6da, 0.9);
    rimLight.position.set(4.5, 4.5, -4);
    scene.add(rimLight);

    // Procedural CanvasTextures for realistic surfaces
    const makeTexture = (w, h, drawFn) => {
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        drawFn(canvas.getContext('2d'), w, h);
        const tex = new THREE.CanvasTexture(canvas);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    };

    const epoxyTex = makeTexture(512, 512, (ctx, w, h) => {
        ctx.fillStyle = '#334245';
        ctx.fillRect(0, 0, w, h);
        for (let i = 0; i < 1800; i++) {
            const x = Math.random() * w;
            const y = Math.random() * h;
            ctx.fillStyle = Math.random() > 0.5 ? 'rgba(255,255,255,0.025)' : 'rgba(0,0,0,0.04)';
            ctx.fillRect(x, y, 2, 2);
        }
        ctx.strokeStyle = 'rgba(188, 228, 214, 0.08)';
        ctx.lineWidth = 1;
        for (let x = 0; x < w; x += 64) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
        }
    });

    const oakTex = makeTexture(512, 256, (ctx, w, h) => {
        ctx.fillStyle = '#b99672';
        ctx.fillRect(0, 0, w, h);
        for (let y = 0; y < h; y += 3) {
            ctx.fillStyle = `rgba(92, 62, 34, ${0.04 + Math.random() * 0.08})`;
            ctx.fillRect(0, y, w, 1.5);
        }
    });

    const tileTex = makeTexture(512, 256, (ctx, w, h) => {
        ctx.fillStyle = '#e5eee9';
        ctx.fillRect(0, 0, w, h);
        ctx.strokeStyle = 'rgba(140, 168, 158, 0.22)';
        ctx.lineWidth = 2;
        for (let x = 0; x <= w; x += 64) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
        }
        for (let y = 0; y <= h; y += 64) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(w, y);
            ctx.stroke();
        }
    });

    const beakerScaleTex = makeTexture(512, 256, (ctx, w, h) => {
        ctx.clearRect(0, 0, w, h);
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.85)';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
        ctx.font = 'bold 16px sans-serif';
        [50, 100, 150, 200].forEach((ml, idx) => {
            const y = h - 42 - idx * 44;
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(210, y);
            ctx.lineTo(255, y);
            ctx.stroke();
            ctx.fillText(`${ml}`, 262, y + 5);
        });
        ctx.font = 'bold 13px sans-serif';
        ctx.fillText('BOROSILICATE 250 mL', 180, 38);
    });

    const labelTex = (title, subtitle, accent) =>
        makeTexture(256, 160, (ctx, w, h) => {
            ctx.fillStyle = '#f8f6f0';
            ctx.fillRect(0, 0, w, h);
            ctx.fillStyle = accent;
            ctx.fillRect(0, 0, w, 24);
            ctx.strokeStyle = '#c5bfb2';
            ctx.lineWidth = 4;
            ctx.strokeRect(4, 4, w - 8, h - 8);
            ctx.fillStyle = '#1b3134';
            ctx.font = 'bold 26px sans-serif';
            ctx.fillText(title, 22, 74);
            ctx.fillStyle = '#556c6d';
            ctx.font = 'bold 17px sans-serif';
            ctx.fillText(subtitle, 22, 108);
        });

    const breadboardTex = makeTexture(512, 256, (ctx, w, h) => {
        ctx.fillStyle = '#f2efe6';
        ctx.fillRect(0, 0, w, h);
        ctx.fillStyle = '#d3594a';
        ctx.fillRect(24, 24, w - 48, 4);
        ctx.fillStyle = '#3b7399';
        ctx.fillRect(24, h - 28, w - 48, 4);
        ctx.fillStyle = '#d9d3c3';
        ctx.fillRect(20, h / 2 - 6, w - 40, 12);
        ctx.fillStyle = '#2d3b38';
        for (let x = 38; x < w - 30; x += 16) {
            for (const y of [44, 62, 80, 98, 152, 170, 188, 206]) {
                ctx.fillRect(x, y, 5, 5);
            }
        }
    });

    const mat = (color, roughness = 0.55, metalness = 0.08) => new THREE.MeshStandardMaterial({ color, roughness, metalness });
    const epoxyMat = new THREE.MeshStandardMaterial({ map: epoxyTex, roughness: 0.32, metalness: 0.08 });
    const oakMat = new THREE.MeshStandardMaterial({ map: oakTex, roughness: 0.58, metalness: 0.02 });
    const darkMetal = mat('#324244', 0.34, 0.72);
    const steel = mat('#c8d4d0', 0.2, 0.88);
    const brass = mat('#cfa463', 0.26, 0.82);
    const glass = new THREE.MeshPhysicalMaterial({
        color: '#e8f7f4',
        transparent: true,
        opacity: 0.3,
        roughness: 0.05,
        metalness: 0.02,
        transmission: 0.55,
        ior: 1.47,
        thickness: 0.15,
        envMapIntensity: 1.3,
    });

    // Real lab bench: chemical-resistant epoxy top + solid oak frame + tiled backsplash
    const bench = addBox(scene, [0, 1.14, 0], [6.8, 0.18, 2.8], epoxyMat, true);
    bench.receiveShadow = true;
    addBox(scene, [0, 0.99, 0], [6.76, 0.12, 2.76], oakMat, true);
    const backsplash = new THREE.Mesh(new THREE.PlaneGeometry(18, 9), new THREE.MeshStandardMaterial({ map: tileTex, roughness: 0.75 }));
    backsplash.position.set(0, 3.0, -2.5);
    backsplash.receiveShadow = true;
    scene.add(backsplash);

    const interactive = [];
    const object = (mesh, name) => {
        mesh.userData.objectName = name;
        interactive.push(mesh);
        scene.add(mesh);
        return mesh;
    };
    const group = (name) => {
        const g = new THREE.Group();
        g.userData.objectName = name;
        interactive.push(g);
        scene.add(g);
        return g;
    };
    const addOn = (parent, geometry, material, pos, cast = true) => {
        const m = new THREE.Mesh(geometry, material);
        m.position.set(...pos);
        m.castShadow = cast;
        m.receiveShadow = true;
        parent.add(m);
        return m;
    };

    const state = {
        projectile: null,
        trajectory: null,
        beakerLiquid: null,
        sodaPowder: null,
        bubbles: [],
        reaction: false,
        switchOn: false,
        resistorMeshes: [],
        lampMaterial: null,
        lampLight: null,
        selected: null,
    };

    if (type === 'physics') {
        const base = group('Peluncur proyektil');
        base.position.set(-1.7, 1.29, 0.1);
        addOn(base, new THREE.BoxGeometry(1.5, 0.12, 0.85), darkMetal, [0, 0, 0]);
        for (const [fx, fz] of [[-0.6, -0.32], [0.6, -0.32], [-0.6, 0.32], [0.6, 0.32]]) {
            addOn(base, new THREE.CylinderGeometry(0.07, 0.08, 0.05, 16), mat('#1e2425', 0.8, 0), [fx, -0.07, fz]);
        }
        const rail = addOn(base, new THREE.CylinderGeometry(0.08, 0.08, 1.65, 28), steel, [0, 0.28, -0.08]);
        rail.rotation.z = -Math.PI / 5;
        const rail2 = addOn(base, new THREE.CylinderGeometry(0.08, 0.08, 1.65, 28), steel, [0, 0.28, 0.12]);
        rail2.rotation.z = -Math.PI / 5;
        state.physicsRails = [rail, rail2];
        const hinge = addOn(base, new THREE.CylinderGeometry(0.18, 0.18, 0.44, 28), darkMetal, [-0.26, 0.08, 0.02]);
        hinge.rotation.x = Math.PI / 2;
        addOn(base, new THREE.TorusGeometry(0.24, 0.025, 12, 32, Math.PI / 2), brass, [-0.26, 0.08, 0.25]);
        addOn(base, new THREE.SphereGeometry(0.12, 24, 16), brass, [0.34, 0.3, 0.34]);

        const ball = new THREE.Mesh(
            new THREE.SphereGeometry(0.14, 36, 24),
            new THREE.MeshStandardMaterial({ color: '#e6eeec', roughness: 0.12, metalness: 0.92, envMapIntensity: 1.4 })
        );
        ball.position.set(-1.35, 1.98, 0.1);
        ball.castShadow = true;
        state.projectile = ball;
        object(ball, 'Bola baja');

        const target = group('Target pengamatan');
        target.position.set(2.15, 1.24, 0.1);
        addOn(target, new THREE.CylinderGeometry(0.22, 0.26, 0.06, 28), darkMetal, [0, 0.03, 0]);
        addOn(target, new THREE.CylinderGeometry(0.045, 0.045, 0.56, 20), steel, [0, 0.32, 0]);
        addOn(target, new THREE.CylinderGeometry(0.36, 0.36, 0.06, 36), mat('#c89a56', 0.4, 0.2), [0, 0.6, 0]);
        addOn(target, new THREE.TorusGeometry(0.23, 0.022, 10, 36), mat('#fff6e5', 0.3, 0), [0, 0.64, 0]);

        state.trajectory = new THREE.Line(
            new THREE.BufferGeometry(),
            new THREE.LineBasicMaterial({ color: '#4ad0ac', transparent: true, opacity: 0.95 })
        );
        scene.add(state.trajectory);
    }

    if (type === 'chemistry') {
        const rack = group('Rak bahan kimia');
        rack.position.set(-1.55, 1.24, 0.05);
        addBox(scene, [-1.55, 1.27, 0.05], [1.55, 0.07, 0.78], oakMat, true);

        const bottle = (parent, x, liquidColor, title, sub, accent) => {
            const b = new THREE.Group();
            b.position.set(x, 0.06, 0);
            parent.add(b);
            addOn(b, new THREE.CylinderGeometry(0.2, 0.22, 0.68, 28), glass, [0, 0.36, 0]);
            addOn(b, new THREE.CylinderGeometry(0.18, 0.19, 0.42, 24), new THREE.MeshPhysicalMaterial({ color: liquidColor, transparent: true, opacity: 0.78, roughness: 0.12 }), [0, 0.24, 0], false);
            const label = new THREE.Mesh(
                new THREE.CylinderGeometry(0.205, 0.215, 0.3, 28, 1, true, -0.9, 1.8),
                new THREE.MeshStandardMaterial({ map: labelTex(title, sub, accent), roughness: 0.75 })
            );
            label.position.set(0, 0.35, 0);
            b.add(label);
            addOn(b, new THREE.CylinderGeometry(0.08, 0.08, 0.16, 20), glass, [0, 0.76, 0]);
            addOn(b, new THREE.CylinderGeometry(0.095, 0.095, 0.1, 20), mat('#2b3638', 0.45, 0.1), [0, 0.87, 0]);
            b.userData.objectName = `${title} (${sub})`;
            interactive.push(b);
            return b;
        };
        state.vinegarBottle = bottle(rack, -0.45, '#a8d9ea', 'CH3COOH', 'Cuka 5%', '#3b82a6');
        state.sodaBottle = bottle(rack, 0.45, '#efe4cc', 'NaHCO3', 'Soda Kue', '#b98842');

        const beaker = group('Beaker Pyrex 250 mL');
        beaker.position.set(0.85, 1.24, 0.1);
        addOn(beaker, new THREE.CylinderGeometry(0.47, 0.4, 0.98, 48, 1, true), glass, [0, 0.51, 0], false);
        const graduations = new THREE.Mesh(
            new THREE.CylinderGeometry(0.465, 0.4, 0.82, 48, 1, true),
            new THREE.MeshBasicMaterial({ map: beakerScaleTex, transparent: true, depthWrite: false, side: THREE.DoubleSide })
        );
        graduations.position.set(0, 0.5, 0);
        beaker.add(graduations);
        addOn(beaker, new THREE.TorusGeometry(0.465, 0.032, 12, 48), glass, [0, 1.0, 0]);
        addOn(beaker, new THREE.CylinderGeometry(0.4, 0.4, 0.06, 40), glass, [0, 0.04, 0], false);
        state.beakerLiquid = addOn(
            beaker,
            new THREE.CylinderGeometry(0.38, 0.38, 0.25, 40),
            new THREE.MeshPhysicalMaterial({ color: '#9ed5e3', transparent: true, opacity: 0.78, roughness: 0.08, transmission: 0.6 }),
            [0, 0.2, 0],
            false
        );
        state.beakerLiquid.visible = false;
        state.sodaPowder = addOn(
            beaker,
            new THREE.ConeGeometry(0.24, 0.14, 24),
            mat('#f5f2e8', 0.9, 0),
            [0, 0.13, 0],
            false
        );
        state.sodaPowder.visible = false;
        state.beaker = beaker;
        const stir = addOn(beaker, new THREE.CylinderGeometry(0.022, 0.022, 0.88, 16), glass, [0.58, 0.47, 0.1]);
        stir.rotation.z = -0.35;
        stir.userData.objectName = 'Batang pengaduk kaca';
        interactive.push(stir);

        state.bubbles = [];
        for (let i = 0; i < 22; i++) {
            const bubble = new THREE.Mesh(
                new THREE.SphereGeometry(0.022 + Math.random() * 0.024, 12, 10),
                new THREE.MeshPhysicalMaterial({ color: '#ffffff', transparent: true, opacity: 0.85, roughness: 0.05 })
            );
            bubble.visible = false;
            bubble.position.set(0.85 + (Math.random() - 0.5) * 0.54, 1.48 + Math.random() * 0.35, 0.1 + (Math.random() - 0.5) * 0.48);
            scene.add(bubble);
            state.bubbles.push(bubble);
        }
    }

    if (type === 'electrical') {
        const board = group('Papan Breadboard');
        board.position.set(0, 1.26, 0.05);
        addOn(board, new THREE.BoxGeometry(3.2, 0.14, 1.75), new THREE.MeshStandardMaterial({ map: breadboardTex, roughness: 0.55 }), [0, 0, 0]);

        const resistor = (x, label, bands) => {
            const g = new THREE.Group();
            g.position.set(x, 0.15, 0);
            board.add(g);
            g.userData.objectName = `Resistor ${label}`;
            addOn(g, new THREE.CylinderGeometry(0.095, 0.095, 0.36, 24), mat('#dfc08c', 0.45, 0.05), [0, 0.08, 0]).rotation.z = Math.PI / 2;
            for (const z of [-0.26, 0.26]) {
                const lead = addOn(g, new THREE.CylinderGeometry(0.018, 0.018, 0.38, 12), steel, [z, 0.08, 0]);
                lead.rotation.z = Math.PI / 2;
            }
            for (let n = 0; n < 3; n++) {
                const band = addOn(g, new THREE.CylinderGeometry(0.102, 0.102, 0.028, 24), mat(bands[n], 0.4, 0), [-0.09 + n * 0.09, 0.08, 0]);
                band.rotation.z = Math.PI / 2;
            }
            interactive.push(g);
            return g;
        };
        state.resistorMeshes = [
            resistor(-0.7, 'R1', ['#6b4226', '#222222', '#b93829']),
            resistor(0.6, 'R2', ['#b93829', '#b93829', '#6b4226']),
        ];

        const battery = group('Catu Daya DC');
        battery.position.set(-2.15, 1.26, 0.28);
        addOn(battery, new THREE.BoxGeometry(0.74, 0.42, 0.48), darkMetal, [0, 0.15, 0]);
        addOn(battery, new THREE.CylinderGeometry(0.06, 0.06, 0.09, 16), mat('#2b3334', 0.4, 0.6), [-0.18, 0.4, 0.1]);
        addOn(battery, new THREE.CylinderGeometry(0.06, 0.06, 0.09, 16), mat('#c84e40', 0.4, 0.3), [0.18, 0.4, 0.1]);

        const lamp = group('Lampu Pijar');
        lamp.position.set(2.15, 1.26, 0.28);
        addOn(lamp, new THREE.CylinderGeometry(0.14, 0.19, 0.24, 24), brass, [0, 0.12, 0]);
        state.lampMaterial = new THREE.MeshPhysicalMaterial({
            color: '#fff6d6',
            emissive: '#000000',
            emissiveIntensity: 0.1,
            roughness: 0.08,
            transparent: true,
            opacity: 0.88,
        });
        addOn(lamp, new THREE.SphereGeometry(0.23, 28, 20), state.lampMaterial, [0, 0.4, 0]);
        state.lampLight = new THREE.PointLight(0xffdf80, 0, 5);
        state.lampLight.position.set(2.15, 1.75, 0.28);
        scene.add(state.lampLight);

        state.wires = [];
        const wire = (points, color) => {
            const curve = new THREE.CatmullRomCurve3(points.map((p) => new THREE.Vector3(...p)));
            const mesh = new THREE.Mesh(
                new THREE.TubeGeometry(curve, 36, 0.026, 10, false),
                new THREE.MeshStandardMaterial({ color, roughness: 0.38, metalness: 0.05 })
            );
            mesh.castShadow = true;
            scene.add(mesh);
            state.wires.push(mesh);
        };
        wire([[-2.0, 1.72, 0.32], [-1.7, 1.96, 0.25], [-1.25, 1.82, 0.1], [-0.9, 1.56, 0.05]], '#c45245');
        wire([[0.85, 1.56, 0.05], [1.35, 1.88, 0.15], [1.85, 1.74, 0.28], [2.15, 1.6, 0.28]], '#3e7794');
        wire([[2.15, 1.6, 0.28], [2.5, 1.72, 0.55], [2.2, 1.4, -0.65], [-2.15, 1.4, -0.55]], '#c45245');

        state.electronDots = [];
        for (let i = 0; i < 14; i++) {
            const dot = new THREE.Mesh(new THREE.SphereGeometry(0.036, 12, 10), new THREE.MeshBasicMaterial({ color: '#9df0cf' }));
            dot.visible = false;
            scene.add(dot);
            state.electronDots.push(dot);
        }
    } else if (type === 'biology') {
        const microscope = group('Mikroskop Cahaya');
        microscope.position.set(-1.15, 1.16, 0.05);

        // Base & illuminator
        addOn(microscope, new THREE.BoxGeometry(1.45, 0.16, 1.85), darkMetal, [0, 0.08, 0]);
        addOn(microscope, new THREE.CylinderGeometry(0.26, 0.3, 0.14, 24), brass, [0, 0.21, 0.32]);
        const lampGlowMat = new THREE.MeshStandardMaterial({
            color: '#fff6d8',
            emissive: '#ffe9a8',
            emissiveIntensity: 1.4,
            roughness: 0.2,
        });
        addOn(microscope, new THREE.CylinderGeometry(0.18, 0.18, 0.04, 24), lampGlowMat, [0, 0.29, 0.32]);
        const bioLight = new THREE.PointLight(0xeefcf6, 2.2, 4);
        bioLight.position.set(-1.15, 1.65, 0.37);
        scene.add(bioLight);

        // Curved arm & body tube
        addOn(microscope, new THREE.BoxGeometry(0.24, 1.55, 0.32), mat('#e7eeec', 0.28, 0.15), [0, 0.92, -0.58]);
        addOn(microscope, new THREE.BoxGeometry(0.24, 0.22, 0.96), mat('#e7eeec', 0.28, 0.15), [0, 1.62, -0.15]);

        // Eyepiece (Okuler)
        const head = addOn(microscope, new THREE.CylinderGeometry(0.13, 0.16, 0.48, 24), darkMetal, [0, 1.88, 0.22]);
        head.rotation.x = 0.38;
        addOn(microscope, new THREE.CylinderGeometry(0.105, 0.105, 0.18, 24), steel, [0, 2.1, 0.31]).rotation.x = 0.38;

        // Revolving nosepiece & objective lenses
        const nosepiece = group('Lensa Objektif');
        nosepiece.position.set(0, 1.45, 0.32);
        addOn(nosepiece, new THREE.CylinderGeometry(0.24, 0.22, 0.1, 24), darkMetal, [0, 0, 0]);
        addOn(nosepiece, new THREE.CylinderGeometry(0.055, 0.045, 0.28, 16), steel, [0, -0.18, 0]);
        addOn(nosepiece, new THREE.CylinderGeometry(0.055, 0.045, 0.34, 16), brass, [0.14, -0.18, -0.06]).rotation.z = -0.35;
        addOn(nosepiece, new THREE.CylinderGeometry(0.055, 0.045, 0.22, 16), steel, [-0.14, -0.15, -0.06]).rotation.z = 0.35;
        microscope.add(nosepiece);
        state.bioNosepiece = nosepiece;

        // Stage & slide
        const stage = group('Meja Preparat');
        stage.position.set(0, 0.85, 0.26);
        addOn(stage, new THREE.BoxGeometry(1.05, 0.08, 0.95), darkMetal, [0, 0, 0]);
        addOn(stage, new THREE.BoxGeometry(0.68, 0.025, 0.26), glass, [0, 0.055, 0.06]);
        state.bioSlideSample = addOn(stage, new THREE.CylinderGeometry(0.11, 0.11, 0.015, 20), mat('#6abf82', 0.25, 0), [0, 0.072, 0.06]);
        microscope.add(stage);
        state.bioStage = stage;

        // Focus knob
        const knob = addOn(microscope, new THREE.CylinderGeometry(0.13, 0.13, 0.36, 20), steel, [0, 0.72, -0.58]);
        knob.rotation.z = Math.PI / 2;
        state.bioKnob = knob;

        // Illuminated Specimen Lens View (right side of workbench)
        const lensGroup = group('Tampilan Lensa Okuler');
        lensGroup.position.set(1.45, 2.25, 0.08);
        addOn(lensGroup, new THREE.TorusGeometry(1.02, 0.065, 18, 48), darkMetal, [0, 0, 0]);
        const fieldMat = new THREE.MeshBasicMaterial({ color: '#eefaf3' });
        const fieldDisc = new THREE.Mesh(new THREE.CircleGeometry(0.99, 48), fieldMat);
        fieldDisc.position.z = -0.01;
        lensGroup.add(fieldDisc);
        state.bioFieldMat = fieldMat;

        const cellCluster = new THREE.Group();
        cellCluster.position.z = 0.02;
        lensGroup.add(cellCluster);
        state.bioCellCluster = cellCluster;

        // Plant cell meshes (rectangular wall, vacuole, nucleus, chloroplasts)
        const plantGroup = new THREE.Group();
        const wallMat = new THREE.MeshStandardMaterial({ color: '#2b7a4b', roughness: 0.4, transparent: true, opacity: 0.92 });
        const cytoMat = new THREE.MeshBasicMaterial({ color: '#bfead0', transparent: true, opacity: 0.78 });
        const vacuoleMat = new THREE.MeshBasicMaterial({ color: '#d7f3fc', transparent: true, opacity: 0.85 });
        const plantNucleusMat = new THREE.MeshBasicMaterial({ color: '#457b65', transparent: true, opacity: 0.9 });

        const wallFrame = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.86, 0.04), wallMat);
        const cytoPlate = new THREE.Mesh(new THREE.BoxGeometry(1.04, 0.72, 0.05), cytoMat);
        const vacuole = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.42, 0.06), vacuoleMat);
        vacuole.position.set(-0.1, 0.02, 0.01);
        const plantNucleus = new THREE.Mesh(new THREE.CircleGeometry(0.13, 24), plantNucleusMat);
        plantNucleus.position.set(0.32, 0.16, 0.03);
        plantGroup.add(wallFrame, cytoPlate, vacuole, plantNucleus);

        const chloroMat = new THREE.MeshBasicMaterial({ color: '#1f8a4c', transparent: true, opacity: 0.95 });
        [[-0.36, 0.22], [-0.38, -0.18], [0.12, -0.24], [0.34, -0.16], [-0.08, 0.27], [0.22, 0.25]].forEach(([cx, cy]) => {
            const ch = new THREE.Mesh(new THREE.CircleGeometry(0.06, 16), chloroMat);
            ch.scale.set(1.3, 0.8, 1);
            ch.position.set(cx, cy, 0.03);
            plantGroup.add(ch);
        });
        cellCluster.add(plantGroup);
        state.bioPlantGroup = plantGroup;
        state.bioPlantNucleusMat = plantNucleusMat;

        // Animal cell meshes (flexible membrane, nucleus, mitochondria)
        const animalGroup = new THREE.Group();
        const membraneMat = new THREE.MeshBasicMaterial({ color: '#f3d6dc', transparent: true, opacity: 0.82 });
        const membraneRingMat = new THREE.MeshBasicMaterial({ color: '#c46c7f', transparent: true, opacity: 0.9 });
        const animalNucleusMat = new THREE.MeshBasicMaterial({ color: '#9c4c63', transparent: true, opacity: 0.85 });

        const membrane = new THREE.Mesh(new THREE.CircleGeometry(0.52, 32), membraneMat);
        membrane.scale.set(1.18, 0.92, 1);
        const membraneRing = new THREE.Mesh(new THREE.RingGeometry(0.50, 0.54, 32), membraneRingMat);
        membraneRing.scale.set(1.18, 0.92, 1);
        membraneRing.position.z = 0.01;
        const animalNucleus = new THREE.Mesh(new THREE.CircleGeometry(0.16, 24), animalNucleusMat);
        animalNucleus.position.set(-0.04, 0.03, 0.02);
        animalGroup.add(membrane, membraneRing, animalNucleus);

        const mitoMat = new THREE.MeshBasicMaterial({ color: '#d97b54', transparent: true, opacity: 0.85 });
        [[0.26, 0.14], [-0.28, -0.16], [0.18, -0.22], [-0.24, 0.22]].forEach(([mx, my]) => {
            const mito = new THREE.Mesh(new THREE.CircleGeometry(0.045, 14), mitoMat);
            mito.scale.set(1.5, 0.75, 1);
            mito.position.set(mx, my, 0.02);
            animalGroup.add(mito);
        });
        animalGroup.visible = false;
        cellCluster.add(animalGroup);
        state.bioAnimalGroup = animalGroup;
        state.bioAnimalNucleusMat = animalNucleusMat;
        state.bioMembraneMat = membraneMat;
        state.bioMembraneRingMat = membraneRingMat;
    }

    const updateCamera = () => {
        zoomDistance = THREE.MathUtils.clamp(zoomDistance, 7.2, 13.5);
        camera.position.set(
            baseTarget.x + parallaxX * 0.75,
            baseTarget.y + 2.25 + parallaxY * 0.35,
            baseTarget.z + zoomDistance
        );
        camera.lookAt(baseTarget);
    };
    updateCamera();

    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();
    const findNamedRoot = (node) => {
        let current = node;
        while (current && !current.userData.objectName) current = current.parent;
        return current;
    };

    renderer.domElement.addEventListener('pointermove', (event) => {
        const rect = renderer.domElement.getBoundingClientRect();
        const nx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = -((event.clientY - rect.top) / rect.height) * 2 + 1;
        targetParallaxX = nx * 0.7;
        targetParallaxY = ny * 0.4;
    });

    renderer.domElement.addEventListener('pointerleave', () => {
        targetParallaxX = 0;
        targetParallaxY = 0;
    });

    renderer.domElement.addEventListener('click', (event) => {
        const rect = renderer.domElement.getBoundingClientRect();
        pointer.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        pointer.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);
        const hit = raycaster.intersectObjects(interactive, true)[0];
        if (!hit) return;

        const selected = findNamedRoot(hit.object) || hit.object;
        const name = selected.userData.objectName || 'Peralatan';
        callbacks.onSelect?.(name);

        if (type === 'chemistry' && selected === state.vinegarBottle) {
            document.getElementById('addVinegar')?.click();
        } else if (type === 'chemistry' && selected === state.sodaBottle) {
            document.getElementById('addSoda')?.click();
        } else if (type === 'physics') {
            document.getElementById('physicsAngle')?.focus();
            callbacks.onToast?.(`${name} dipilih. Atur kecepatan atau sudut di panel kanan.`);
        } else if (type === 'electrical') {
            if (name.includes('R1')) document.getElementById('resistorOne')?.focus();
            else if (name.includes('R2')) document.getElementById('resistorTwo')?.focus();
            callbacks.onToast?.(`${name} dipilih. Ubah nilai atau konfigurasi di panel kanan.`);
        } else if (type === 'biology') {
            document.getElementById('bioFocus')?.focus();
            callbacks.onToast?.(`${name} dipilih. Atur perbesaran atau fokus mikrometer di panel kanan.`);
        }
    });

    const resize = () => {
        const w = container.clientWidth;
        const h = container.clientHeight;
        if (!w || !h) return;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    const observer = new ResizeObserver(resize);
    observer.observe(container);

    const clock = new THREE.Clock();
    let projectileAnimation = null;
    let reactionStart = 0;
    const animate = () => {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        parallaxX += (targetParallaxX - parallaxX) * 0.08;
        parallaxY += (targetParallaxY - parallaxY) * 0.08;
        updateCamera();

        if (projectileAnimation) {
            const a = projectileAnimation;
            const sec = Math.min(a.time, (t - a.start) * 1.4);
            const rad = (a.angle * Math.PI) / 180;
            const x = a.speed * Math.cos(rad) * sec;
            const y = a.speed * Math.sin(rad) * sec - 0.5 * a.gravity * sec * sec;
            state.projectile.position.set(-1.35 + x * 0.3, 1.98 + Math.max(y * 0.3, -1.55), 0.1);
            if (sec >= a.time) projectileAnimation = null;
        }
        if (type === 'chemistry' && state.reaction) {
            state.bubbles.forEach((b, i) => {
                b.visible = true;
                b.position.y = 1.46 + ((t * 0.58 + i * 0.17) % 1.15);
                b.position.x = 0.85 + Math.sin(t * 2 + i) * 0.22;
                b.material.opacity = 0.5 + Math.sin(t * 4 + i) * 0.28;
            });
            if (t - reactionStart > 7) state.reaction = false;
        }
        if (type === 'electrical' && state.switchOn) {
            state.electronDots.forEach((dot, i) => {
                dot.visible = true;
                const p = (t * 0.22 + i / state.electronDots.length) % 1;
                dot.position.set(-2.0 + p * 4.15, 1.82 + Math.sin(p * Math.PI * 2) * 0.12, 0.28 + Math.cos(p * Math.PI * 2) * 0.35);
            });
        } else if (type === 'electrical') {
            state.electronDots.forEach((d) => { d.visible = false; });
        }
        renderer.render(scene, camera);
    };
    animate();
    requestAnimationFrame(() => callbacks.onReady?.());

    return {
        resize,
        cameraAction(action) {
            if (action === 'reset') zoomDistance = 10.2;
            if (action === 'zoom-in') zoomDistance -= 0.9;
            if (action === 'zoom-out') zoomDistance += 0.9;
            updateCamera();
        },
        setPhysics(params) {
            if (type !== 'physics') return;
            const rad = (params.angle * Math.PI) / 180;
            state.physicsRails?.forEach((rail) => { rail.rotation.z = -rad; });
            state.projectile.position.set(-1.35, 1.98, 0.1);
            const pts = [];
            const time = (2 * params.speed * Math.sin(rad)) / params.gravity;
            for (let i = 0; i <= 45; i++) {
                const t = (time * i) / 45;
                pts.push(new THREE.Vector3(-1.35 + params.speed * Math.cos(rad) * t * 0.3, 1.98 + (params.speed * Math.sin(rad) * t - 0.5 * params.gravity * t * t) * 0.3, 0.1));
            }
            state.trajectory.geometry.dispose();
            state.trajectory.geometry = new THREE.BufferGeometry().setFromPoints(pts);
            state.trajectory.visible = true;
        },
        animateProjectile(params) {
            if (type !== 'physics') return;
            this.setPhysics(params);
            state.projectile.position.set(-1.35, 1.98, 0.1);
            projectileAnimation = { ...params, start: clock.getElapsedTime() };
        },
        resetPhysics() {
            if (type !== 'physics') return;
            projectileAnimation = null;
            state.projectile.position.set(-1.35, 1.98, 0.1);
        },
        setChemistryMaterials(params) {
            if (type !== 'chemistry') return;
            state.beakerLiquid.scale.y = params.vinegar ? Math.max(0.6, params.volume / 35) : 0.01;
            state.beakerLiquid.visible = params.vinegar;
            state.beakerLiquid.material.color.set(params.vinegar ? '#9bcbd4' : '#d8ece7');
            if (state.sodaPowder) {
                state.sodaPowder.visible = Boolean(params.soda);
                const s = 0.65 + Math.min(params.mass / 8, 1) * 0.55;
                state.sodaPowder.scale.set(s, s, s);
            }
        },
        runChemistry() {
            if (type !== 'chemistry') return;
            state.reaction = true;
            reactionStart = clock.getElapsedTime();
            state.beakerLiquid.material.color.set('#d5e8dc');
            if (state.sodaPowder) state.sodaPowder.visible = false;
        },
        resetChemistry() {
            if (type !== 'chemistry') return;
            state.reaction = false;
            state.beakerLiquid.visible = false;
            state.beakerLiquid.scale.y = 1;
            if (state.sodaPowder) state.sodaPowder.visible = false;
            state.bubbles.forEach((b) => { b.visible = false; });
        },
        setCircuit(params) {
            if (type !== 'electrical') return;
            state.switchOn = params.on;
            state.lampMaterial.emissive.set(params.on ? '#ffcf54' : '#000000');
            state.lampMaterial.emissiveIntensity = params.on ? 3.2 : 0.1;
            state.lampMaterial.color.set(params.on ? '#fff6cf' : '#e8e4ce');
            if (state.lampLight) state.lampLight.intensity = params.on ? 7 : 0;
        },
        setBiology(params) {
            if (type !== 'biology') return;
            const isPlant = params.specimen === 'plant';
            const isStained = params.staining === 'stained';
            const mag = Number(params.magnification || 100);
            const focus = Number(params.focus ?? 75);

            if (state.bioPlantGroup) state.bioPlantGroup.visible = isPlant;
            if (state.bioAnimalGroup) state.bioAnimalGroup.visible = !isPlant;

            if (state.bioStage) {
                state.bioStage.position.y = 0.78 + (focus / 100) * 0.16;
            }
            if (state.bioKnob) {
                state.bioKnob.rotation.x = (focus / 100) * Math.PI * 1.5;
            }
            if (state.bioNosepiece) {
                state.bioNosepiece.rotation.y = mag === 40 ? -0.45 : mag === 400 ? 0.45 : 0;
            }
            if (state.bioCellCluster) {
                const zoomScale = mag === 40 ? 0.56 : mag === 400 ? 1.24 : 0.88;
                const blurOffset = Math.abs(focus - 75) / 100;
                const s = zoomScale * (1 + blurOffset * 0.18);
                state.bioCellCluster.scale.set(s, s, 1);
            }
            if (state.bioFieldMat) {
                state.bioFieldMat.color.set(isStained ? '#e2eefc' : '#eefaf3');
            }
            if (state.bioSlideSample) {
                state.bioSlideSample.material.color.set(isStained ? '#3d7cd4' : isPlant ? '#6abf82' : '#e0a4b0');
            }
            const sharpnessOpacity = Math.max(0.28, 1 - Math.abs(focus - 75) / 85);
            if (state.bioPlantNucleusMat) {
                state.bioPlantNucleusMat.color.set(isStained ? '#1d4ed8' : '#457b65');
                state.bioPlantNucleusMat.opacity = sharpnessOpacity;
            }
            if (state.bioAnimalNucleusMat) {
                state.bioAnimalNucleusMat.color.set(isStained ? '#1e40af' : '#9c4c63');
                state.bioAnimalNucleusMat.opacity = sharpnessOpacity;
            }
            if (state.bioMembraneMat) {
                state.bioMembraneMat.color.set(isStained ? '#c7d9f8' : '#f3d6dc');
                state.bioMembraneMat.opacity = sharpnessOpacity * 0.85;
            }
            if (state.bioMembraneRingMat) {
                state.bioMembraneRingMat.color.set(isStained ? '#3b82f6' : '#c46c7f');
                state.bioMembraneRingMat.opacity = sharpnessOpacity;
            }
        },
        runBiology(params) {
            if (type !== 'biology') return;
            this.setBiology(params);
        },
    };
}

function addBox(scene, position, size, material, shadow=true) { const mesh=new THREE.Mesh(new THREE.BoxGeometry(...size),material);mesh.position.set(...position);mesh.castShadow=shadow;mesh.receiveShadow=true;scene.add(mesh);return mesh; }
