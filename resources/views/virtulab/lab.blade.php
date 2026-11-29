@extends('layouts.app')

@section('title', $pageTitle ?? $lab['name'])

@section('content')
<div class="vl-lab-page" data-lab="{{ $lab['slug'] }}" id="virtulabLab">
    <div class="vl-lab-heading">
        <div>
            <a class="vl-back-link" href="{{ route('virtulab.index') }}"><i class="vl-icon icon-[hugeicons--arrow-left-01]"></i> Semua laboratorium</a>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>{{ $lab['eyebrow'] }}</div>
            <h1>{{ $lab['name'] }}</h1>
            <p class="vl-lead">{{ $lab['short'] }}</p>
        </div>
        <div class="vl-lab-meta"><span><i class="vl-icon icon-[hugeicons--clock-01]"></i>{{ $lab['duration'] }}</span><span><i class="vl-icon icon-[hugeicons--signal]"></i>{{ $lab['level'] }}</span></div>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-2xl border border-[#a6d3c2] bg-[#edf6f0] px-4 py-3 text-sm font-medium text-[#286b60]" role="status">
            {{ session('status') }}
        </div>
    @endif

    @include('video-calls.subject-entry', [
        'lab' => $lab,
        'activeVideoSession' => $activeVideoSession,
    ])

    <div class="vl-mode-tabs" role="tablist" aria-label="Mode pembelajaran">
        <button class="vl-mode-tab is-active" id="theory-tab" type="button" data-mode="theory" role="tab" aria-selected="true" aria-controls="theory-panel" tabindex="0"><i class="vl-icon icon-[hugeicons--book-01]"></i><span><strong>01 · TEORI</strong><small>Pelajari konsep dasar</small></span></button>
        <div class="vl-tab-connector"></div>
        <button class="vl-mode-tab" id="practice-tab" type="button" data-mode="practice" role="tab" aria-selected="false" aria-controls="practice-panel" aria-disabled="{{ $assessmentProgress && $assessmentProgress['pretest_count'] > 0 && $assessmentProgress['pretest_score'] === null ? 'true' : 'false' }}" tabindex="-1"><i class="vl-icon icon-[hugeicons--microscope]"></i><span><strong>02 · PRAKTIK</strong><small>Lakukan eksperimen</small></span></button>
    </div>

    <section class="vl-mode-panel is-active" id="theory-panel" data-panel="theory" role="tabpanel" aria-labelledby="theory-tab" tabindex="0">
        @if($activePracticeSession)
            <section
                class="vl-assessment-card"
                id="moduleAssessment"
                data-module-assessments
                data-assessments-url="{{ route('student.module-assessments.show', $lab['slug']) }}"
                data-submit-url="{{ route('student.module-assessments.submit', $lab['slug']) }}"
                data-pretest-available="{{ $assessmentProgress['pretest_count'] > 0 ? 'true' : 'false' }}"
                data-pretest-completed="{{ $assessmentProgress['pretest_score'] !== null ? 'true' : 'false' }}"
                data-posttest-available="{{ $assessmentProgress['posttest_count'] > 0 ? 'true' : 'false' }}"
                data-practice-completed="{{ $assessmentProgress['practice_completed'] ? 'true' : 'false' }}"
            >
                <div class="vl-assessment-heading">
                    <span class="vl-assessment-icon"><i class="vl-icon icon-[hugeicons--file-check]"></i></span>
                    <div>
                        <div class="vl-content-kicker">EVALUASI MODUL</div>
                        <h2>Pretest & Posttest</h2>
                        <p>Pretest mengukur pemahaman awal. Posttest terbuka setelah pretest dan praktikum selesai.</p>
                    </div>
                </div>
                <div class="vl-assessment-stage-grid">
                    <article class="vl-assessment-stage">
                        <div>
                            <strong>Pretest</strong>
                            <p data-pretest-score>
                                @if($assessmentProgress['pretest_count'] === 0)
                                    Soal resmi belum ditambahkan administrator.
                                @elseif($assessmentProgress['pretest_score'] !== null)
                                    Nilai terbaik: {{ $assessmentProgress['pretest_score'] }}%.
                                @else
                                    Kerjakan sebelum memulai simulasi.
                                @endif
                            </p>
                        </div>
                        @if($assessmentProgress['pretest_count'] > 0)
                            <button class="vl-button vl-button-outline" type="button" data-start-assessment="pretest">
                                {{ $assessmentProgress['pretest_score'] !== null ? 'Ulangi pretest' : 'Mulai pretest' }}
                            </button>
                        @endif
                    </article>
                    <article class="vl-assessment-stage">
                        <div>
                            <strong>Posttest</strong>
                            <p data-posttest-score>
                                @if($assessmentProgress['posttest_count'] === 0)
                                    Soal resmi belum ditambahkan administrator.
                                @elseif($assessmentProgress['posttest_score'] !== null)
                                    Nilai terbaik: {{ $assessmentProgress['posttest_score'] }}%.
                                @elseif($assessmentProgress['pretest_score'] === null)
                                    Selesaikan pretest terlebih dahulu.
                                @elseif(!$assessmentProgress['practice_completed'])
                                    Selesaikan praktikum untuk membuka posttest.
                                @else
                                    Praktikum selesai. Posttest siap dikerjakan.
                                @endif
                            </p>
                        </div>
                        @if($assessmentProgress['posttest_count'] > 0)
                            <button
                                class="vl-button vl-button-outline"
                                type="button"
                                data-start-assessment="posttest"
                                @disabled($assessmentProgress['pretest_score'] === null || !$assessmentProgress['practice_completed'])
                            >{{ $assessmentProgress['posttest_score'] !== null ? 'Ulangi posttest' : 'Mulai posttest' }}</button>
                        @endif
                    </article>
                </div>
                @if($assessmentProgress['pretest_count'] === 0)
                    <p class="vl-assessment-note">Simulasi tetap dapat digunakan. Evaluasi akan tersedia setelah soal resmi ditambahkan.</p>
                @endif
                <div class="vl-assessment-feedback" data-assessment-feedback role="status" aria-live="polite" hidden></div>
                <form class="vl-assessment-form" data-assessment-form hidden></form>
            </section>
        @endif

        <div class="vl-theory-layout">
            <article class="vl-theory-main">
                <div class="vl-content-kicker">PENGANTAR MATERI</div>
                <h2>Memahami {{ strtolower($lab['name']) }}</h2>
                <p class="vl-theory-intro">{{ $lab['theory'] }}</p>
                <div class="vl-objective-box"><span class="vl-objective-icon"><i class="vl-icon icon-[hugeicons--target-01]"></i></span><div><strong>Tujuan pembelajaran</strong><p>{{ $lab['objective'] }}</p></div></div>
                <h3>Konsep penting</h3>
                <div class="vl-concept-list">
                    @foreach($lab['concepts'] as $index => $concept)
                        <div class="vl-concept-item"><span class="vl-concept-number">0{{ $index + 1 }}</span><div><strong>{{ $concept['title'] }}</strong><p>{{ $concept['body'] }}</p></div></div>
                    @endforeach
                </div>
            </article>
            <aside class="vl-theory-aside">
                <div class="vl-formula-card"><div class="vl-aside-heading"><span class="vl-aside-icon"><i class="vl-icon icon-[hugeicons--function]"></i></span><span><strong>Rumus & persamaan</strong><small>Referensi eksperimen</small></span></div>
                    @foreach($lab['formulas'] as $formula)
                        <div class="vl-formula-row"><small>{{ $formula['label'] }}</small><strong>{{ $formula['value'] }}</strong></div>
                    @endforeach
                </div>
                <div class="vl-info-card"><i class="vl-icon icon-[hugeicons--lightbulb]"></i><div><strong>Siap untuk praktik?</strong><p>Setelah memahami konsep, lanjutkan ke ruang praktik untuk mencoba eksperimen secara langsung.</p><button class="vl-button vl-button-primary vl-full" data-go-practice>Masuk ruang praktik <i class="vl-icon icon-[hugeicons--arrow-right-01]"></i></button></div></div>
            </aside>
        </div>
    </section>

    <section class="vl-mode-panel" id="practice-panel" data-panel="practice" role="tabpanel" aria-labelledby="practice-tab" tabindex="0" hidden>
        <div class="vl-practice-intro">
            <div>
                <div class="vl-content-kicker">VIRTUAL EXPERIMENT ROOM</div>
                <h2>Ruang praktik {{ strtolower($lab['subject']) }}</h2>
                <p>Interaksikan peralatan, ubah parameter, lalu jalankan eksperimen untuk mengamati hasilnya.</p>
            </div>
            @if($activePracticeSession && !$assessmentProgress['practice_completed'])
                <form method="POST" action="{{ route('student.virtulab.practice-sessions.complete', $lab['slug']) }}">
                    @csrf
                    <button class="vl-button vl-button-outline" type="submit" @disabled($assessmentProgress['pretest_count'] > 0 && $assessmentProgress['pretest_score'] === null)>Selesai Praktikum & Lanjut Posttest</button>
                </form>
            @elseif($assessmentProgress && $assessmentProgress['practice_completed'])
                <span class="vl-practice-status"><i></i> PRAKTIKUM SELESAI</span>
            @else
                <span class="vl-practice-status"><i></i> SIMULASI SIAP</span>
            @endif
        </div>
        <div class="vl-practice-layout">
            <section class="vl-scene-card">
                <div class="vl-scene-toolbar"><div><span class="vl-scene-live-dot"></span><strong>WORKBENCH · {{ strtoupper($lab['slug']) }}</strong></div><div class="vl-scene-tools"><button type="button" data-camera="reset" title="Reset kamera" aria-label="Reset kamera"><i class="vl-icon icon-[hugeicons--focus]"></i></button><button type="button" data-camera="zoom-in" title="Perbesar" aria-label="Perbesar"><i class="vl-icon icon-[hugeicons--plus-sign]"></i></button><button type="button" data-camera="zoom-out" title="Perkecil" aria-label="Perkecil"><i class="vl-icon icon-[hugeicons--minus-sign]"></i></button></div></div>
                <div class="vl-scene-viewport" id="vlSceneViewport" data-lab="{{ $lab['slug'] }}">
                    <div class="vl-scene-loading" id="vlSceneLoading"><span class="vl-loader"></span><strong>Menyiapkan ruang praktik</strong><small>Memuat objek dan peralatan laboratorium…</small></div>
                    <div class="vl-scene-hint"><i class="vl-icon icon-[hugeicons--mouse-01]"></i> Drag untuk memutar · Scroll untuk zoom · Klik objek untuk memilih</div>
                    <div class="vl-scene-label" id="vlSceneLabel">{{ strtoupper($lab['subject']) }} · VIRTUAL WORKBENCH</div>
                </div>
                <div class="vl-scene-caption"><span><i class="vl-icon icon-[hugeicons--information-circle]"></i> Model visual 3D interaktif untuk pembelajaran</span><span id="vlSelectedObject">Belum ada objek dipilih</span></div>
            </section>

            <aside class="vl-control-card">
                <div class="vl-control-head"><span class="vl-control-icon"><i class="vl-icon icon-[hugeicons--sliders-horizontal]"></i></span><div><strong>Panel eksperimen</strong><small>Atur variabel percobaan</small></div></div>

                @if($lab['slug'] === 'mechanics-3d')
                    <div class="vl-control-group"><label for="physicsSpeed">Kecepatan awal <output id="physicsSpeedValue">18 m/s</output></label><input type="range" min="5" max="30" step="1" value="18" id="physicsSpeed" data-param="speed"><div class="vl-range-labels"><span>5 m/s</span><span>30 m/s</span></div></div>
                    <div class="vl-control-group"><label for="physicsAngle">Sudut elevasi <output id="physicsAngleValue">45°</output></label><input type="range" min="10" max="80" step="1" value="45" id="physicsAngle" data-param="angle"><div class="vl-range-labels"><span>10°</span><span>80°</span></div></div>
                    <div class="vl-control-group"><label for="physicsGravity">Gravitasi</label><select id="physicsGravity" data-param="gravity"><option value="9.81">Bumi · 9,81 m/s²</option><option value="1.62">Bulan · 1,62 m/s²</option><option value="3.71">Mars · 3,71 m/s²</option></select></div>
                    <div class="vl-equipment-tip"><i class="vl-icon icon-[hugeicons--hand]"></i><p><strong>Interaksi alat</strong>Geser kenop sudut di peluncur 3D atau atur menggunakan panel ini.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runPhysics"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan peluncuran</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset percobaan</button>
                @elseif($lab['slug'] === 'electromagnetism-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Kuat arus <output id="experimentParameterAValue">50%</output></label><input type="range" min="0" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>0 A</span><span>100% B</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Sudut muatan <output id="experimentParameterBValue">45°</output></label><input type="range" min="0" max="90" step="5" value="45" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>0°</span><span>90°</span></div></div>
                    <div class="vl-control-group"><label for="electromagneticCharge">Jenis muatan</label><select id="electromagneticCharge"><option value="+q">Muatan positif (+q)</option><option value="-q">Muatan negatif (-q)</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan lintasan</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset medan</button>
                @elseif($lab['slug'] === 'optics-waves-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Jarak benda <output id="experimentParameterAValue">50 cm</output></label><input type="range" min="10" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>10 cm</span><span>100 cm</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Jarak fokus <output id="experimentParameterBValue">20 cm</output></label><input type="range" min="5" max="40" step="1" value="20" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>5 cm</span><span>40 cm</span></div></div>
                    <div class="vl-control-group"><label for="opticsWavelength">Panjang gelombang</label><select id="opticsWavelength"><option value="450">450 nm · Biru</option><option value="550">550 nm · Hijau</option><option value="650">650 nm · Merah</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Amati bayangan</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset optik</button>
                @elseif($lab['slug'] === 'astronomy-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Kecepatan orbit <output id="experimentParameterAValue">50%</output></label><input type="range" min="10" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>Lambat</span><span>Cepat</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Kemiringan sumbu <output id="experimentParameterBValue">23°</output></label><input type="range" min="0" max="45" step="1" value="23" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>0°</span><span>45°</span></div></div>
                    <div class="vl-control-group"><label for="astronomyScenario">Skenario</label><select id="astronomyScenario"><option value="orbit">Orbit & fase Bulan</option><option value="solar-eclipse">Gerhana Matahari</option><option value="lunar-eclipse">Gerhana Bulan</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan orbit</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset tata surya</button>
                @elseif($lab['slug'] === 'atomic-orbitals-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Nomor atom <output id="experimentParameterAValue">10</output></label><input type="range" min="1" max="20" step="1" value="10" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>H</span><span>Ca</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Kulit/tingkat <output id="experimentParameterBValue">2</output></label><input type="range" min="1" max="4" step="1" value="2" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>n 1</span><span>n 4</span></div></div>
                    <div class="vl-control-group"><label for="orbitalType">Jenis orbital</label><select id="orbitalType"><option>s</option><option>p</option><option>d</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Tampilkan orbital</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset atom</button>
                @elseif($lab['slug'] === 'molecular-geometry-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Pasangan elektron ikatan <output id="experimentParameterAValue">4</output></label><input type="range" min="2" max="6" step="1" value="4" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>2 PEI</span><span>6 PEI</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Pasangan elektron bebas <output id="experimentParameterBValue">0</output></label><input type="range" min="0" max="3" step="1" value="0" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>0 PEB</span><span>3 PEB</span></div></div>
                    <div class="vl-control-group"><label for="molecularGeometry">Geometri target</label><select id="molecularGeometry"><option>Linear</option><option>Trigonal planar</option><option>Tetrahedral</option><option>Bengkok</option><option>Piramida trigonal</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Bentuk molekul</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset geometri</button>
                @elseif($lab['slug'] === 'organic-crystal-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Sudut konformasi <output id="experimentParameterAValue">50°</output></label><input type="range" min="0" max="180" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>Chair</span><span>Boat</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Ukuran kisi <output id="experimentParameterBValue">2</output></label><input type="range" min="1" max="3" step="1" value="2" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>Kecil</span><span>Besar</span></div></div>
                    <div class="vl-control-group"><label for="crystalType">Jenis sel satuan</label><select id="crystalType"><option value="SC">Simple Cubic (SC)</option><option value="BCC">Body-Centered Cubic (BCC)</option><option value="FCC">Face-Centered Cubic (FCC)</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Tampilkan struktur</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset kristal</button>
                @elseif($lab['slug'] === 'kinetics-equilibrium-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Suhu <output id="experimentParameterAValue">300 K</output></label><input type="range" min="200" max="500" step="10" value="300" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>200 K</span><span>500 K</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Konsentrasi <output id="experimentParameterBValue">1 M</output></label><input type="range" min="1" max="5" step="1" value="1" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>1 M</span><span>5 M</span></div></div>
                    <div class="vl-control-group"><label for="kineticsCatalyst">Katalis</label><select id="kineticsCatalyst"><option value="none">Tanpa katalis</option><option value="active">Aktifkan katalis</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan tumbukan</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset reaksi</button>
                @elseif($lab['slug'] === 'cell-molecular-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Pembesaran <output id="experimentParameterAValue">50%</output></label><input type="range" min="20" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>20%</span><span>100%</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Lapisan struktur <output id="experimentParameterBValue">2</output></label><input type="range" min="1" max="4" step="1" value="2" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>1</span><span>4</span></div></div>
                    <div class="vl-control-group"><label for="cellType">Jenis sel</label><select id="cellType"><option value="animal">Sel hewan</option><option value="plant">Sel tumbuhan</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan proses DNA</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset sel</button>
                @elseif($lab['slug'] === 'human-anatomy-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Laju jantung <output id="experimentParameterAValue">70 bpm</output></label><input type="range" min="50" max="140" step="5" value="70" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>50 bpm</span><span>140 bpm</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Laju napas <output id="experimentParameterBValue">12/min</output></label><input type="range" min="8" max="30" step="1" value="12" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>8/min</span><span>30/min</span></div></div>
                    <div class="vl-control-group"><label for="anatomyMode">Mode tampilan</label><select id="anatomyMode"><option value="cutaway">Cutaway</option><option value="xray">X-ray</option><option value="circulation">Aliran sirkulasi</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan fisiologi</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset organ</button>
                @elseif($lab['slug'] === 'botany-ecology-3d')
                    <div class="vl-control-group"><label for="experimentParameterA">Intensitas cahaya <output id="experimentParameterAValue">50%</output></label><input type="range" min="0" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>Gelap</span><span>Terang</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Kelembapan <output id="experimentParameterBValue">50%</output></label><input type="range" min="0" max="100" step="5" value="50" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>Kering</span><span>Lembap</span></div></div>
                    <div class="vl-control-group"><label for="ecologyCycle">Lapisan siklus</label><select id="ecologyCycle"><option value="carbon">Siklus karbon</option><option value="nitrogen">Siklus nitrogen</option><option value="water">Siklus air</option></select></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Amati respons tanaman</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset ekologi</button>
                @else
                    <div class="vl-control-group"><label for="experimentParameterA">Variabel utama <output id="experimentParameterAValue">50%</output></label><input type="range" min="0" max="100" step="5" value="50" id="experimentParameterA" data-param="parameter-a"><div class="vl-range-labels"><span>0%</span><span>100%</span></div></div>
                    <div class="vl-control-group"><label for="experimentParameterB">Variabel pendukung <output id="experimentParameterBValue">10</output></label><input type="range" min="1" max="20" step="1" value="10" id="experimentParameterB" data-param="parameter-b"><div class="vl-range-labels"><span>1</span><span>20</span></div></div>
                    <div class="vl-equipment-tip"><i class="vl-icon icon-[hugeicons--hand]"></i><p><strong>Interaksi alat</strong>Geser nilai variabel untuk mengamati perubahan model 3D.</p></div>
                    <button class="vl-button vl-button-primary vl-full" id="runExperiment"><i class="vl-icon icon-[hugeicons--play]"></i> Jalankan simulasi</button>
                    <button class="vl-button vl-button-soft vl-full" id="resetExperiment">Reset percobaan</button>
                @endif
                <div class="vl-control-foot"><i class="vl-icon icon-[hugeicons--shield-check]"></i> Simulasi edukatif · Bukan pengganti praktikum fisik</div>
            </aside>
        </div>

        <section class="vl-results-section"><div class="vl-results-heading"><div><div class="vl-content-kicker">LIVE OBSERVATION</div><h3>Hasil pengamatan</h3></div><span class="vl-results-updated" id="vlResultState">Menunggu eksperimen</span></div><div class="vl-result-grid" id="vlResultGrid"><div class="vl-result-card"><small>STATUS</small><strong>Siap</strong><span>Atur parameter untuk memulai.</span></div><div class="vl-result-card"><small>DATA</small><strong>—</strong><span>Hasil akan muncul di sini.</span></div><div class="vl-result-card"><small>CATATAN</small><strong>0</strong><span>Eksperimen dijalankan.</span></div></div></section>

        <section class="vl-worksheet"><div class="vl-worksheet-heading"><span class="vl-worksheet-icon"><i class="vl-icon icon-[hugeicons--notebook-01]"></i></span><div><h3>Lembar kerja eksperimen</h3><p>Catat prediksi dan kesimpulan berdasarkan hasil pengamatan.</p></div></div><div class="vl-worksheet-fields"><label>Prediksi awal<textarea id="experimentPrediction" rows="3" placeholder="Apa yang kamu perkirakan akan terjadi jika variabel diubah?"></textarea></label><label>Kesimpulan<textarea id="experimentConclusion" rows="3" placeholder="Tuliskan hasil pengamatan dan kesimpulanmu setelah eksperimen."></textarea></label></div><div class="vl-worksheet-actions"><span class="vl-save-status" id="worksheetStatus">Catatan tersimpan lokal di browser.</span><button class="vl-button vl-button-outline" id="saveWorksheet"><i class="vl-icon icon-[hugeicons--save]"></i> Simpan catatan</button></div></section>

        <p class="vl-safety-note"><i class="vl-icon icon-[hugeicons--information-circle]"></i>{{ $lab['safety'] }}</p>
    </section>
</div>

@if($activePracticeSession)
    <div class="vl-ai-widget">
        <div class="vl-ai-backdrop" data-assistant-backdrop hidden></div>
        <button class="vl-ai-toggle" type="button" data-assistant-toggle aria-expanded="false" aria-controls="aiPracticeModal" aria-label="Buka AI Pendamping Praktik">
            <i class="vl-icon icon-[hugeicons--bot]" aria-hidden="true"></i>
            <span class="sr-only">Buka AI Pendamping Praktik</span>
            <span class="vl-ai-badge" data-assistant-badge>3</span>
        </button>
        <section
            class="vl-ai-modal"
            id="aiPracticeModal"
            data-ai-assistant
            data-usage-url="{{ route('student.practice-sessions.ai-assistant.show', $activePracticeSession) }}"
            data-message-url="{{ route('student.practice-sessions.ai-assistant.messages.store', $activePracticeSession) }}"
            data-enabled="{{ $aiPracticeEnabled ? 'true' : 'false' }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="aiPracticeTitle"
            tabindex="-1"
            hidden
        >
            <header class="vl-ai-modal-header">
                <div class="vl-ai-assistant-heading">
                    <span class="vl-ai-assistant-mark" aria-hidden="true"><i class="vl-icon icon-[hugeicons--sparkles]"></i></span>
                    <div>
                        <h3 id="aiPracticeTitle">AI Pendamping Praktik</h3>
                        <p>{{ $lab['subject'] }} · {{ $lab['name'] }}</p>
                    </div>
                </div>
                <button class="vl-ai-close" type="button" data-assistant-close aria-label="Tutup AI Pendamping Praktik">
                    <i class="vl-icon icon-[hugeicons--cancel-01]" aria-hidden="true"></i>
                </button>
                <span class="vl-ai-quota" data-assistant-quota aria-live="polite">Memuat kuota…</span>
            </header>
            <div class="vl-ai-assistant-status" data-assistant-status role="status" aria-live="polite">
                @unless($aiPracticeEnabled)
                    AI belum diaktifkan. Administrator perlu mengatur provider dan API key di konfigurasi server.
                @endunless
            </div>
            <div class="vl-ai-conversation" data-assistant-messages aria-live="polite" aria-label="Percakapan AI">
                <div class="vl-ai-message vl-ai-message-assistant">
                    <strong>AI Pendamping</strong>
                    <p>Silakan tanyakan langkah praktik atau konsep pada modul {{ $lab['name'] }}.</p>
                </div>
            </div>
            <a class="vl-ai-assessment-link" href="#moduleAssessment" data-token-assessment-link hidden>Pelajari cara mendapatkan token bonus</a>
            <div class="vl-ai-assistant-footer">
                <details class="vl-ai-new-session">
                    <summary>Mulai sesi praktik baru</summary>
                    <form method="POST" action="{{ route('student.virtulab.practice-sessions.store', $lab['slug']) }}">
                        @csrf
                        <p>Sesi saat ini akan ditutup dan riwayat/kuota sesi baru dimulai dari awal.</p>
                        <button class="vl-button vl-button-outline" type="submit">Mulai sesi baru</button>
                    </form>
                </details>
            </div>
            <form class="vl-ai-composer" data-assistant-form>
                <label class="sr-only" for="aiPracticeQuestion">Pertanyaan untuk AI Pendamping Praktik</label>
                <textarea id="aiPracticeQuestion" name="question" rows="2" maxlength="2000" placeholder="Tulis pertanyaan tentang simulasi atau materi ini…" @disabled(! $aiPracticeEnabled) required></textarea>
                <button class="vl-button vl-button-primary" type="submit" data-assistant-submit @disabled(! $aiPracticeEnabled)>
                    <span data-assistant-submit-label>Kirim pertanyaan</span>
                </button>
            </form>
            <p class="vl-ai-disclaimer">Jawaban menggunakan materi praktik yang tersedia. Jangan masukkan data pribadi atau rahasia.</p>
        </section>
    </div>
@endif

<script type="application/json" id="vlLabData">@json($lab)</script>
@endsection
