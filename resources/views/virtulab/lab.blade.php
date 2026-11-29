@extends('layouts.app')

@section('title', $pageTitle ?? $lab['name'])

@section('content')
@php
    $startInPractice = request('mode') === 'practice';
    $simMode = $lab['sim_mode'] ?? $lab['slug'];
@endphp
<div class="vl-lab-page" data-lab="{{ $simMode }}" id="virtulabLab">
    <div class="vl-lab-heading">
        <div>
            <a class="vl-back-link" href="{{ $lab['back_url'] ?? route('virtulab.index') }}"><i class="vl-icon vl-icon-arrow-left"></i> {{ $lab['back_label'] ?? 'Semua laboratorium' }}</a>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>{{ $lab['eyebrow'] }}</div>
            <h1>{{ $lab['name'] }}</h1>
            <p class="vl-lead">{{ $lab['short'] }}</p>
        </div>
        <div class="vl-lab-meta"><span><i class="vl-icon vl-icon-clock"></i>{{ $lab['duration'] }}</span><span><i class="vl-icon vl-icon-signal"></i>{{ $lab['level'] }}</span></div>
    </div>

    <div class="vl-mode-tabs" role="tablist" aria-label="Mode pembelajaran">
        <button class="vl-mode-tab {{ $startInPractice ? '' : 'is-active' }}" data-mode="theory" role="tab" aria-selected="{{ $startInPractice ? 'false' : 'true' }}"><i class="vl-icon vl-icon-book"></i><span><strong>01 · TEORI</strong><small>Pelajari konsep dasar</small></span></button>
        <div class="vl-tab-connector"></div>
        <button class="vl-mode-tab {{ $startInPractice ? 'is-active' : '' }}" data-mode="practice" role="tab" aria-selected="{{ $startInPractice ? 'true' : 'false' }}"><i class="vl-icon vl-icon-lab"></i><span><strong>02 · PRAKTIK</strong><small>Lakukan eksperimen</small></span></button>
    </div>

    <section class="vl-mode-panel {{ $startInPractice ? '' : 'is-active' }}" data-panel="theory" role="tabpanel" @if($startInPractice) hidden @endif>
        <div class="vl-theory-layout">
            <article class="vl-theory-main">
                <div class="vl-content-kicker">PENGANTAR MATERI</div>
                <h2>Memahami {{ strtolower($lab['name']) }}</h2>
                <p class="vl-theory-intro whitespace-pre-line">{{ $lab['theory'] }}</p>
                <div class="vl-objective-box"><span class="vl-objective-icon"><i class="vl-icon vl-icon-target"></i></span><div><strong>Tujuan pembelajaran</strong><p>{{ $lab['objective'] }}</p></div></div>
                <h3>Konsep penting</h3>
                <div class="vl-concept-list">
                    @foreach($lab['concepts'] as $index => $concept)
                        <div class="vl-concept-item"><span class="vl-concept-number">0{{ $index + 1 }}</span><div><strong>{{ $concept['title'] }}</strong><p>{{ $concept['body'] }}</p></div></div>
                    @endforeach
                </div>
            </article>
            <aside class="vl-theory-aside">
                <div class="vl-formula-card"><div class="vl-aside-heading"><span class="vl-aside-icon"><i class="vl-icon vl-icon-function"></i></span><span><strong>Rumus & persamaan</strong><small>Referensi eksperimen</small></span></div>
                    @foreach($lab['formulas'] as $formula)
                        <div class="vl-formula-row"><small>{{ $formula['label'] }}</small><strong>{{ $formula['value'] }}</strong></div>
                    @endforeach
                </div>
                <div class="vl-info-card"><i class="vl-icon vl-icon-lightbulb"></i><div><strong>Siap untuk praktik?</strong><p>Setelah memahami konsep, lanjutkan ke ruang praktik untuk mencoba eksperimen secara langsung.</p><button class="vl-button vl-button-primary vl-full" data-go-practice>Masuk ruang praktik <i class="vl-icon vl-icon-arrow-right"></i></button></div></div>
            </aside>
        </div>
    </section>

    <section class="vl-mode-panel {{ $startInPractice ? 'is-active' : '' }}" data-panel="practice" role="tabpanel" @if(! $startInPractice) hidden @endif>
        <div class="vl-practice-intro"><div><div class="vl-content-kicker">VIRTUAL EXPERIMENT ROOM</div><h2>Ruang praktik {{ strtolower($lab['subject']) }}</h2><p>Interaksikan peralatan, ubah parameter, lalu jalankan eksperimen untuk mengamati hasilnya.</p></div><span class="vl-practice-status"><i></i> SIMULASI SIAP</span></div>
        <div class="vl-practice-layout">
            <section class="vl-scene-card">
                <div class="vl-scene-toolbar"><div><span class="vl-scene-live-dot"></span><strong>WORKBENCH · {{ strtoupper($simMode) }}</strong></div><div class="vl-scene-tools"><button type="button" data-camera="reset" title="Reset kamera"><i class="vl-icon vl-icon-focus"></i></button><button type="button" data-camera="zoom-in" title="Perbesar"><i class="vl-icon vl-icon-plus"></i></button><button type="button" data-camera="zoom-out" title="Perkecil"><i class="vl-icon vl-icon-minus"></i></button></div></div>
                <div class="vl-scene-viewport" id="vlSceneViewport" data-lab="{{ $simMode }}">
                    <div class="vl-scene-loading" id="vlSceneLoading"><span class="vl-loader"></span><strong>Menyiapkan ruang praktik</strong><small>Memuat peralatan laboratorium semi-3D…</small></div>
                    <div class="vl-scene-hint"><i class="vl-icon vl-icon-mouse"></i> Semi-3D Interaktif · Klik alat atau bahan untuk berinteraksi</div>
                    <div class="vl-scene-label" id="vlSceneLabel">{{ strtoupper($lab['subject']) }} · SEMI-3D WORKBENCH</div>
                </div>
                <div class="vl-scene-caption"><span><i class="vl-icon vl-icon-info"></i> Simulasi laboratorium realistis interaktif</span><span id="vlSelectedObject">Belum ada objek dipilih</span></div>
            </section>

            <aside class="vl-control-card">
                <div class="vl-control-head"><span class="vl-control-icon"><i class="vl-icon vl-icon-sliders"></i></span><div><strong>Panel eksperimen</strong><small>Atur variabel percobaan</small></div></div>

                @if($simMode === 'physics')
                    <div class="vl-control-group"><label for="physicsSpeed">Kecepatan awal <output id="physicsSpeedValue">18 m/s</output></label><input type="range" min="5" max="30" step="1" value="18" id="physicsSpeed" data-param="speed"><div class="vl-range-labels"><span>5 m/s</span><span>30 m/s</span></div></div>
                    <div class="vl-control-group"><label for="physicsAngle">Sudut elevasi <output id="physicsAngleValue">45°</output></label><input type="range" min="10" max="80" step="1" value="45" id="physicsAngle" data-param="angle"><div class="vl-range-labels"><span>10°</span><span>80°</span></div></div>
                    <div class="vl-control-group"><label for="physicsGravity">Gravitasi</label><select id="physicsGravity" data-param="gravity"><option value="9.81">Bumi · 9,81 m/s²</option><option value="1.62">Bulan · 1,62 m/s²</option><option value="3.71">Mars · 3,71 m/s²</option></select></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Klik peluncur untuk memilih, lalu atur kecepatan dan sudut melalui panel ini.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runPhysics"><i class="vl-icon vl-icon-play"></i> Jalankan peluncuran</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset percobaan</button>
                @elseif($simMode === 'newton')
                    <div class="vl-control-group"><label for="newtonForce">Gaya dorong (F) <output id="newtonForceValue">25 N</output></label><input type="range" min="5" max="60" step="1" value="25" id="newtonForce"><div class="vl-range-labels"><span>5 N</span><span>60 N</span></div></div>
                    <div class="vl-control-group"><label for="newtonMass">Massa balok (m) <output id="newtonMassValue">4 kg</output></label><input type="range" min="1" max="10" step="0.5" value="4" id="newtonMass"><div class="vl-range-labels"><span>1 kg</span><span>10 kg</span></div></div>
                    <div class="vl-control-group"><label for="newtonSurface">Permukaan lintasan (μ)</label><select id="newtonSurface"><option value="0.05">Es Licin · μ = 0,05</option><option value="0.25" selected>Kayu Halus · μ = 0,25</option><option value="0.55">Karet Kasar · μ = 0,55</option></select></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Ubah gaya dorong dan koefisien gesek untuk melihat Hukum II Newton (ΣF = m·a).</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runNewton"><i class="vl-icon vl-icon-play"></i> Dorong balok</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset posisi balok</button>
                @elseif($simMode === 'thermo')
                    <div class="vl-control-group"><label for="thermoSubstance">Jenis zat cair</label><select id="thermoSubstance"><option value="4184" selected>Air (c = 4.184 J/kg°C)</option><option value="2440">Etanol (c = 2.440 J/kg°C)</option><option value="2000">Minyak (c = 2.000 J/kg°C)</option></select></div>
                    <div class="vl-control-group"><label for="thermoMass">Massa zat (m) <output id="thermoMassValue">0.5 kg</output></label><input type="range" min="0.2" max="1.0" step="0.1" value="0.5" id="thermoMass"><div class="vl-range-labels"><span>0,2 kg</span><span>1,0 kg</span></div></div>
                    <div class="vl-control-group"><label for="thermoHeat">Energi kalor (Q) <output id="thermoHeatValue">40 kJ</output></label><input type="range" min="10" max="120" step="5" value="40" id="thermoHeat"><div class="vl-range-labels"><span>10 kJ</span><span>120 kJ</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati kenaikan kolom raksa termometer sesuai persamaan Q = m·c·ΔT.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runThermo"><i class="vl-icon vl-icon-play"></i> Panaskan zat</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Dinginkan ke suhu ruang</button>
                @elseif($simMode === 'waves')
                    <div class="vl-control-group"><label for="waveFreq">Frekuensi (f) <output id="waveFreqValue">2.0 Hz</output></label><input type="range" min="0.5" max="5.0" step="0.5" value="2.0" id="waveFreq"><div class="vl-range-labels"><span>0,5 Hz</span><span>5,0 Hz</span></div></div>
                    <div class="vl-control-group"><label for="waveLambda">Panjang gelombang (λ) <output id="waveLambdaValue">1.5 m</output></label><input type="range" min="0.5" max="3.0" step="0.25" value="1.5" id="waveLambda"><div class="vl-range-labels"><span>0,5 m</span><span>3,0 m</span></div></div>
                    <div class="vl-control-group"><label for="waveAmp">Amplitudo (A) <output id="waveAmpValue">0.35 m</output></label><input type="range" min="0.1" max="0.6" step="0.05" value="0.35" id="waveAmp"><div class="vl-range-labels"><span>0,1 m</span><span>0,6 m</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Ubah frekuensi dan panjang gelombang untuk mengamati cepat rambat v = λ·f.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runWaves"><i class="vl-icon vl-icon-play"></i> Ukur gelombang</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset osilasi</button>
                @elseif($simMode === 'chemistry')
                    <div class="vl-control-group"><label for="vinegarVolume">Volume cuka <output id="vinegarValue">30 mL</output></label><input type="range" min="10" max="100" step="5" value="30" id="vinegarVolume" data-param="vinegar"><div class="vl-range-labels"><span>10 mL</span><span>100 mL</span></div></div>
                    <div class="vl-control-group"><label for="bakingSoda">Massa soda kue <output id="sodaValue">1 g</output></label><input type="range" min="0.5" max="8" step="0.5" value="1" id="bakingSoda" data-param="soda"><div class="vl-range-labels"><span>0,5 g</span><span>8 g</span></div></div>
                    <div class="vl-material-actions"><span class="vl-material-label">TAMBAHKAN BAHAN</span><div><button type="button" class="vl-material-button" id="addVinegar"><span class="vl-material-swatch vinegar-swatch"></span><span><strong>Cuka</strong><small>Tuang ke beaker</small></span><i class="vl-icon vl-icon-plus"></i></button><button type="button" class="vl-material-button" id="addSoda"><span class="vl-material-swatch soda-swatch"></span><span><strong>Soda kue</strong><small>Tambahkan serbuk</small></span><i class="vl-icon vl-icon-plus"></i></button></div></div>
                    <button class="vl-button vl-button-primary vl-full" id="runChemistry"><i class="vl-icon vl-icon-flask"></i> Mulai reaksi</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Bersihkan beaker</button>
                @elseif($simMode === 'ph')
                    <div class="vl-control-group"><label for="phSolution">Larutan uji (25 mL)</label><select id="phSolution"><option value="1.5">HCl 0,03 M (Asam Kuat)</option><option value="3.2" selected>CH₃COOH 0,1 M (Asam Lemah)</option><option value="7.0">Air Murni (Netral)</option><option value="10.8">NH₃ 0,1 M (Basa Lemah)</option><option value="13.0">NaOH 0,1 M (Basa Kuat)</option></select></div>
                    <div class="vl-control-group"><label for="phTitrant">Tetesan titran NaOH <output id="phTitrantValue">0 mL</output></label><input type="range" min="0" max="50" step="2" value="0" id="phTitrant"><div class="vl-range-labels"><span>0 mL</span><span>50 mL</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Geser volume titran dari buret untuk melihat perubahan warna indikator universal.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runPh"><i class="vl-icon vl-icon-flask"></i> Ukur pH &amp; warna</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset titrasi</button>
                @elseif($simMode === 'atom')
                    <div class="vl-control-group"><label for="atomElement">Pilih unsur kimia</label><select id="atomElement"><option value="1">Hidrogen (₁H · 1 e⁻)</option><option value="6" selected>Karbon (₆C · 6 e⁻)</option><option value="8">Oksigen (₈O · 8 e⁻)</option><option value="11">Natrium (₁₁Na · 11 e⁻)</option><option value="17">Klorin (₁₇Cl · 17 e⁻)</option></select></div>
                    <div class="vl-control-group"><label>Mode kestabilan</label><div class="vl-segmented" id="atomMode"><button type="button" class="is-active" data-atom-mode="neutral">Atom Netral</button><button type="button" data-atom-mode="ion">Bentuk Ion</button></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati susunan elektron pada kulit K, L, M dan kecenderungan ikatan kimianya.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runAtom"><i class="vl-icon vl-icon-play"></i> Analisis konfigurasi</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset model atom</button>
                @elseif($simMode === 'biology')
                    <div class="vl-control-group">
                        <label for="bioSpecimen">Preparat mikroskop</label>
                        <select id="bioSpecimen">
                            <option value="plant">Sel Tumbuhan (Elodea)</option>
                            <option value="animal">Sel Hewan (Epitel Pipi)</option>
                        </select>
                    </div>
                    <div class="vl-control-group">
                        <label>Perbesaran total</label>
                        <div class="vl-segmented" id="bioMagnification" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                            <button type="button" data-mag="40">40×</button>
                            <button type="button" class="is-active" data-mag="100">100×</button>
                            <button type="button" data-mag="400">400×</button>
                        </div>
                    </div>
                    <div class="vl-control-group">
                        <label for="bioFocus">Fokus mikrometer <output id="bioFocusValue">75%</output></label>
                        <input type="range" min="0" max="100" step="1" value="75" id="bioFocus" data-param="focus">
                        <div class="vl-range-labels"><span>Kabur</span><span>Tajam (75%)</span><span>Lewat fokus</span></div>
                    </div>
                    <div class="vl-control-group">
                        <label>Pewarnaan preparat</label>
                        <div class="vl-segmented" id="bioStaining">
                            <button type="button" class="is-active" data-stain="natural">Alami</button>
                            <button type="button" data-stain="stained">Metilen Biru</button>
                        </div>
                    </div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Putar lensa objektif atau geser fokus mikrometer untuk melihat organel sel dengan tajam.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runBiology"><i class="vl-icon vl-icon-play"></i> Amati preparat</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset pengamatan</button>
                @elseif($simMode === 'osmosis')
                    <div class="vl-control-group"><label>Jenis sel uji</label><div class="vl-segmented" id="osmosisCell"><button type="button" class="is-active" data-cell="plant">Sel Tumbuhan</button><button type="button" data-cell="animal">Sel Hewan</button></div></div>
                    <div class="vl-control-group"><label for="osmosisSolution">Konsentrasi larutan luar</label><select id="osmosisSolution"><option value="hypotonic">Hipotonik (0,05 M · Encer)</option><option value="isotonic" selected>Isotonik (0,30 M · Seimbang)</option><option value="hypertonic">Hipertonik (0,80 M · Pekat)</option></select></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati pergerakan partikel dan perubahan volume sel akibat osmosis air.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runOsmosis"><i class="vl-icon vl-icon-play"></i> Jalankan osmosis</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset ke isotonik</button>
                @elseif($simMode === 'photosynthesis')
                    <div class="vl-control-group"><label for="photoLight">Intensitas cahaya <output id="photoLightValue">75%</output></label><input type="range" min="0" max="100" step="5" value="75" id="photoLight"><div class="vl-range-labels"><span>Gelap (0%)</span><span>Terang (100%)</span></div></div>
                    <div class="vl-control-group"><label for="photoCo2">Kadar CO₂ terlarut</label><select id="photoCo2"><option value="0.5">Rendah (Air biasa)</option><option value="1.0" selected>Sedang (0,5% NaHCO₃)</option><option value="1.5">Tinggi (1,5% NaHCO₃)</option></select></div>
                    <div class="vl-control-group"><label>Spektrum lampu</label><div class="vl-segmented" id="photoColor" style="grid-template-columns: repeat(3, minmax(0, 1fr));"><button type="button" class="is-active" data-pcolor="white">Putih</button><button type="button" data-pcolor="red">Merah</button><button type="button" data-pcolor="green">Hijau</button></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati gelembung oksigen (O₂) yang dihasilkan tumbuhan air Elodea di bawah lampu.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runPhoto"><i class="vl-icon vl-icon-play"></i> Hitung gelembung O₂</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset lampu</button>
                @elseif($simMode === 'digestion')
                    <div class="vl-control-group"><label for="digestEnzyme">Enzim &amp; substrat uji</label><select id="digestEnzyme"><option value="amylase" selected>Amilase + Amilum (Mulut · pH 7)</option><option value="pepsin">Pepsin + Protein (Lambung · pH 2)</option><option value="lipase">Lipase + Lemak (Usus · pH 8)</option></select></div>
                    <div class="vl-control-group"><label for="digestTemp">Suhu penangas air <output id="digestTempValue">37 °C</output></label><input type="range" min="15" max="70" step="1" value="37" id="digestTemp"><div class="vl-range-labels"><span>15 °C (Dingin)</span><span>37 °C</span><span>70 °C (Denaturasi)</span></div></div>
                    <div class="vl-control-group"><label for="digestPh">pH larutan <output id="digestPhValue">7.0</output></label><input type="range" min="1.5" max="9.0" step="0.5" value="7.0" id="digestPh"><div class="vl-range-labels"><span>Asam (1,5)</span><span>Basa (9,0)</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Uji suhu &amp; pH optimal enzim; suhu &gt; 55 °C merusak enzim (denaturasi).</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runDigestion"><i class="vl-icon vl-icon-flask"></i> Jalankan uji enzim</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset suhu optimal</button>
                @elseif($simMode === 'circulation')
                    <div class="vl-control-group"><label>Kondisi aktivitas tubuh</label><div class="vl-segmented" id="circActivity" style="grid-template-columns: repeat(3, minmax(0, 1fr));"><button type="button" class="is-active" data-bpm="72">Istirahat</button><button type="button" data-bpm="105">Jalan</button><button type="button" data-bpm="155">Lari</button></div></div>
                    <div class="vl-control-group"><label for="circOxygen">Kadar oksigen inspirasi <output id="circOxygenValue">21%</output></label><input type="range" min="12" max="30" step="1" value="21" id="circOxygen"><div class="vl-range-labels"><span>12% (Hipoksia)</span><span>21% (Normal)</span><span>30%</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati detak jantung dan aliran eritrosit pada sirkuit arteri (merah) &amp; vena (biru).</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runCirculation"><i class="vl-icon vl-icon-play"></i> Ukur curah jantung</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset ke istirahat</button>
                @elseif($simMode === 'mitosis')
                    <div class="vl-control-group"><label for="mitosisPhase">Fase pembelahan sel</label><select id="mitosisPhase"><option value="prophase" selected>1. Profase (Kromosom memadat)</option><option value="metaphase">2. Metafase (Sejajar di ekuator)</option><option value="anaphase">3. Anafase (Kromatid ke kutub)</option><option value="telophase">4. Telofase (2 Sel anakan)</option></select></div>
                    <div class="vl-control-group"><label>Jenis pembelahan</label><div class="vl-segmented" id="mitosisType"><button type="button" class="is-active" data-mtype="mitosis">Mitosis (2n)</button><button type="button" data-mtype="meiosis">Meiosis (n)</button></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Pilih tiap fase untuk melihat pergerakan kromosom dan benang spindel secara 3D.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runMitosis"><i class="vl-icon vl-icon-play"></i> Putar fase otomatis</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Kembali ke Profase</button>
                @elseif($simMode === 'genetics')
                    <div class="vl-control-group"><label for="genParent1">Genotipe Induk 1 (P₁)</label><select id="genParent1"><option value="AA">AA (Homozigot Dominan)</option><option value="Aa" selected>Aa (Heterozigot)</option><option value="aa">aa (Homozigot Resesif)</option></select></div>
                    <div class="vl-control-group"><label for="genParent2">Genotipe Induk 2 (P₂)</label><select id="genParent2"><option value="AA">AA (Homozigot Dominan)</option><option value="Aa" selected>Aa (Heterozigot)</option><option value="aa">aa (Homozigot Resesif)</option></select></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Amati heliks DNA dan warna 4 keturunan hasil persilangan Hukum I Mendel.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runGenetics"><i class="vl-icon vl-icon-play"></i> Silangkan induk</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset ke Aa × Aa</button>
                @else
                    <div class="vl-control-group"><label for="circuitVoltage">Tegangan sumber <output id="voltageValue">9 V</output></label><input type="range" min="3" max="24" step="1" value="9" id="circuitVoltage" data-param="voltage"><div class="vl-range-labels"><span>3 V</span><span>24 V</span></div></div>
                    <div class="vl-control-group"><label for="resistorOne">Resistor R1 <output id="resistorOneValue">100 Ω</output></label><input type="range" min="10" max="1000" step="10" value="100" id="resistorOne" data-param="r1"></div>
                    <div class="vl-control-group"><label for="resistorTwo">Resistor R2 <output id="resistorTwoValue">220 Ω</output></label><input type="range" min="10" max="1000" step="10" value="220" id="resistorTwo" data-param="r2"></div>
                    <div class="vl-control-group"><label for="circuitType">Konfigurasi rangkaian</label><div class="vl-segmented"><button type="button" class="is-active" data-circuit="series">Seri</button><button type="button" data-circuit="parallel">Paralel</button></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon vl-icon-hand"></i><p><strong>Interaksi alat</strong>Klik resistor pada papan untuk memilih dan fokus ke slider nilainya.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runCircuit"><i class="vl-icon vl-icon-power"></i> Tutup sakelar</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset rangkaian</button>
                @endif
                <div class="vl-control-foot"><i class="vl-icon vl-icon-shield"></i> Simulasi edukatif · Bukan pengganti praktikum fisik</div>
                <a href="{{ ! empty($materialQuizId) ? route('quizzes.show', $materialQuizId) : route('quizzes.index') }}" class="vl-button vl-button-soft vl-full">
                    <i class="vl-icon vl-icon-book"></i> {{ ! empty($materialQuizId) ? 'Kuis Materi Ini' : 'Uji Pemahaman (Kuis)' }}
                </a>
                <a href="#studentJitsiWidget" class="vl-button vl-button-primary vl-full">
                    <i class="vl-icon vl-icon-signal"></i> Bertemu Guru Pembimbing
                </a>
                <a href="{{ route('mentor-call.index', ['topic' => $lab['subject'].' · '.$lab['name']]) }}" class="vl-button vl-button-outline vl-full">
                    <i class="vl-icon vl-icon-signal"></i> Kesulitan? Video Call Mentor
                </a>
            </aside>
        </div>

        <section class="vl-results-section"><div class="vl-results-heading"><div><div class="vl-content-kicker">LIVE OBSERVATION</div><h3>Hasil pengamatan</h3></div><span class="vl-results-updated" id="vlResultState">Menunggu eksperimen</span></div><div class="vl-result-grid" id="vlResultGrid"><div class="vl-result-card"><small>STATUS</small><strong>Siap</strong><span>Atur parameter untuk memulai.</span></div><div class="vl-result-card"><small>DATA</small><strong>—</strong><span>Hasil akan muncul di sini.</span></div><div class="vl-result-card"><small>CATATAN</small><strong>0</strong><span>Eksperimen dijalankan.</span></div></div></section>

        <section class="vl-worksheet"><div class="vl-worksheet-heading"><span class="vl-worksheet-icon"><i class="vl-icon vl-icon-notebook"></i></span><div><h3>Lembar kerja eksperimen</h3><p>Catat prediksi dan kesimpulan berdasarkan hasil pengamatan.</p></div></div><div class="vl-worksheet-fields"><label>Prediksi awal<textarea id="experimentPrediction" rows="3" placeholder="Apa yang kamu perkirakan akan terjadi jika variabel diubah?"></textarea></label><label>Kesimpulan<textarea id="experimentConclusion" rows="3" placeholder="Tuliskan hasil pengamatan dan kesimpulanmu setelah eksperimen."></textarea></label></div><div class="vl-worksheet-actions"><span class="vl-save-status" id="worksheetStatus">Catatan tersimpan lokal di browser.</span><button class="vl-button vl-button-outline" id="saveWorksheet"><i class="vl-icon vl-icon-save"></i> Simpan catatan</button></div></section>
        <p class="vl-safety-note"><i class="vl-icon vl-icon-info"></i>{{ $lab['safety'] }}</p>
    </section>

    <x-jitsi-student-call :topic="$lab['subject'].' · '.$lab['name']" />
</div>

<script type="application/json" id="vlLabData">@json($lab)</script>
@endsection
