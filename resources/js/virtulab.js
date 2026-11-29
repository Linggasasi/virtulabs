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
        const update = () => {
            const r1 = read('resistorOne'); const r2 = read('resistorTwo'); const voltage = read('circuitVoltage');
            scene?.setCircuit?.({ on: isOn, type: circuitType, voltage, r1, r2 });
            if (isOn) {
                const total = circuitType === 'series' ? r1 + r2 : (r1 * r2) / (r1 + r2);
                const current = voltage / total; const power = voltage * current;
                setResults([
                    { label: 'HAMBATAN TOTAL', value: `${total.toFixed(2)} Ω`, note: `Konfigurasi ${circuitType === 'series' ? 'seri' : 'paralel'}.` },
                    { label: 'ARUS TOTAL', value: `${current.toFixed(3)} A`, note: 'Arus berdasarkan Hukum Ohm.' },
                    { label: 'DAYA TOTAL', value: `${power.toFixed(2)} W`, note: 'Daya sumber pada kondisi simulasi.' },
                ], 'Sakelar tertutup · arus mengalir');
            }
        };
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
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            isOn = false;
            circuitType = 'series';
            document.querySelectorAll('[data-circuit]').forEach((item) => item.classList.toggle('is-active', item.dataset.circuit === 'series'));
            const vIn = document.getElementById('circuitVoltage');
            const r1In = document.getElementById('resistorOne');
            const r2In = document.getElementById('resistorTwo');
            if (vIn) { vIn.value = '9'; vIn.dispatchEvent(new Event('input')); }
            if (r1In) { r1In.value = '100'; r1In.dispatchEvent(new Event('input')); }
            if (r2In) { r2In.value = '220'; r2In.dispatchEvent(new Event('input')); }
            update();
            document.getElementById('runCircuit').innerHTML = '<i class="vl-icon vl-icon-power"></i> Tutup sakelar';
            setResults([{label:'STATUS',value:'Terbuka',note:'Sakelar belum diaktifkan.'},{label:'ARUS',value:'0 A',note:'Tidak ada arus mengalir.'},{label:'DAYA',value:'0 W',note:'Sumber belum menyalurkan daya.'}], 'Rangkaian direset');
        });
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

    if (slug === 'newton') {
        bindRange('newtonForce', 'newtonForceValue', (v) => `${v} N`);
        bindRange('newtonMass', 'newtonMassValue', (v) => `${v} kg`);
        const updateNewton = (run = false) => {
            const F = read('newtonForce');
            const m = read('newtonMass');
            const mu = read('newtonSurface');
            const friction = mu * m * 9.81;
            const netF = Math.max(0, F - friction);
            const acc = netF / m;
            scene?.setNewton?.({ F, m, mu, acc, friction, animate: run });
            setResults([
                { label: 'GAYA GESEK (f)', value: `${friction.toFixed(2)} N`, note: `f = μ × m × g (μ = ${mu}).` },
                { label: 'RESULTAN GAYA (ΣF)', value: `${netF.toFixed(2)} N`, note: netF > 0 ? 'Gaya dorong melampaui gesekan.' : 'Gaya dorong belum cukup menggerakkan balok.' },
                { label: 'PERCEPATAN (a)', value: `${acc.toFixed(2)} m/s²`, note: acc > 0 ? 'Balok bergerak dipercepat (GLBB).' : 'Balok tetap diam (ΣF = 0).' },
            ], run ? (acc > 0 ? 'Balok meluncur' : 'Tertahan gaya gesek') : 'Siap didorong');
            if (run) toast(acc > 0 ? `Balok meluncur dengan percepatan ${acc.toFixed(2)} m/s².` : 'Gaya dorong masih lebih kecil dari gaya gesek!');
        };
        ['newtonForce', 'newtonMass', 'newtonSurface'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updateNewton(false)));
        document.getElementById('runNewton')?.addEventListener('click', () => updateNewton(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('newtonForce').value = '25'; document.getElementById('newtonForce').dispatchEvent(new Event('input'));
            document.getElementById('newtonMass').value = '4'; document.getElementById('newtonMass').dispatchEvent(new Event('input'));
            document.getElementById('newtonSurface').value = '0.25';
            updateNewton(false);
            toast('Posisi balok dan gaya dikembalikan ke awal.');
        });
        updateNewton(false);
    }

    if (slug === 'thermo') {
        bindRange('thermoMass', 'thermoMassValue', (v) => `${v} kg`);
        bindRange('thermoHeat', 'thermoHeatValue', (v) => `${v} kJ`);
        const updateThermo = (heated = false) => {
            const c = read('thermoSubstance');
            const m = read('thermoMass');
            const Q = read('thermoHeat') * 1000;
            const dT = Q / (m * c);
            const finalT = 25 + dT;
            scene?.setThermo?.({ c, m, Q, dT, finalT, heated });
            setResults([
                { label: 'KENAIKAN SUHU (ΔT)', value: `+${dT.toFixed(1)} °C`, note: 'ΔT = Q / (m × c).' },
                { label: 'SUHU AKHIR', value: `${finalT.toFixed(1)} °C`, note: 'Dari suhu awal ruang 25,0 °C.' },
                { label: 'KALOR JENIS (c)', value: `${c.toFixed(0)} J/kg°C`, note: 'Makin kecil kalor jenis, makin cepat panas.' },
            ], heated ? 'Pemanasan aktif' : 'Suhu ruang');
            if (heated) toast(`Suhu zat naik menjadi ${finalT.toFixed(1)} °C.`);
        };
        ['thermoSubstance', 'thermoMass', 'thermoHeat'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updateThermo(false)));
        document.getElementById('runThermo')?.addEventListener('click', () => updateThermo(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('thermoHeat').value = '40'; document.getElementById('thermoHeat').dispatchEvent(new Event('input'));
            updateThermo(false);
            toast('Zat didinginkan kembali ke suhu ruang 25 °C.');
        });
        updateThermo(false);
    }

    if (slug === 'waves') {
        bindRange('waveFreq', 'waveFreqValue', (v) => `${v.toFixed(1)} Hz`);
        bindRange('waveLambda', 'waveLambdaValue', (v) => `${v.toFixed(2)} m`);
        bindRange('waveAmp', 'waveAmpValue', (v) => `${v.toFixed(2)} m`);
        const updateWaves = (notify = false) => {
            const f = read('waveFreq');
            const lambda = read('waveLambda');
            const amp = read('waveAmp');
            const v = f * lambda;
            const T = 1 / f;
            scene?.setWaves?.({ f, lambda, amp });
            setResults([
                { label: 'CEPAT RAMBAT (v)', value: `${v.toFixed(2)} m/s`, note: 'v = λ × f.' },
                { label: 'PERIODE (T)', value: `${T.toFixed(2)} s`, note: 'T = 1 / f.' },
                { label: 'AMPLITUDO (A)', value: `${amp.toFixed(2)} m`, note: 'Simpangan maksimum gelombang.' },
            ], 'Gelombang aktif');
            if (notify) toast(`Cepat rambat gelombang terukur ${v.toFixed(2)} m/s.`);
        };
        ['waveFreq', 'waveLambda', 'waveAmp'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updateWaves(false)));
        document.getElementById('runWaves')?.addEventListener('click', () => updateWaves(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('waveFreq').value = '2.0'; document.getElementById('waveFreq').dispatchEvent(new Event('input'));
            document.getElementById('waveLambda').value = '1.5'; document.getElementById('waveLambda').dispatchEvent(new Event('input'));
            document.getElementById('waveAmp').value = '0.35'; document.getElementById('waveAmp').dispatchEvent(new Event('input'));
            updateWaves(false);
            toast('Parameter gelombang direset.');
        });
        updateWaves(false);
    }

    if (slug === 'ph') {
        bindRange('phTitrant', 'phTitrantValue', (v) => `${v} mL`);
        const updatePh = (notify = false) => {
            const basePh = read('phSolution');
            const titrant = read('phTitrant');
            const ph = Math.min(13.6, Math.max(1.0, basePh + (titrant / 50) * (13.2 - basePh) * 0.85));
            const nature = ph < 6.6 ? 'Asam' : ph > 7.4 ? 'Basa' : 'Netral';
            const colorLabel = ph < 3.5 ? 'Merah' : ph < 6.2 ? 'Jingga–Kuning' : ph <= 7.6 ? 'Hijau' : ph < 10.5 ? 'Biru' : 'Ungu Tua';
            scene?.setPh?.({ ph, titrant, drop: titrant > 0 || notify });
            setResults([
                { label: 'NILAI pH', value: ph.toFixed(2), note: `Indikator universal berwarna ${colorLabel}.` },
                { label: 'SIFAT LARUTAN', value: nature, note: nature === 'Netral' ? 'Titik netral tercapai (pH ≈ 7).' : `Larutan bersifat ${nature.toLowerCase()}.` },
                { label: 'TITRAN NaOH', value: `${titrant} mL`, note: 'Penambahan basa menaikkan pH.' },
            ], 'pH terukur');
            if (notify) toast(`pH larutan terukur ${ph.toFixed(2)} (${nature}, indikator ${colorLabel}).`);
        };
        ['phSolution', 'phTitrant'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updatePh(false)));
        document.getElementById('runPh')?.addEventListener('click', () => updatePh(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('phTitrant').value = '0'; document.getElementById('phTitrant').dispatchEvent(new Event('input'));
            updatePh(false);
            toast('Titrasi direset ke 0 mL.');
        });
        updatePh(false);
    }

    if (slug === 'atom') {
        let atomMode = 'neutral';
        const elements = {
            1: { sym: 'H', name: 'Hidrogen', shells: [1], ionShells: [2], ionLabel: 'H⁻ (Duplet)', bond: 'Kovalen' },
            6: { sym: 'C', name: 'Karbon', shells: [2, 4], ionShells: [2, 4], ionLabel: 'C (4 Ikatan Kovalen)', bond: 'Kovalen (4 tangan)' },
            8: { sym: 'O', name: 'Oksigen', shells: [2, 6], ionShells: [2, 8], ionLabel: 'O²⁻ (Oktet)', bond: 'Kovalen / Ionik' },
            11: { sym: 'Na', name: 'Natrium', shells: [2, 8, 1], ionShells: [2, 8], ionLabel: 'Na⁺ (Melepas 1 e⁻)', bond: 'Ikatan Ionik' },
            17: { sym: 'Cl', name: 'Klorin', shells: [2, 8, 7], ionShells: [2, 8, 8], ionLabel: 'Cl⁻ (Menarik 1 e⁻)', bond: 'Ikatan Ionik / Kovalen' },
        };
        const updateAtom = (notify = false) => {
            const z = read('atomElement');
            const info = elements[z] || elements[6];
            const activeShells = atomMode === 'ion' ? info.ionShells : info.shells;
            const valence = activeShells[activeShells.length - 1];
            scene?.setAtom?.({ z, shells: activeShells });
            setResults([
                { label: 'KONFIGURASI', value: activeShells.join(' · '), note: `${info.name} (${atomMode === 'ion' ? info.ionLabel : 'Atom Netral'}).` },
                { label: 'ELEKTRON VALENSI', value: `${valence} e⁻`, note: 'Elektron pada kulit terluar.' },
                { label: 'KECENDERUNGAN IKATAN', value: info.bond, note: 'Mencapai kestabilan oktet/duplet.' },
            ], atomMode === 'ion' ? 'Mode Ion' : 'Atom Netral');
            if (notify) toast(`Model atom ${info.name}: konfigurasi ${activeShells.join('·')}.`);
        };
        document.getElementById('atomElement')?.addEventListener('change', () => updateAtom(false));
        document.querySelectorAll('#atomMode [data-atom-mode]').forEach((btn) => btn.addEventListener('click', () => {
            atomMode = btn.dataset.atomMode || 'neutral';
            document.querySelectorAll('#atomMode [data-atom-mode]').forEach((b) => b.classList.toggle('is-active', b === btn));
            updateAtom(false);
        }));
        document.getElementById('runAtom')?.addEventListener('click', () => updateAtom(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('atomElement').value = '6';
            atomMode = 'neutral';
            document.querySelectorAll('#atomMode [data-atom-mode]').forEach((b) => b.classList.toggle('is-active', b.dataset.atomMode === 'neutral'));
            updateAtom(false);
            toast('Model atom dikembalikan ke Karbon netral.');
        });
        updateAtom(false);
    }

    if (slug === 'osmosis') {
        let cellType = 'plant';
        const updateOsmosis = (notify = false) => {
            const sol = document.getElementById('osmosisSolution')?.value || 'isotonic';
            scene?.setOsmosis?.({ cellType, solution: sol });
            const flow = sol === 'hypotonic' ? 'Air masuk ke sel' : sol === 'hypertonic' ? 'Air keluar dari sel' : 'Setimbang (keluar = masuk)';
            const cond = sol === 'hypotonic'
                ? (cellType === 'plant' ? 'Turgid (Mengembang)' : 'Lisis / Membengkak')
                : sol === 'hypertonic'
                    ? (cellType === 'plant' ? 'Plasmolisis (Mengkerut)' : 'Krenasi (Mengkerut)')
                    : 'Normal (Stabil)';
            setResults([
                { label: 'ARAH OSMOSIS AIR', value: flow, note: 'Air bergerak dari larutan encer ke pekat.' },
                { label: 'KONDISI SEL', value: cond, note: cellType === 'plant' ? 'Dinding sel mencegah sel tumbuhan pecah.' : 'Sel hewan tidak memiliki dinding sel.' },
                { label: 'JENIS TRANSPOR', value: 'Transpor Pasif', note: 'Tidak memerlukan energi ATP.' },
            ], 'Simulasi osmosis');
            if (notify) toast(`${flow} → kondisi sel: ${cond}.`);
        };
        document.querySelectorAll('#osmosisCell [data-cell]').forEach((btn) => btn.addEventListener('click', () => {
            cellType = btn.dataset.cell || 'plant';
            document.querySelectorAll('#osmosisCell [data-cell]').forEach((b) => b.classList.toggle('is-active', b === btn));
            updateOsmosis(false);
        }));
        document.getElementById('osmosisSolution')?.addEventListener('change', () => updateOsmosis(false));
        document.getElementById('runOsmosis')?.addEventListener('click', () => updateOsmosis(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('osmosisSolution').value = 'isotonic';
            updateOsmosis(false);
            toast('Larutan dikembalikan ke kondisi isotonik.');
        });
        updateOsmosis(false);
    }

    if (slug === 'photosynthesis') {
        bindRange('photoLight', 'photoLightValue', (v) => `${v}%`);
        let lampColor = 'white';
        const updatePhoto = (notify = false) => {
            const light = read('photoLight');
            const co2 = read('photoCo2');
            const colorFactor = lampColor === 'green' ? 0.25 : lampColor === 'red' ? 1.15 : 1.0;
            const rate = Math.round((light / 100) * co2 * colorFactor * 42);
            scene?.setPhotosynthesis?.({ light, co2, lampColor, rate });
            setResults([
                { label: 'LAJU FOTOSINTESIS', value: `${rate} gelembung/mnt`, note: 'Laju sebanding dengan intensitas cahaya & CO₂.' },
                { label: 'PRODUKSI GAS O₂', value: rate > 25 ? 'Tinggi' : rate > 5 ? 'Sedang' : 'Sangat Rendah', note: lampColor === 'green' ? 'Cahaya hijau banyak dipantulkan klorofil.' : 'Cahaya diserap optimal oleh klorofil.' },
                { label: 'FAKTOR PENENTU', value: `Cahaya ${light}%`, note: `Spektrum ${lampColor === 'white' ? 'Putih' : lampColor === 'red' ? 'Merah' : 'Hijau'}.` },
            ], light > 0 ? 'Fotosintesis berlangsung' : 'Lampu padam');
            if (notify) toast(`Laju fotosintesis terukur ${rate} gelembung O₂ per menit.`);
        };
        ['photoLight', 'photoCo2'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updatePhoto(false)));
        document.querySelectorAll('#photoColor [data-pcolor]').forEach((btn) => btn.addEventListener('click', () => {
            lampColor = btn.dataset.pcolor || 'white';
            document.querySelectorAll('#photoColor [data-pcolor]').forEach((b) => b.classList.toggle('is-active', b === btn));
            updatePhoto(false);
        }));
        document.getElementById('runPhoto')?.addEventListener('click', () => updatePhoto(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('photoLight').value = '75'; document.getElementById('photoLight').dispatchEvent(new Event('input'));
            lampColor = 'white';
            document.querySelectorAll('#photoColor [data-pcolor]').forEach((b) => b.classList.toggle('is-active', b.dataset.pcolor === 'white'));
            updatePhoto(false);
            toast('Setelan fotosintesis dikembalikan ke awal.');
        });
        updatePhoto(false);
    }

    if (slug === 'digestion') {
        bindRange('digestTemp', 'digestTempValue', (v) => `${v} °C`);
        bindRange('digestPh', 'digestPhValue', (v) => v.toFixed(1));
        const optMap = { amylase: { ph: 7.0, name: 'Amilase', sub: 'Amilum → Maltosa' }, pepsin: { ph: 2.0, name: 'Pepsin', sub: 'Protein → Pepton' }, lipase: { ph: 8.0, name: 'Lipase', sub: 'Lemak → Asam Lemak' } };
        const updateDigest = (notify = false) => {
            const enz = document.getElementById('digestEnzyme')?.value || 'amylase';
            const temp = read('digestTemp');
            const ph = read('digestPh');
            const meta = optMap[enz] || optMap.amylase;
            const denatured = temp >= 55;
            const tempScore = denatured ? 0 : Math.max(0.1, 1 - Math.abs(temp - 37) / 35);
            const phScore = Math.max(0.05, 1 - Math.abs(ph - meta.ph) / 4.5);
            const activity = Math.round(tempScore * phScore * 100);
            scene?.setDigestion?.({ enz, temp, ph, activity, denatured });
            setResults([
                { label: 'AKTIVITAS ENZIM', value: `${activity}%`, note: denatured ? 'Enzim rusak (terdenaturasi) pada suhu ≥ 55 °C!' : `Optimal pada 37 °C & pH ${meta.ph}.` },
                { label: 'REAKSI KIMIAWI', value: meta.sub, note: `Dikatalisis oleh enzim ${meta.name}.` },
                { label: 'STATUS ENZIM', value: denatured ? 'Denaturasi' : activity >= 70 ? 'Sangat Aktif' : 'Kurang Optimal', note: denatured ? 'Struktur protein enzim berubah permanen.' : 'Ubah suhu atau pH untuk melihat laju reaksi.' },
            ], denatured ? 'Enzim Denaturasi' : 'Uji enzim aktif');
            if (notify) toast(denatured ? 'Suhu terlalu tinggi! Enzim mengalami denaturasi.' : `Aktivitas ${meta.name}: ${activity}%.`);
        };
        ['digestEnzyme', 'digestTemp', 'digestPh'].forEach((id) => document.getElementById(id)?.addEventListener('input', () => updateDigest(false)));
        document.getElementById('runDigestion')?.addEventListener('click', () => updateDigest(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('digestTemp').value = '37'; document.getElementById('digestTemp').dispatchEvent(new Event('input'));
            document.getElementById('digestPh').value = '7.0'; document.getElementById('digestPh').dispatchEvent(new Event('input'));
            updateDigest(false);
            toast('Suhu & pH penangas dikembalikan ke kondisi optimal.');
        });
        updateDigest(false);
    }

    if (slug === 'circulation') {
        bindRange('circOxygen', 'circOxygenValue', (v) => `${v}%`);
        let bpm = 72;
        const updateCirc = (notify = false) => {
            const o2 = read('circOxygen');
            const strokeVol = 70;
            const cardiacOutput = (bpm * strokeVol) / 1000;
            const spo2 = Math.min(100, Math.round(78 + (o2 / 21) * 20));
            scene?.setCirculation?.({ bpm, o2, spo2 });
            setResults([
                { label: 'DETAK JANTUNG', value: `${bpm} BPM`, note: bpm > 120 ? 'Detak cepat saat olahraga.' : bpm > 90 ? 'Detak meningkat ringan.' : 'Detak normal saat istirahat.' },
                { label: 'CURAH JANTUNG', value: `${cardiacOutput.toFixed(2)} L/mnt`, note: 'Volume darah yang dipompa tiap menit.' },
                { label: 'SATURASI O₂ (SpO₂)', value: `${spo2}%`, note: 'Pertukaran gas di alveolus paru-paru.' },
            ], 'Sirkulasi aktif');
            if (notify) toast(`Detak jantung ${bpm} BPM · Curah jantung ${cardiacOutput.toFixed(2)} L/menit.`);
        };
        document.querySelectorAll('#circActivity [data-bpm]').forEach((btn) => btn.addEventListener('click', () => {
            bpm = Number(btn.dataset.bpm || 72);
            document.querySelectorAll('#circActivity [data-bpm]').forEach((b) => b.classList.toggle('is-active', b === btn));
            updateCirc(false);
        }));
        document.getElementById('circOxygen')?.addEventListener('input', () => updateCirc(false));
        document.getElementById('runCirculation')?.addEventListener('click', () => updateCirc(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            bpm = 72;
            document.querySelectorAll('#circActivity [data-bpm]').forEach((b) => b.classList.toggle('is-active', b.dataset.bpm === '72'));
            document.getElementById('circOxygen').value = '21'; document.getElementById('circOxygen').dispatchEvent(new Event('input'));
            updateCirc(false);
            toast('Aktivitas dikembalikan ke kondisi istirahat.');
        });
        updateCirc(false);
    }

    if (slug === 'mitosis') {
        let divType = 'mitosis';
        let autoTimer = null;
        const phaseNotes = {
            prophase: { label: 'Profase', desc: 'Benang kromatin memadat menjadi kromosom & membran inti mulai menghilang.' },
            metaphase: { label: 'Metafase', desc: 'Kromosom berjajar rapi di bidang ekuator sel terikat benang spindel.' },
            anaphase: { label: 'Anafase', desc: 'Kromatid saudara berpisah dan ditarik menuju dua kutub berlawanan.' },
            telophase: { label: 'Telofase', desc: 'Terbentuk dua nukleus baru dan sitokinesis membagi sel.' },
        };
        const updateMitosis = (notify = false) => {
            const phase = document.getElementById('mitosisPhase')?.value || 'prophase';
            const info = phaseNotes[phase] || phaseNotes.prophase;
            scene?.setMitosis?.({ phase, divType });
            setResults([
                { label: 'FASE AKTIF', value: info.label, note: info.desc },
                { label: 'SEL ANAKAN', value: divType === 'mitosis' ? '2 Sel (2n)' : '4 Sel (n)', note: divType === 'mitosis' ? 'Identik genetik (sel tubuh).' : 'Setengah kromosom induk (sel gamet).' },
                { label: 'JENIS PEMBELAHAN', value: divType === 'mitosis' ? 'Mitosis' : 'Meiosis', note: 'Pilih fase di panel kanan untuk melihat transisi 3D.' },
            ], info.label);
            if (notify) toast(`Menampilkan fase ${info.label}.`);
        };
        document.getElementById('mitosisPhase')?.addEventListener('change', () => { clearInterval(autoTimer); updateMitosis(false); });
        document.querySelectorAll('#mitosisType [data-mtype]').forEach((btn) => btn.addEventListener('click', () => {
            divType = btn.dataset.mtype || 'mitosis';
            document.querySelectorAll('#mitosisType [data-mtype]').forEach((b) => b.classList.toggle('is-active', b === btn));
            updateMitosis(false);
        }));
        document.getElementById('runMitosis')?.addEventListener('click', () => {
            clearInterval(autoTimer);
            const phases = ['prophase', 'metaphase', 'anaphase', 'telophase'];
            let idx = 0;
            const sel = document.getElementById('mitosisPhase');
            if (sel) { sel.value = phases[0]; updateMitosis(true); }
            autoTimer = setInterval(() => {
                idx = (idx + 1) % phases.length;
                if (sel) { sel.value = phases[idx]; updateMitosis(false); }
            }, 2200);
        });
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            clearInterval(autoTimer);
            document.getElementById('mitosisPhase').value = 'prophase';
            updateMitosis(false);
            toast('Kembali ke fase Profase.');
        });
        updateMitosis(false);
    }

    if (slug === 'genetics') {
        const updateGenetics = (notify = false) => {
            const p1 = (document.getElementById('genParent1')?.value || 'Aa').split('');
            const p2 = (document.getElementById('genParent2')?.value || 'Aa').split('');
            const offspring = [];
            p1.forEach((a1) => p2.forEach((a2) => {
                const sorted = [a1, a2].sort().join('');
                offspring.push(sorted === 'aA' ? 'Aa' : sorted);
            }));
            const domCount = offspring.filter((g) => g.includes('A')).length;
            const resCount = 4 - domCount;
            scene?.setGenetics?.({ offspring });
            setResults([
                { label: 'KOMBINASI GENOTIPE', value: offspring.join(' · '), note: `Persilangan ${p1.join('')} × ${p2.join('')}.` },
                { label: 'RASIO FENOTIPE', value: `${domCount} Dominan : ${resCount} Resesif`, note: 'A_ = dominan (bunga ungu), aa = resesif (bunga kuning).' },
                { label: 'HUKUM MENDEL', value: 'Segregasi Bebas', note: 'Setiap alel berpisah bebas ke gamet.' },
            ], 'Persilangan dihitung');
            if (notify) toast(`Hasil persilangan ${p1.join('')} × ${p2.join('')}: ${domCount} Dominan : ${resCount} Resesif.`);
        };
        ['genParent1', 'genParent2'].forEach((id) => document.getElementById(id)?.addEventListener('change', () => updateGenetics(false)));
        document.getElementById('runGenetics')?.addEventListener('click', () => updateGenetics(true));
        document.getElementById('resetExperiment')?.addEventListener('click', () => {
            document.getElementById('genParent1').value = 'Aa';
            document.getElementById('genParent2').value = 'Aa';
            updateGenetics(false);
            toast('Genotipe induk dikembalikan ke Aa × Aa.');
        });
        updateGenetics(false);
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
    scene.background = new THREE.Color('#0f1d20');
    scene.fog = new THREE.Fog('#0f1d20', 14, 26);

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
        color: '#d8f3ee',
        transparent: true,
        opacity: 0.24,
        roughness: 0.08,
        metalness: 0.05,
        depthWrite: false,
        envMapIntensity: 1.4,
    });

    // Real lab bench: chemical-resistant epoxy top + solid oak frame + dark tiled backsplash
    const bench = addBox(scene, [0, 1.14, 0], [6.8, 0.18, 2.8], epoxyMat, true);
    bench.receiveShadow = true;
    addBox(scene, [0, 0.99, 0], [6.76, 0.12, 2.76], oakMat, true);
    const backsplash = new THREE.Mesh(
        new THREE.PlaneGeometry(18, 9),
        new THREE.MeshStandardMaterial({ map: tileTex, color: '#243c41', roughness: 0.78 })
    );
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
    const makeGlowSprite = (innerColor, outerColor, size = 0.5, opacity = 0.9) => {
        const canvas = document.createElement('canvas');
        canvas.width = 128;
        canvas.height = 128;
        const ctx = canvas.getContext('2d');
        const grad = ctx.createRadialGradient(64, 64, 4, 64, 64, 62);
        grad.addColorStop(0, innerColor);
        grad.addColorStop(0.35, outerColor);
        grad.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, 128, 128);
        const tex = new THREE.CanvasTexture(canvas);
        tex.colorSpace = THREE.SRGBColorSpace;
        const matSprite = new THREE.SpriteMaterial({
            map: tex,
            transparent: true,
            opacity,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        });
        const sprite = new THREE.Sprite(matSprite);
        sprite.scale.set(size, size, 1);
        return sprite;
    };
    const drawPhLcd = (canvas, ph, colorHex) => {
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#091518';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.strokeStyle = colorHex;
        ctx.lineWidth = 4;
        ctx.strokeRect(4, 4, canvas.width - 8, canvas.height - 8);
        ctx.fillStyle = colorHex;
        ctx.font = 'bold 42px monospace';
        ctx.textAlign = 'center';
        ctx.fillText(`pH ${ph.toFixed(2)}`, canvas.width / 2, 58);
        ctx.fillStyle = '#cbd5e1';
        ctx.font = 'bold 18px sans-serif';
        const label = ph < 6.6 ? 'ASAM' : ph > 7.4 ? 'BASA' : 'NETRAL';
        ctx.fillText(label, canvas.width / 2, 92);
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
            new THREE.MeshStandardMaterial({ color: '#7dd3fc', emissive: '#0284c7', emissiveIntensity: 0.18, roughness: 0.12 }),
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
        for (let i = 0; i < 65; i++) {
            const bubble = new THREE.Mesh(
                new THREE.SphereGeometry(0.014 + Math.random() * 0.028, 10, 8),
                new THREE.MeshBasicMaterial({ color: '#f0f9ff', transparent: true, opacity: 0.85 })
            );
            bubble.visible = false;
            bubble.position.set(0.85 + (Math.random() - 0.5) * 0.62, 1.38 + Math.random() * 0.5, 0.1 + (Math.random() - 0.5) * 0.55);
            scene.add(bubble);
            state.bubbles.push(bubble);
        }
        state.chemFoam = [];
        for (let i = 0; i < 18; i++) {
            const foam = makeGlowSprite('rgba(255,255,255,0.85)', 'rgba(224,242,254,0.35)', 0.28 + Math.random() * 0.18, 0.72);
            foam.visible = false;
            foam.position.set(0.85 + (Math.random() - 0.5) * 0.52, 1.75 + Math.random() * 0.45, 0.1 + (Math.random() - 0.5) * 0.42);
            scene.add(foam);
            state.chemFoam.push(foam);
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
        state.lampHalo = makeGlowSprite('rgba(255,244,180,0.95)', 'rgba(251,191,36,0.35)', 1.25, 0);
        state.lampHalo.position.set(0, 0.42, 0);
        lamp.add(state.lampHalo);

        const makeWire = (points, color, targetArr) => {
            const curve = new THREE.CatmullRomCurve3(points.map((p) => new THREE.Vector3(...p)));
            const mesh = new THREE.Mesh(
                new THREE.TubeGeometry(curve, 36, 0.026, 10, false),
                new THREE.MeshStandardMaterial({ color, roughness: 0.38, metalness: 0.05 })
            );
            mesh.castShadow = true;
            scene.add(mesh);
            targetArr.push(mesh);
        };

        state.seriesWires = [];
        makeWire([[-2.0, 1.72, 0.32], [-1.7, 1.96, 0.25], [-1.25, 1.82, 0.1], [-0.95, 1.49, 0.05]], '#c45245', state.seriesWires);
        makeWire([[-0.45, 1.49, 0.05], [0.0, 1.56, 0.05], [0.35, 1.49, 0.05]], '#eab308', state.seriesWires);
        makeWire([[0.85, 1.49, 0.05], [1.35, 1.88, 0.15], [1.85, 1.74, 0.28], [2.15, 1.6, 0.28]], '#3e7794', state.seriesWires);
        makeWire([[2.15, 1.6, 0.28], [2.5, 1.72, 0.55], [2.2, 1.4, -0.65], [-2.15, 1.4, -0.55]], '#c45245', state.seriesWires);

        state.parallelWires = [];
        // Input split to R1 (back) & R2 (front)
        makeWire([[-2.0, 1.72, 0.32], [-1.5, 1.86, 0.2], [-0.95, 1.55, 0.05], [-0.35, 1.49, -0.33]], '#c45245', state.parallelWires);
        makeWire([[-0.95, 1.55, 0.05], [-0.35, 1.49, 0.43]], '#c45245', state.parallelWires);
        // Output rejoin from R1 & R2 to lamp
        makeWire([[0.35, 1.49, -0.33], [0.95, 1.55, 0.05], [1.65, 1.82, 0.22], [2.15, 1.6, 0.28]], '#3e7794', state.parallelWires);
        makeWire([[0.35, 1.49, 0.43], [0.95, 1.55, 0.05]], '#3e7794', state.parallelWires);
        // Return wire
        makeWire([[2.15, 1.6, 0.28], [2.5, 1.72, 0.55], [2.2, 1.4, -0.65], [-2.15, 1.4, -0.55]], '#c45245', state.parallelWires);
        state.parallelWires.forEach((w) => { w.visible = false; });

        state.circuitType = 'series';
        state.circuitSpeed = 0.22;

        state.electronDots = [];
        for (let i = 0; i < 16; i++) {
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
    } else if (type === 'newton') {
        const track = group('Lintasan Gesek');
        state.newtonTrackMat = mat('#b07c4f', 0.55, 0.05);
        addOn(track, new THREE.BoxGeometry(5.4, 0.12, 1.45), state.newtonTrackMat, [0, 1.28, 0]);
        addOn(track, new THREE.BoxGeometry(5.4, 0.04, 0.06), steel, [0, 1.36, -0.68]);
        addOn(track, new THREE.BoxGeometry(5.4, 0.04, 0.06), steel, [0, 1.36, 0.68]);
        const block = group('Balok Massa');
        block.position.set(-1.6, 1.63, 0);
        addOn(block, new THREE.BoxGeometry(0.68, 0.55, 0.68), mat('#2f8f7b', 0.28, 0.25), [0, 0, 0]);
        addOn(block, new THREE.TorusGeometry(0.08, 0.02, 10, 20), brass, [-0.36, 0, 0]).rotation.y = Math.PI / 2;
        state.newtonBlock = block;
        const arrowF = group('Vektor Gaya Dorong');
        const fMat = new THREE.MeshStandardMaterial({ color: '#ef4444', emissive: '#ef4444', emissiveIntensity: 0.45, roughness: 0.25 });
        addOn(arrowF, new THREE.CylinderGeometry(0.032, 0.032, 0.72, 12), fMat, [0, 0, 0]).rotation.z = Math.PI / 2;
        addOn(arrowF, new THREE.ConeGeometry(0.085, 0.22, 14), fMat, [0.43, 0, 0]).rotation.z = -Math.PI / 2;
        arrowF.position.set(-2.35, 1.63, 0);
        state.newtonArrowF = arrowF;
        state.newtonMotion = { active: false, start: 0, acc: 0 };
    } else if (type === 'thermo') {
        const burner = group('Pembakar Bunsen & Kaki Tiga');
        burner.position.set(0, 1.24, 0);
        addOn(burner, new THREE.CylinderGeometry(0.28, 0.36, 0.14, 24), darkMetal, [0, 0.07, 0]);
        addOn(burner, new THREE.CylinderGeometry(0.06, 0.075, 0.28, 20), brass, [0, 0.26, 0]);
        // 3-legged tripod stand + wire gauze
        for (let i = 0; i < 3; i++) {
            const ang = (i / 3) * Math.PI * 2 + 0.4;
            const leg = addOn(burner, new THREE.CylinderGeometry(0.026, 0.026, 0.74, 12), steel, [Math.cos(ang) * 0.48, 0.35, Math.sin(ang) * 0.48]);
            leg.rotation.z = Math.cos(ang) * 0.18;
            leg.rotation.x = -Math.sin(ang) * 0.18;
        }
        addOn(burner, new THREE.TorusGeometry(0.48, 0.026, 12, 32), darkMetal, [0, 0.69, 0]).rotation.x = Math.PI / 2;
        addOn(burner, new THREE.CylinderGeometry(0.52, 0.52, 0.025, 24), mat('#4b5859', 0.6, 0.5), [0, 0.71, 0]);

        // Realistic multi-layered flickering flame sprites + dynamic light
        const flameGroup = new THREE.Group();
        flameGroup.position.set(0, 0.43, 0);
        flameGroup.visible = false;
        state.thermoFlameLayers = [];
        const coreBlue = makeGlowSprite('rgba(220,245,255,1)', 'rgba(56,189,248,0.85)', 0.32, 0.95);
        coreBlue.position.set(0, 0.03, 0);
        flameGroup.add(coreBlue);
        state.thermoFlameLayers.push({ sprite: coreBlue, baseY: 0.03, baseS: 0.32, speed: 14, phase: 0 });
        for (let i = 0; i < 6; i++) {
            const sp = makeGlowSprite('rgba(255,235,160,0.95)', 'rgba(249,115,22,0.75)', 0.42 - i * 0.03, 0.82);
            sp.position.set((Math.random() - 0.5) * 0.04, 0.06 + i * 0.035, (Math.random() - 0.5) * 0.04);
            flameGroup.add(sp);
            state.thermoFlameLayers.push({ sprite: sp, baseY: 0.06 + i * 0.035, baseS: 0.42 - i * 0.03, speed: 10 + i * 2, phase: i * 1.1 });
        }
        state.thermoFlameLight = new THREE.PointLight('#ff9436', 0, 4.5);
        state.thermoFlameLight.position.set(0, 0.55, 0);
        burner.add(state.thermoFlameLight);
        burner.add(flameGroup);
        state.thermoFlame = flameGroup;

        const beaker = group('Beaker Kalorimeter');
        beaker.position.set(0, 1.97, 0);
        state.thermoLiquid = addOn(beaker, new THREE.CylinderGeometry(0.43, 0.43, 0.65, 28), new THREE.MeshStandardMaterial({ color: '#38bdf8', emissive: '#0284c7', emissiveIntensity: 0.2, roughness: 0.15 }), [0, 0.34, 0]);
        addOn(beaker, new THREE.CylinderGeometry(0.47, 0.47, 0.95, 28, 1, true), glass, [0, 0.48, 0]);
        addOn(beaker, new THREE.TorusGeometry(0.47, 0.016, 12, 32), glass, [0, 0.95, 0]).rotation.x = Math.PI / 2;

        // Boiling bubbles & steam sprites
        state.thermoBubbles = [];
        for (let i = 0; i < 12; i++) {
            const b = new THREE.Mesh(new THREE.SphereGeometry(0.024, 10, 8), new THREE.MeshBasicMaterial({ color: '#e0f2fe', transparent: true, opacity: 0.8 }));
            b.position.set((Math.random() - 0.5) * 0.55, 0.08 + Math.random() * 0.5, (Math.random() - 0.5) * 0.55);
            b.visible = false;
            beaker.add(b);
            state.thermoBubbles.push(b);
        }
        state.thermoSteam = [];
        for (let i = 0; i < 6; i++) {
            const st = makeGlowSprite('rgba(255,255,255,0.45)', 'rgba(203,213,225,0.18)', 0.48, 0.45);
            st.position.set((Math.random() - 0.5) * 0.28, 1.05 + i * 0.18, 0);
            st.visible = false;
            beaker.add(st);
            state.thermoSteam.push(st);
        }
        state.thermoHeated = false;

        const therm = group('Termometer Raksa');
        therm.position.set(0.18, 2.7, 0.12);
        addOn(therm, new THREE.CylinderGeometry(0.055, 0.055, 1.5, 16), glass, [0, 0, 0]);
        addOn(therm, new THREE.SphereGeometry(0.095, 16, 14), mat('#dc2626', 0.2, 0.1), [0, -0.75, 0]);
        state.thermoMercury = addOn(therm, new THREE.CylinderGeometry(0.028, 0.028, 1.2, 12), new THREE.MeshStandardMaterial({ color: '#ef4444', emissive: '#dc2626', emissiveIntensity: 0.45 }), [0, -0.1, 0]);
    } else if (type === 'waves') {
        const waveGroup = group('Osilator Gelombang');
        state.waveNodes = [];
        const nodeMat = new THREE.MeshStandardMaterial({ color: '#2dd4bf', emissive: '#0d9488', emissiveIntensity: 0.35, roughness: 0.2, metalness: 0.3 });
        for (let i = 0; i < 25; i++) {
            const sphere = new THREE.Mesh(new THREE.SphereGeometry(0.085, 18, 14), nodeMat);
            sphere.position.set(-2.4 + i * 0.2, 2.1, 0);
            sphere.castShadow = true;
            waveGroup.add(sphere);
            state.waveNodes.push(sphere);
        }
        state.waveLine = new THREE.Line(
            new THREE.BufferGeometry().setFromPoints(state.waveNodes.map((n) => n.position.clone())),
            new THREE.LineBasicMaterial({ color: '#99f6e4' })
        );
        waveGroup.add(state.waveLine);
        addOn(waveGroup, new THREE.BoxGeometry(5.2, 0.05, 0.05), steel, [0, 2.1, -0.18]);
        state.waveParams = { f: 2.0, lambda: 1.5, amp: 0.35 };
    } else if (type === 'ph') {
        const stand = group('Statif & Buret');
        stand.position.set(-0.35, 1.24, 0);
        addOn(stand, new THREE.BoxGeometry(1.15, 0.08, 0.85), darkMetal, [0, 0.04, 0]);
        addOn(stand, new THREE.CylinderGeometry(0.04, 0.04, 2.6, 16), steel, [-0.4, 1.32, -0.15]);
        addOn(stand, new THREE.BoxGeometry(0.48, 0.05, 0.08), darkMetal, [-0.18, 2.25, -0.05]);
        addOn(stand, new THREE.CylinderGeometry(0.065, 0.055, 1.15, 18), glass, [0.05, 2.1, 0.05]);
        addOn(stand, new THREE.CylinderGeometry(0.048, 0.048, 0.75, 16), new THREE.MeshBasicMaterial({ color: '#bae6fd' }), [0.05, 1.95, 0.05]);
        addOn(stand, new THREE.BoxGeometry(0.16, 0.04, 0.04), brass, [0.12, 1.58, 0.05]);
        state.phDrop = addOn(stand, new THREE.SphereGeometry(0.042, 12, 10), new THREE.MeshBasicMaterial({ color: '#7dd3fc' }), [0.05, 1.48, 0.05]);
        state.phDrop.visible = false;

        const flask = group('Labu Erlenmeyer');
        flask.position.set(-0.3, 1.32, 0.05);
        state.phLiquidMat = new THREE.MeshStandardMaterial({
            color: '#f97316',
            emissive: '#f97316',
            emissiveIntensity: 0.4,
            roughness: 0.16,
            metalness: 0.06,
        });
        state.phLiquidMesh = addOn(flask, new THREE.CylinderGeometry(0.32, 0.52, 0.48, 28), state.phLiquidMat, [0, 0.24, 0]);
        addOn(flask, new THREE.CylinderGeometry(0.2, 0.56, 0.96, 28, 1, true), glass, [0, 0.48, 0]);
        addOn(flask, new THREE.TorusGeometry(0.2, 0.015, 10, 28), glass, [0, 0.96, 0]).rotation.x = Math.PI / 2;

        const meter = group('pH Meter Digital');
        meter.position.set(1.25, 1.24, 0.12);
        addOn(meter, new THREE.BoxGeometry(1.05, 0.62, 0.55), darkMetal, [0, 0.31, 0]);
        state.phLcdCanvas = document.createElement('canvas');
        state.phLcdCanvas.width = 256;
        state.phLcdCanvas.height = 128;
        drawPhLcd(state.phLcdCanvas, 3.2, '#f97316');
        state.phLcdTex = new THREE.CanvasTexture(state.phLcdCanvas);
        state.phLcdTex.colorSpace = THREE.SRGBColorSpace;
        addOn(meter, new THREE.BoxGeometry(0.84, 0.4, 0.03), new THREE.MeshBasicMaterial({ map: state.phLcdTex }), [0, 0.33, 0.28], false);
        state.phDropActive = false;
    } else if (type === 'atom') {
        const atomGroup = group('Model Atom Bohr');
        atomGroup.position.set(0, 2.3, 0);
        atomGroup.add(makeGlowSprite('rgba(248,113,113,0.9)', 'rgba(239,68,68,0.2)', 1.05, 0.75));
        const pMat = new THREE.MeshStandardMaterial({ color: '#ef4444', emissive: '#b91c1c', emissiveIntensity: 0.35, roughness: 0.25 });
        const nMat = mat('#94a3b8', 0.35, 0.3);
        for (let i = 0; i < 8; i++) {
            const ang = (i / 8) * Math.PI * 2;
            addOn(atomGroup, new THREE.SphereGeometry(0.11, 14, 12), i % 2 === 0 ? pMat : nMat, [Math.cos(ang) * 0.11, Math.sin(ang) * 0.09, Math.sin(ang * 2) * 0.08]);
        }
        state.atomShells = [0.65, 1.15, 1.65].map((r) => {
            const ring = new THREE.Mesh(new THREE.TorusGeometry(r, 0.014, 12, 64), new THREE.MeshBasicMaterial({ color: '#5eead4', transparent: true, opacity: 0.6 }));
            ring.rotation.x = Math.PI * 0.18;
            atomGroup.add(ring);
            return ring;
        });
        state.atomElectrons = [];
        const eMat = new THREE.MeshBasicMaterial({ color: '#38bdf8' });
        for (let i = 0; i < 18; i++) {
            const e = new THREE.Mesh(new THREE.SphereGeometry(0.055, 12, 10), eMat);
            e.add(makeGlowSprite('rgba(186,230,253,1)', 'rgba(56,189,248,0.65)', 0.32, 0.9));
            e.visible = false;
            atomGroup.add(e);
            state.atomElectrons.push(e);
        }
        state.atomConfig = [2, 4];
    } else if (type === 'osmosis') {
        const beaker = group('Beaker Osmosis');
        beaker.position.set(0, 1.24, 0);
        addOn(beaker, new THREE.CylinderGeometry(1.15, 1.15, 1.65, 36, 1, true), glass, [0, 0.85, 0]);
        addOn(beaker, new THREE.CylinderGeometry(1.1, 1.1, 1.35, 32), new THREE.MeshPhysicalMaterial({ color: '#38bdf8', transparent: true, opacity: 0.22, roughness: 0.1, depthWrite: false }), [0, 0.7, 0]);
        const cell = group('Sel Uji Osmosis');
        cell.position.set(0, 1.95, 0);
        state.osmosisWall = addOn(cell, new THREE.BoxGeometry(0.95, 0.72, 0.55), new THREE.MeshStandardMaterial({ color: '#15803d', transparent: true, opacity: 0.45, roughness: 0.3, depthWrite: false }), [0, 0, 0]);
        state.osmosisCell = addOn(cell, new THREE.SphereGeometry(0.38, 28, 22), new THREE.MeshStandardMaterial({ color: '#4ade80', emissive: '#16a34a', emissiveIntensity: 0.28, roughness: 0.2 }), [0, 0, 0]);
        state.osmosisNucleus = addOn(cell, new THREE.SphereGeometry(0.11, 16, 14), mat('#14532d', 0.3, 0.1), [0.05, 0.04, 0.08]);
        state.osmosisParticles = [];
        for (let i = 0; i < 18; i++) {
            const p = makeGlowSprite('rgba(191,219,254,1)', 'rgba(59,130,246,0.7)', 0.18, 0.9);
            p.position.set((Math.random() - 0.5) * 1.6, 1.45 + Math.random() * 0.9, (Math.random() - 0.5) * 0.8);
            scene.add(p);
            state.osmosisParticles.push(p);
        }
    } else if (type === 'photosynthesis') {
        const lamp = group('Lampu Fotosintesis');
        lamp.position.set(-1.65, 1.24, 0);
        addOn(lamp, new THREE.CylinderGeometry(0.24, 0.3, 0.1, 20), darkMetal, [0, 0.05, 0]);
        addOn(lamp, new THREE.CylinderGeometry(0.035, 0.035, 1.55, 14), steel, [0, 0.82, 0]);
        const head = addOn(lamp, new THREE.CylinderGeometry(0.14, 0.28, 0.34, 20), darkMetal, [0.35, 1.55, 0]);
        head.rotation.z = -0.8;
        state.photoLight = new THREE.PointLight('#fffbeb', 3.5, 6);
        state.photoLight.position.set(-1.1, 2.65, 0);
        scene.add(state.photoLight);
        state.photoGlow = makeGlowSprite('rgba(254,249,195,1)', 'rgba(250,204,21,0.45)', 1.1, 0.8);
        state.photoGlow.position.set(0.55, 1.48, 0);
        lamp.add(state.photoGlow);

        const beaker = group('Beaker Elodea');
        beaker.position.set(0.65, 1.24, 0);
        addOn(beaker, new THREE.CylinderGeometry(0.85, 0.85, 1.45, 32, 1, true), glass, [0, 0.74, 0]);
        addOn(beaker, new THREE.CylinderGeometry(0.8, 0.8, 1.18, 28), new THREE.MeshPhysicalMaterial({ color: '#38bdf8', transparent: true, opacity: 0.2, depthWrite: false }), [0, 0.6, 0]);
        for (let i = 0; i < 6; i++) {
            const leaf = addOn(beaker, new THREE.SphereGeometry(0.12, 12, 10), mat('#16a34a', 0.4, 0), [(Math.random() - 0.5) * 0.35, 0.24 + i * 0.09, (Math.random() - 0.5) * 0.35]);
            leaf.scale.set(1.6, 0.6, 0.8);
        }
        addOn(beaker, new THREE.CylinderGeometry(0.14, 0.14, 0.75, 18, 1, true), glass, [0, 1.15, 0]);
        state.photoBubbles = [];
        for (let i = 0; i < 32; i++) {
            const b = new THREE.Mesh(new THREE.SphereGeometry(0.025, 10, 8), new THREE.MeshBasicMaterial({ color: '#e0f2fe', transparent: true, opacity: 0.9 }));
            b.position.set(0.65 + (Math.random() - 0.5) * 0.18, 1.45 + Math.random() * 1.1, 0);
            scene.add(b);
            state.photoBubbles.push(b);
        }
        state.photoRate = 28;
    } else if (type === 'digestion') {
        const bath = group('Penangas Air & Tabung Enzim');
        bath.position.set(0, 1.24, 0);
        addOn(bath, new THREE.BoxGeometry(2.8, 0.85, 1.35), glass, [0, 0.44, 0]);
        state.digestWaterMat = new THREE.MeshStandardMaterial({ color: '#38bdf8', transparent: true, opacity: 0.25, depthWrite: false });
        addOn(bath, new THREE.BoxGeometry(2.68, 0.58, 1.24), state.digestWaterMat, [0, 0.3, 0]);
        state.digestTubes = [-0.75, 0, 0.75].map((x) => {
            const liqMat = new THREE.MeshStandardMaterial({ color: '#1e3a8a', emissive: '#1d4ed8', emissiveIntensity: 0.25, roughness: 0.15 });
            const liq = addOn(bath, new THREE.CylinderGeometry(0.15, 0.15, 0.85, 20), liqMat, [x, 0.65, 0]);
            addOn(bath, new THREE.CylinderGeometry(0.17, 0.17, 1.35, 22, 1, true), glass, [x, 0.88, 0]);
            return liq;
        });
        state.digestBubbles = [];
        for (let i = 0; i < 24; i++) {
            const b = new THREE.Mesh(new THREE.SphereGeometry(0.022, 8, 8), new THREE.MeshBasicMaterial({ color: '#fef08a', transparent: true, opacity: 0.8 }));
            b.position.set((Math.floor(i / 8) - 1) * 0.75 + (Math.random() - 0.5) * 0.14, 1.55 + Math.random() * 0.6, 0);
            scene.add(b);
            state.digestBubbles.push(b);
        }
        state.digestActivity = 95;
    } else if (type === 'circulation') {
        const heart = group('Jantung & Pembuluh Darah');
        heart.position.set(0, 2.25, 0);
        const hMat = new THREE.MeshStandardMaterial({ color: '#dc2626', emissive: '#991b1b', emissiveIntensity: 0.35, roughness: 0.35 });
        state.circHeart = addOn(heart, new THREE.SphereGeometry(0.45, 28, 22), hMat, [0, 0, 0]);
        state.circHeart.scale.set(0.95, 1.25, 0.85);
        const arteryCurve = new THREE.CatmullRomCurve3([new THREE.Vector3(0, 0.3, 0), new THREE.Vector3(1.1, 0.9, 0.1), new THREE.Vector3(2.1, 0.1, 0), new THREE.Vector3(1.2, -0.7, -0.1), new THREE.Vector3(0, -0.25, 0)]);
        const veinCurve = new THREE.CatmullRomCurve3([new THREE.Vector3(0, 0.3, 0), new THREE.Vector3(-1.1, 0.9, 0.1), new THREE.Vector3(-2.1, 0.1, 0), new THREE.Vector3(-1.2, -0.7, -0.1), new THREE.Vector3(0, -0.25, 0)]);
        heart.add(new THREE.Mesh(new THREE.TubeGeometry(arteryCurve, 40, 0.06, 12, false), new THREE.MeshStandardMaterial({ color: '#ef4444', transparent: true, opacity: 0.45, depthWrite: false })));
        heart.add(new THREE.Mesh(new THREE.TubeGeometry(veinCurve, 40, 0.06, 12, false), new THREE.MeshStandardMaterial({ color: '#3b82f6', transparent: true, opacity: 0.45, depthWrite: false })));
        state.circArteryCurve = arteryCurve;
        state.circVeinCurve = veinCurve;
        state.circRbc = [];
        for (let i = 0; i < 20; i++) {
            const rbc = new THREE.Mesh(new THREE.SphereGeometry(0.05, 12, 10), new THREE.MeshBasicMaterial({ color: i < 10 ? '#fca5a5' : '#93c5fd' }));
            heart.add(rbc);
            state.circRbc.push({ mesh: rbc, isArtery: i < 10, offset: (i % 10) / 10 });
        }
        state.circBpm = 72;
    } else if (type === 'mitosis') {
        const cell = group('Sel Membelah');
        cell.position.set(0, 2.25, 0);
        state.mitosisMembrane = addOn(cell, new THREE.SphereGeometry(0.95, 32, 24), new THREE.MeshStandardMaterial({ color: '#2dd4bf', transparent: true, opacity: 0.25, depthWrite: false }), [0, 0, 0]);
        state.mitosisMembrane.scale.set(1.25, 0.95, 0.85);
        addOn(cell, new THREE.SphereGeometry(0.07, 12, 10), mat('#fbbf24', 0.2, 0.2), [-0.95, 0, 0]);
        addOn(cell, new THREE.SphereGeometry(0.07, 12, 10), mat('#fbbf24', 0.2, 0.2), [0.95, 0, 0]);
        state.mitosisChroms = [];
        const colors = ['#f43f5e', '#38bdf8', '#a855f7', '#4ade80'];
        for (let i = 0; i < 8; i++) {
            const ch = addOn(cell, new THREE.CapsuleGeometry(0.045, 0.22, 6, 12), new THREE.MeshStandardMaterial({ color: colors[i % 4], emissive: colors[i % 4], emissiveIntensity: 0.3 }), [0, 0, 0]);
            state.mitosisChroms.push(ch);
        }
        state.mitosisPhase = 'prophase';
    } else if (type === 'genetics') {
        const dna = group('Heliks DNA & Keturunan');
        dna.position.set(-1.35, 2.25, 0);
        state.dnaGroup = dna;
        const baseColors = ['#ef4444', '#3b82f6', '#eab308', '#22c55e'];
        for (let i = 0; i < 12; i++) {
            const y = -0.85 + i * 0.15;
            const ang = i * 0.55;
            addOn(dna, new THREE.SphereGeometry(0.065, 12, 10), mat('#38bdf8', 0.2, 0.2), [Math.cos(ang) * 0.32, y, Math.sin(ang) * 0.32]);
            addOn(dna, new THREE.SphereGeometry(0.065, 12, 10), mat('#f472b6', 0.2, 0.2), [-Math.cos(ang) * 0.32, y, -Math.sin(ang) * 0.32]);
            const bar = addOn(dna, new THREE.CylinderGeometry(0.022, 0.022, 0.62, 8), mat(baseColors[i % 4], 0.3, 0), [0, y, 0]);
            bar.rotation.z = Math.PI / 2;
            bar.rotation.y = ang;
        }
        state.genOffspring = [];
        for (let i = 0; i < 4; i++) {
            const pod = group(`Keturunan F${i + 1}`);
            pod.position.set(0.35 + i * 0.65, 1.32, 0.1);
            addOn(pod, new THREE.CylinderGeometry(0.16, 0.12, 0.24, 18), mat('#92400e', 0.7, 0), [0, 0.12, 0]);
            addOn(pod, new THREE.CylinderGeometry(0.03, 0.03, 0.45, 10), mat('#15803d', 0.5, 0), [0, 0.42, 0]);
            const flower = addOn(pod, new THREE.SphereGeometry(0.19, 18, 14), new THREE.MeshStandardMaterial({ color: '#a855f7', emissive: '#7e22ce', emissiveIntensity: 0.4 }), [0, 0.72, 0]);

            const badgeCanvas = document.createElement('canvas');
            badgeCanvas.width = 128;
            badgeCanvas.height = 64;
            const badgeTex = new THREE.CanvasTexture(badgeCanvas);
            badgeTex.colorSpace = THREE.SRGBColorSpace;
            const badge = new THREE.Sprite(new THREE.SpriteMaterial({ map: badgeTex, transparent: true }));
            badge.position.set(0, 1.12, 0);
            badge.scale.set(0.46, 0.23, 1);
            pod.add(badge);
            flower.userData.badgeCanvas = badgeCanvas;
            flower.userData.badgeTex = badgeTex;
            state.genOffspring.push(flower);
        }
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
            const cycle = a.time + 0.65;
            const sec = Math.min(a.time, ((t - a.start) * 1.4) % cycle);
            const rad = (a.angle * Math.PI) / 180;
            const x = a.speed * Math.cos(rad) * sec;
            const y = a.speed * Math.sin(rad) * sec - 0.5 * a.gravity * sec * sec;
            state.projectile.position.set(-1.35 + x * 0.3, 1.98 + Math.max(y * 0.3, -1.55), 0.1);
        }
        if (type === 'chemistry' && state.reaction) {
            state.bubbles.forEach((b, i) => {
                b.visible = true;
                const progress = (t * (0.72 + (i % 5) * 0.12) + i * 0.13) % 1;
                b.position.y = 1.38 + progress * 1.15;
                b.position.x = 0.85 + Math.sin(t * 3.4 + i * 1.3) * 0.27;
                b.position.z = 0.1 + Math.cos(t * 2.7 + i * 0.9) * 0.24;
                b.material.opacity = (1 - progress * 0.7) * 0.9;
            });
            state.chemFoam?.forEach((foam, i) => {
                foam.visible = true;
                const prog = (t * 0.48 + i * 0.11) % 1;
                foam.position.y = 1.65 + prog * 0.85;
                foam.position.x = 0.85 + Math.sin(t * 2.2 + i) * 0.24;
                foam.material.opacity = (1 - prog) * 0.72;
            });
            if (state.beakerLiquid) {
                state.beakerLiquid.position.y = 0.2 + Math.sin(t * 8) * 0.012;
            }
        }
        if (type === 'electrical' && state.resistorMeshes?.length === 2) {
            const isParallel = state.circuitType === 'parallel';
            const r1Target = isParallel ? new THREE.Vector3(0, 0.15, -0.38) : new THREE.Vector3(-0.7, 0.15, 0);
            const r2Target = isParallel ? new THREE.Vector3(0, 0.15, 0.38) : new THREE.Vector3(0.6, 0.15, 0);
            state.resistorMeshes[0].position.lerp(r1Target, 0.12);
            state.resistorMeshes[1].position.lerp(r2Target, 0.12);
        }
        if (type === 'electrical' && state.switchOn) {
            const speed = state.circuitSpeed || 0.22;
            const isParallel = state.circuitType === 'parallel';
            state.electronDots.forEach((dot, i) => {
                dot.visible = true;
                const p = (t * speed + i / state.electronDots.length) % 1;
                const branchZ = isParallel ? (i % 2 === 0 ? -0.33 : 0.43) : 0.05;
                const zPos = p > 0.22 && p < 0.78 ? branchZ : 0.28;
                dot.position.set(-2.0 + p * 4.15, 1.62 + Math.sin(p * Math.PI) * 0.2, zPos);
            });
        } else if (type === 'electrical') {
            state.electronDots.forEach((d) => { d.visible = false; });
        }
        if (type === 'newton' && state.newtonMotion?.active && state.newtonBlock) {
            const acc = Math.max(0.4, state.newtonMotion.acc);
            const maxT = Math.sqrt((2 * 3.45) / acc);
            const dt = (t - state.newtonMotion.start) % (maxT + 0.65);
            const x = Math.min(1.85, -1.6 + 0.5 * acc * Math.min(dt, maxT) * Math.min(dt, maxT));
            state.newtonBlock.position.x = x;
            if (state.newtonArrowF) state.newtonArrowF.position.x = x - 0.75;
        }
        if (type === 'biology' && state.bioCellCluster) {
            state.bioCellCluster.position.x = Math.sin(t * 0.9) * 0.018;
            state.bioCellCluster.position.y = Math.cos(t * 0.7) * 0.014;
            if (state.bioStage && state.bioTargetStageY !== undefined) {
                state.bioStage.position.y += (state.bioTargetStageY - state.bioStage.position.y) * 0.12;
            }
            if (state.bioKnob && state.bioTargetKnobRot !== undefined) {
                state.bioKnob.rotation.x += (state.bioTargetKnobRot - state.bioKnob.rotation.x) * 0.12;
            }
            if (state.bioNosepiece && state.bioTargetNoseRot !== undefined) {
                state.bioNosepiece.rotation.y += (state.bioTargetNoseRot - state.bioNosepiece.rotation.y) * 0.12;
            }
            if (state.bioTargetScale !== undefined) {
                const cur = state.bioCellCluster.scale.x;
                const next = cur + (state.bioTargetScale - cur) * 0.12;
                state.bioCellCluster.scale.set(next, next, 1);
            }
        }
        if (type === 'mitosis' && state.mitosisChroms) {
            state.mitosisChroms.forEach((ch, i) => {
                if (ch.userData.targetPos) {
                    ch.position.lerp(ch.userData.targetPos, 0.08);
                    ch.position.y += Math.sin(t * 1.8 + i) * 0.0025;
                }
                if (ch.userData.targetRot !== undefined) {
                    ch.rotation.z += (ch.userData.targetRot - ch.rotation.z) * 0.08;
                }
            });
            if (state.mitosisMembrane && state.mitosisTargetScale) {
                state.mitosisMembrane.scale.lerp(state.mitosisTargetScale, 0.06);
            }
        }
        if (type === 'osmosis' && state.osmosisCell && state.osmosisTargetScale) {
            const cur = state.osmosisCell.scale.x;
            const next = cur + (state.osmosisTargetScale - cur) * 0.07;
            state.osmosisCell.scale.set(next, next, next);
            if (state.osmosisParticles && state.osmosisFlowDir !== undefined) {
                state.osmosisParticles.forEach((p, i) => {
                    const ang = (i / state.osmosisParticles.length) * Math.PI * 2 + t * 0.45;
                    const prog = (t * 0.32 + i * 0.17) % 1;
                    const r = state.osmosisFlowDir > 0
                        ? 0.95 - prog * 0.65
                        : state.osmosisFlowDir < 0
                            ? 0.3 + prog * 0.65
                            : 0.55 + Math.sin(t * 2 + i) * 0.25;
                    p.position.x = Math.cos(ang) * r;
                    p.position.z = Math.sin(ang) * r * 0.6;
                    p.position.y = 1.6 + ((i % 5) * 0.16) + Math.sin(t * 1.6 + i) * 0.06;
                });
            }
        }
        if (type === 'thermo' && state.thermoMercury && state.thermoTargetRatio !== undefined) {
            const cur = state.thermoMercury.scale.y;
            const next = cur + (state.thermoTargetRatio - cur) * 0.08;
            state.thermoMercury.scale.y = next;
            state.thermoMercury.position.y = -0.7 + next * 0.6;
            if (state.thermoLiquid && state.thermoTargetColor) {
                state.thermoLiquid.material.color.lerp(state.thermoTargetColor, 0.06);
                state.thermoLiquid.material.emissive.lerp(state.thermoTargetEmissive, 0.06);
            }
        }
        if (type === 'ph' && state.phLiquidMesh && state.phTargetLevel !== undefined) {
            const cur = state.phLiquidMesh.scale.y;
            const next = cur + (state.phTargetLevel - cur) * 0.08;
            state.phLiquidMesh.scale.y = next;
            state.phLiquidMesh.position.y = 0.24 * next;
            if (state.phLiquidMat && state.phTargetColor) {
                state.phLiquidMat.color.lerp(state.phTargetColor, 0.08);
                state.phLiquidMat.emissive.lerp(state.phTargetColor, 0.08);
            }
        }
        if (type === 'digestion' && state.digestTubes) {
            state.digestTubes.forEach((tube) => {
                if (tube.userData.targetColor) {
                    tube.material.color.lerp(tube.userData.targetColor, 0.06);
                    tube.material.emissive.lerp(tube.userData.targetEmissive, 0.06);
                }
            });
        }
        if (type === 'genetics' && state.genOffspring) {
            state.genOffspring.forEach((pod, i) => {
                if (pod.userData.targetColor) {
                    pod.material.color.lerp(pod.userData.targetColor, 0.09);
                    pod.material.emissive.lerp(pod.userData.targetEmissive, 0.09);
                }
                const curS = pod.scale.x;
                const nextS = curS + (1 - curS) * 0.1;
                pod.scale.set(nextS, nextS, nextS);
                pod.position.y = 0.72 + Math.sin(t * 2.1 + i * 0.9) * 0.015;
            });
        }
        if (type === 'newton' && state.newtonBlock && state.newtonTargetScale !== undefined) {
            const cur = state.newtonBlock.scale.x;
            const next = cur + (state.newtonTargetScale - cur) * 0.1;
            state.newtonBlock.scale.set(next, next, next);
        }
        if (type === 'photosynthesis' && state.photoBubbles) {
            const speed = Math.max(0.05, (state.photoRate || 0) / 45);
            state.photoBubbles.forEach((b, i) => {
                b.visible = (state.photoRate || 0) > 1;
                if (b.visible) {
                    b.position.y = 1.45 + ((t * speed + i * 0.17) % 1.15);
                    b.position.x = 0.65 + Math.sin(t * 3 + i) * 0.08;
                }
            });
        }
        if (type === 'digestion' && state.digestBubbles) {
            const act = (state.digestActivity || 0) / 100;
            state.digestBubbles.forEach((b, i) => {
                b.visible = act > 0.08;
                if (b.visible) {
                    b.position.y = 1.52 + ((t * (0.25 + act * 0.75) + i * 0.14) % 0.65);
                }
            });
        }
        if (type === 'circulation' && state.circHeart && state.circRbc) {
            const beatFreq = ((state.circBpm || 72) / 60) * Math.PI * 2;
            const pulse = 1 + Math.max(0, Math.sin(t * beatFreq)) * 0.14;
            state.circHeart.scale.set(0.95 * pulse, 1.25 * pulse, 0.85 * pulse);
            const flowSpeed = (state.circBpm || 72) / 220;
            state.circRbc.forEach((item) => {
                const p = (t * flowSpeed + item.offset) % 1;
                const pt = (item.isArtery ? state.circArteryCurve : state.circVeinCurve).getPointAt(p);
                item.mesh.position.copy(pt);
            });
        }
        if (type === 'genetics' && state.dnaGroup) {
            state.dnaGroup.rotation.y = t * 0.75;
        }
        if (type === 'waves' && state.waveNodes) {
            const { f, lambda, amp } = state.waveParams || { f: 2, lambda: 1.5, amp: 0.35 };
            state.waveNodes.forEach((node, i) => {
                const x = -2.4 + i * 0.2;
                node.position.y = 2.1 + amp * Math.sin((2 * Math.PI / lambda) * x - 2 * Math.PI * f * t);
            });
            if (state.waveLine) {
                state.waveLine.geometry.setFromPoints(state.waveNodes.map((n) => n.position));
            }
        }
        if (type === 'thermo' && state.thermoHeated) {
            state.thermoFlameLayers?.forEach((layer) => {
                const flicker = Math.sin(t * layer.speed + layer.phase) * 0.14 + Math.cos(t * (layer.speed * 0.7) + layer.phase) * 0.08;
                const s = layer.baseS * (1 + flicker);
                layer.sprite.scale.set(s, s * 1.35, 1);
                layer.sprite.position.y = layer.baseY + Math.sin(t * 16 + layer.phase) * 0.015;
                layer.sprite.position.x = Math.sin(t * 12 + layer.phase) * 0.018;
            });
            if (state.thermoFlameLight) {
                state.thermoFlameLight.intensity = 2.8 + Math.sin(t * 22) * 0.65;
            }
            state.thermoBubbles?.forEach((b, i) => {
                b.visible = true;
                b.position.y = 0.08 + ((t * 0.45 + i * 0.19) % 0.56);
            });
            state.thermoSteam?.forEach((st, i) => {
                st.visible = true;
                const prog = (t * 0.38 + i * 0.17) % 1;
                st.position.y = 0.98 + prog * 0.95;
                st.position.x = Math.sin(t * 1.5 + i) * 0.14;
                st.material.opacity = (1 - prog) * 0.42;
            });
        }
        if (type === 'atom' && state.atomElectrons && state.atomConfig) {
            const radii = [0.65, 1.15, 1.65];
            let idx = 0;
            state.atomConfig.forEach((count, shellIdx) => {
                const r = radii[shellIdx] || 1.65;
                for (let j = 0; j < count; j++) {
                    const e = state.atomElectrons[idx++];
                    if (!e) continue;
                    e.visible = true;
                    const angle = t * (1.5 - shellIdx * 0.35) + (j / count) * Math.PI * 2;
                    e.position.set(Math.cos(angle) * r, Math.sin(angle) * r * Math.cos(Math.PI * 0.18), Math.sin(angle) * r * Math.sin(Math.PI * 0.18));
                }
            });
            for (let k = idx; k < state.atomElectrons.length; k++) {
                state.atomElectrons[k].visible = false;
            }
        }
        if (type === 'osmosis' && state.osmosisParticles) {
            state.osmosisParticles.forEach((p, i) => {
                p.position.y = 1.45 + ((t * 0.25 + i * 0.23) % 0.9);
                p.position.x = Math.sin(t * 1.1 + i * 1.7) * 0.78;
            });
        }
        if (type === 'ph' && state.phDrop) {
            state.phDrop.visible = Boolean(state.phDropActive);
            if (state.phDropActive) {
                state.phDrop.position.y = 1.48 - ((t * 1.3) % 0.95);
            }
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
            state.chemFoam?.forEach((f) => { f.visible = false; });
        },
        setCircuit(params) {
            if (type !== 'electrical') return;
            state.switchOn = params.on;
            state.circuitType = params.type || 'series';
            const isParallel = state.circuitType === 'parallel';
            state.seriesWires?.forEach((w) => { w.visible = !isParallel; });
            state.parallelWires?.forEach((w) => { w.visible = isParallel; });

            const r1 = Number(params.r1 || 100);
            const r2 = Number(params.r2 || 220);
            const v = Number(params.voltage || 9);
            const rTotal = isParallel ? (r1 * r2) / (r1 + r2) : r1 + r2;
            const current = v / Math.max(1, rTotal);
            const power = v * current;
            const brightness = Math.min(1, Math.max(0.18, power / 2.5));

            state.circuitSpeed = Math.min(0.85, 0.16 + current * 1.4);
            state.lampMaterial.emissive.set(params.on ? '#ffcf54' : '#000000');
            state.lampMaterial.emissiveIntensity = params.on ? 1.0 + brightness * 3.5 : 0.1;
            state.lampMaterial.color.set(params.on ? '#fff6cf' : '#e8e4ce');
            if (state.lampLight) state.lampLight.intensity = params.on ? 2.5 + brightness * 7.5 : 0;
            if (state.lampHalo) state.lampHalo.material.opacity = params.on ? 0.3 + brightness * 0.65 : 0;
        },
        setBiology(params) {
            if (type !== 'biology') return;
            const isPlant = params.specimen === 'plant';
            const isStained = params.staining === 'stained';
            const mag = Number(params.magnification || 100);
            const focus = Number(params.focus ?? 75);

            if (state.bioPlantGroup) state.bioPlantGroup.visible = isPlant;
            if (state.bioAnimalGroup) state.bioAnimalGroup.visible = !isPlant;

            if (state.bioStage) state.bioTargetStageY = 0.78 + (focus / 100) * 0.16;
            if (state.bioKnob) state.bioTargetKnobRot = (focus / 100) * Math.PI * 1.5;
            if (state.bioNosepiece) state.bioTargetNoseRot = mag === 40 ? -0.45 : mag === 400 ? 0.45 : 0;
            if (state.bioCellCluster) {
                const zoomScale = mag === 40 ? 0.56 : mag === 400 ? 1.24 : 0.88;
                const blurOffset = Math.abs(focus - 75) / 100;
                state.bioTargetScale = zoomScale * (1 + blurOffset * 0.18);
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
        setNewton(params) {
            if (type !== 'newton') return;
            state.newtonTargetScale = 0.75 + (params.m / 10) * 0.55;
            if (state.newtonArrowF) {
                const arrowScale = 0.45 + (params.F / 60) * 1.15;
                state.newtonArrowF.scale.set(arrowScale, 1, 1);
            }
            if (state.newtonTrackMat) {
                state.newtonTrackMat.color.set(params.mu <= 0.1 ? '#b8e6f5' : params.mu >= 0.4 ? '#4c5257' : '#b07c4f');
            }
            if (params.animate && params.acc > 0) {
                if (state.newtonBlock) state.newtonBlock.position.x = -1.6;
                state.newtonMotion = { active: true, start: clock.getElapsedTime(), acc: params.acc };
            } else {
                state.newtonMotion = { active: false, start: 0, acc: 0 };
                if (state.newtonBlock) state.newtonBlock.position.x = params.animate ? -1.56 : -1.6;
                if (state.newtonArrowF) state.newtonArrowF.position.x = -2.35;
            }
        },
        setThermo(params) {
            if (type !== 'thermo') return;
            state.thermoHeated = Boolean(params.heated);
            if (state.thermoFlame) {
                state.thermoFlame.visible = state.thermoHeated;
                const fs = 0.85 + (params.Q / 120000) * 0.55;
                state.thermoFlame.scale.set(fs, fs, fs);
            }
            if (state.thermoFlameLight && !state.thermoHeated) {
                state.thermoFlameLight.intensity = 0;
            }
            if (!state.thermoHeated) {
                state.thermoBubbles?.forEach((b) => { b.visible = false; });
                state.thermoSteam?.forEach((st) => { st.visible = false; });
            }
            if (state.thermoMercury) {
                state.thermoTargetRatio = Math.min(1, Math.max(0.15, (params.finalT - 20) / 100));
            }
            if (state.thermoLiquid) {
                const massScale = 0.45 + (params.m || 0.5) * 0.72;
                state.thermoLiquid.scale.y = massScale;
                state.thermoLiquid.position.y = 0.34 * massScale;
                const col = params.finalT > 70 ? '#f59e0b' : params.finalT > 45 ? '#38bdf8' : '#0ea5e9';
                state.thermoTargetColor = new THREE.Color(col);
                state.thermoTargetEmissive = new THREE.Color(params.finalT > 70 ? '#d97706' : '#0284c7');
            }
        },
        setWaves(params) {
            if (type !== 'waves') return;
            state.waveParams = params;
        },
        setPh(params) {
            if (type !== 'ph' || !state.phLiquidMat) return;
            const ph = params.ph;
            const col = ph < 3.5 ? '#ef4444' : ph < 5.5 ? '#f97316' : ph < 6.6 ? '#eab308' : ph <= 7.5 ? '#22c55e' : ph < 10.5 ? '#3b82f6' : '#8b5cf6';
            state.phTargetColor = new THREE.Color(col);
            if (state.phLcdCanvas && state.phLcdTex) {
                drawPhLcd(state.phLcdCanvas, ph, col);
                state.phLcdTex.needsUpdate = true;
            }
            if (state.phLiquidMesh) {
                state.phTargetLevel = 0.8 + ((params.titrant || 0) / 50) * 0.55;
            }
            state.phDropActive = Boolean(params.drop);
        },
        setAtom(params) {
            if (type !== 'atom') return;
            state.atomConfig = params.shells || [2, 4];
            if (state.atomShells) {
                state.atomShells.forEach((ring, i) => { ring.visible = i < state.atomConfig.length; });
            }
        },
        setOsmosis(params) {
            if (type !== 'osmosis') return;
            const isPlant = params.cellType === 'plant';
            if (state.osmosisWall) state.osmosisWall.visible = isPlant;
            state.osmosisFlowDir = params.solution === 'hypotonic' ? 1 : params.solution === 'hypertonic' ? -1 : 0;
            state.osmosisTargetScale = params.solution === 'hypotonic' ? (isPlant ? 1.18 : 1.35) : params.solution === 'hypertonic' ? 0.72 : 1.0;
            if (state.osmosisCell) {
                state.osmosisCell.material.color.set(isPlant ? '#6bd196' : '#f29eb0');
            }
        },
        setPhotosynthesis(params) {
            if (type !== 'photosynthesis') return;
            state.photoRate = params.rate;
            const col = params.lampColor === 'red' ? '#f87171' : params.lampColor === 'green' ? '#4ade80' : '#fef08a';
            if (state.photoLight) {
                state.photoLight.intensity = (params.light / 100) * 5;
                state.photoLight.color.set(col);
            }
            if (state.photoGlow) {
                state.photoGlow.material.opacity = (params.light / 100) * 0.85;
                state.photoGlow.material.color.set(col);
            }
        },
        setDigestion(params) {
            if (type !== 'digestion') return;
            state.digestActivity = params.activity;
            const activeIdx = params.enz === 'pepsin' ? 1 : params.enz === 'lipase' ? 2 : 0;
            state.digestTubes?.forEach((tube, idx) => {
                const isSelected = idx === activeIdx;
                tube.scale.set(isSelected ? 1.15 : 0.92, isSelected ? 1.08 : 0.92, isSelected ? 1.15 : 0.92);
                if (!isSelected) {
                    tube.userData.targetColor = new THREE.Color('#1e293b');
                    tube.userData.targetEmissive = new THREE.Color('#0f172a');
                } else if (params.denatured) {
                    tube.userData.targetColor = new THREE.Color('#7f1d1d');
                    tube.userData.targetEmissive = new THREE.Color('#450a0a');
                } else {
                    const col = params.activity > 70 ? '#fde047' : params.activity > 35 ? '#38bdf8' : '#1e3a8a';
                    tube.userData.targetColor = new THREE.Color(col);
                    tube.userData.targetEmissive = new THREE.Color(col);
                }
            });
        },
        setCirculation(params) {
            if (type !== 'circulation') return;
            state.circBpm = params.bpm;
            const o2 = Number(params.o2 ?? 21);
            const rbcColor = o2 < 16 ? '#9333ea' : o2 > 24 ? '#ff6b6b' : '#fca5a5';
            state.circRbc?.forEach((item) => {
                if (item.isArtery) item.mesh.material.color.set(rbcColor);
            });
        },
        setMitosis(params) {
            if (type !== 'mitosis' || !state.mitosisChroms) return;
            const ph = params.phase;
            const isMeiosis = params.divType === 'meiosis';
            state.mitosisChroms.forEach((ch, i) => {
                const pair = Math.floor(i / 2);
                const side = i % 2 === 0 ? -1 : 1;
                const qy = isMeiosis && (ph === 'anaphase' || ph === 'telophase') ? (i < 4 ? 0.35 : -0.35) : (pair - 1.5) * (ph === 'telophase' ? 0.16 : 0.24);
                if (ph === 'prophase') {
                    ch.userData.targetPos = new THREE.Vector3(side * 0.12 + Math.sin(i) * 0.25, (pair - 1.5) * 0.22, 0.1);
                    ch.userData.targetRot = i * 0.5;
                } else if (ph === 'metaphase') {
                    ch.userData.targetPos = new THREE.Vector3(side * (isMeiosis ? 0.12 : 0.04), (pair - 1.5) * 0.28, 0.08);
                    ch.userData.targetRot = 0;
                } else if (ph === 'anaphase') {
                    ch.userData.targetPos = new THREE.Vector3(side * 0.55, qy, 0.08);
                    ch.userData.targetRot = side * 0.25;
                } else {
                    ch.userData.targetPos = new THREE.Vector3(side * 0.72, qy, 0.08);
                    ch.userData.targetRot = i * 0.4;
                }
            });
            state.mitosisTargetScale = new THREE.Vector3(
                ph === 'telophase' ? 1.55 : ph === 'anaphase' ? 1.4 : 1.25,
                ph === 'telophase' ? (isMeiosis ? 1.15 : 0.78) : 0.95,
                0.85
            );
        },
        setGenetics(params) {
            if (type !== 'genetics' || !state.genOffspring) return;
            (params.offspring || []).forEach((geno, i) => {
                const pod = state.genOffspring[i];
                if (!pod) return;
                const isDom = geno.includes('A');
                const hex = isDom ? '#a855f7' : '#facc15';
                pod.userData.targetColor = new THREE.Color(hex);
                pod.userData.targetEmissive = new THREE.Color(isDom ? '#7e22ce' : '#ca8a04');
                pod.scale.set(0.35, 0.35, 0.35);

                const c = pod.userData.badgeCanvas;
                const tex = pod.userData.badgeTex;
                if (c && tex) {
                    const ctx = c.getContext('2d');
                    ctx.clearRect(0, 0, c.width, c.height);
                    ctx.fillStyle = 'rgba(15, 29, 32, 0.88)';
                    ctx.fillRect(6, 6, c.width - 12, c.height - 12);
                    ctx.strokeStyle = hex;
                    ctx.lineWidth = 4;
                    ctx.strokeRect(6, 6, c.width - 12, c.height - 12);
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 28px monospace';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(geno, c.width / 2, c.height / 2);
                    tex.needsUpdate = true;
                }
            });
        },
    };
}

function addBox(scene, position, size, material, shadow=true) { const mesh=new THREE.Mesh(new THREE.BoxGeometry(...size),material);mesh.position.set(...position);mesh.castShadow=shadow;mesh.receiveShadow=true;scene.add(mesh);return mesh; }
