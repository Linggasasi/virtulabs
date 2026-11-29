@extends('layouts.app')

@section('title', $pageTitle ?? 'Katalog Lab 3D')

@section('content')
@php
    $labCount = count($labs);
    $labCountLabel = str_pad((string) $labCount, 2, '0', STR_PAD_LEFT);
@endphp
<section class="vl-welcome-row">
    <div>
        <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span> VIRTUAL SCIENCE LEARNING</div>
        <h1>Selamat datang di <span>VirtuLab.</span></h1>
        <p class="vl-lead">Ruang praktikum digital untuk memahami sains melalui eksplorasi dan eksperimen.</p>
    </div>
    <div class="vl-welcome-art" aria-hidden="true"><div class="vl-orbit orbit-one"></div><div class="vl-orbit orbit-two"></div><div class="vl-art-core"><i class="vl-icon icon-[hugeicons--atom-01]"></i></div><span class="vl-art-dot dot-a"></span><span class="vl-art-dot dot-b"></span></div>
</section>

<section class="vl-stat-grid" aria-label="Ringkasan pembelajaran">
    <article class="vl-stat-card"><span class="vl-stat-icon mint"><i class="vl-icon icon-[hugeicons--flask-conical]"></i></span><div><small>LABORATORIUM</small><strong>{{ $labCountLabel }}</strong><span>Ruang eksperimen tersedia</span></div></article>
    <article class="vl-stat-card"><span class="vl-stat-icon sand"><i class="vl-icon icon-[hugeicons--book-01]"></i></span><div><small>MODUL PEMBELAJARAN</small><strong>{{ $labCountLabel }}</strong><span>Materi teori dan praktik</span></div></article>
    <article class="vl-stat-card"><span class="vl-stat-icon blue"><i class="vl-icon icon-[hugeicons--chart-01]"></i></span><div><small>MODE BELAJAR</small><strong>2</strong><span>Teori & praktik interaktif</span></div></article>
</section>

<section class="vl-section-heading" id="learning-path"><div><div class="vl-eyebrow">PILIH RUANG PRAKTIK</div><h2>Jelajahi laboratorium</h2><p>Pilih topik untuk mempelajari teori dan melakukan eksperimen virtual.</p></div><span class="vl-section-count">{{ $labCountLabel }} LABS</span></section>

<section class="vl-lab-grid">
    @foreach($labs as $item)
        <article class="vl-lab-card lab-{{ $item['slug'] }}">
            <div class="vl-lab-card-top"><span class="vl-subject-pill">{{ $item['subject'] }}</span><span class="vl-card-duration"><i class="vl-icon icon-[hugeicons--clock-01]"></i>{{ $item['duration'] }}</span></div>
            <div class="vl-lab-illustration illustration-{{ $item['slug'] }}" aria-hidden="true">
                @switch($item['slug'])
                    @case('mechanics-3d')
                        <svg class="ill-svg mechanics-svg" viewBox="0 0 300 165" role="presentation">
                            <defs><linearGradient id="mechanicsGround" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#a7cabc"/><stop offset="1" stop-color="#7d9f93"/></linearGradient></defs>
                            <path class="ill-grid" d="M18 140H282M36 120H264M54 100H246M72 80H228" opacity=".2"/>
                            <path class="ill-ramp-svg" d="M38 132L156 132L250 68" fill="none" stroke="#607e75" stroke-width="13" stroke-linecap="round"/>
                            <rect class="ill-cart" x="132" y="89" width="38" height="24" rx="7" fill="#edf4ef" stroke="#547268" stroke-width="3" transform="rotate(-18 151 101)"/>
                            <path class="ill-trajectory" d="M77 132C128 132 157 93 220 48" fill="none" stroke="#4d8878" stroke-width="3" stroke-dasharray="5 7"/>
                            <circle class="ill-projectile-svg" cx="77" cy="132" r="7" fill="#d6b477" stroke="#fff" stroke-width="2"/>
                            <path class="ill-vector-svg" d="M151 101V58M151 58L145 68M151 58L157 68" fill="none" stroke="#b8785f" stroke-width="3"/>
                            <circle cx="248" cy="48" r="5" fill="#4d8878"/><path d="M248 48L230 48" stroke="#4d8878" stroke-width="2"/>
                        </svg>
                        @break
                    @case('electromagnetism-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <path d="M150 34V132" stroke="#557b82" stroke-width="8" stroke-linecap="round"/>
                            <path d="M150 24L143 40M150 24L157 40" stroke="#d7b16f" stroke-width="4" stroke-linecap="round"/>
                            <g class="ill-magnetic-rings" fill="none" stroke="#75a1a8" stroke-width="3">
                                <ellipse cx="150" cy="83" rx="86" ry="28"/><ellipse cx="150" cy="83" rx="62" ry="20"/><ellipse cx="150" cy="83" rx="38" ry="12"/>
                            </g>
                            <path class="ill-helix" d="M70 118C95 72 118 136 143 88C168 40 194 116 220 58" fill="none" stroke="#c49355" stroke-width="3" stroke-dasharray="6 5"/>
                            <circle class="ill-charge" cx="220" cy="58" r="9" fill="#e6bd78" stroke="#fff" stroke-width="2"/>
                            <path d="M220 58L239 46M239 46L228 45M239 46L236 57" fill="none" stroke="#b8785f" stroke-width="3"/>
                        </svg>
                        @break
                    @case('optics-waves-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <line x1="16" y1="82" x2="284" y2="82" stroke="#91aeb3" stroke-width="2" stroke-dasharray="5 6"/>
                            <ellipse cx="150" cy="82" rx="16" ry="58" fill="#a6ccd1" fill-opacity=".72" stroke="#557e8d" stroke-width="4"/>
                            <g class="ill-optics-rays" fill="none" stroke="#d3a95e" stroke-width="2.5">
                                <path d="M18 44L150 82L248 40"/><path d="M18 82H150L248 82"/><path d="M18 120L150 82L248 124"/>
                            </g>
                            <circle cx="150" cy="82" r="4" fill="#fff"/><circle cx="245" cy="82" r="7" fill="#597a73"/>
                            <g class="ill-fringes">
                                <line x1="270" y1="25" x2="270" y2="139" stroke="#fff" stroke-width="8" opacity=".85"/>
                                <line x1="258" y1="25" x2="258" y2="139" stroke="#718faa" stroke-width="3" opacity=".55"/>
                                <line x1="282" y1="25" x2="282" y2="139" stroke="#718faa" stroke-width="3" opacity=".55"/>
                            </g>
                        </svg>
                        @break
                    @case('astronomy-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <ellipse class="ill-orbit-svg" cx="150" cy="88" rx="112" ry="48" fill="none" stroke="#d8e5df" stroke-width="2" stroke-dasharray="6 6" transform="rotate(-8 150 88)"/>
                            <circle cx="150" cy="88" r="24" fill="#efc873" stroke="#fff" stroke-width="3"/><circle cx="150" cy="88" r="31" fill="none" stroke="#f3dca3" opacity=".5"/>
                            <g class="ill-earth-svg"><circle cx="76" cy="105" r="15" fill="#739cb0"/><path d="M66 101Q76 94 86 103" fill="none" stroke="#b7d2c6" stroke-width="3"/></g>
                            <g class="ill-moon-svg"><circle cx="236" cy="52" r="9" fill="#eef1e8"/><path d="M236 43A9 9 0 0000 18A9 9 0 010 0" fill="#9eabb0"/></g>
                            <path d="M150 88L236 52" stroke="#fff" stroke-width="1" opacity=".45"/>
                            <path d="M150 88L76 105" stroke="#526f7e" stroke-width="18" opacity=".12"/>
                        </svg>
                        @break
                    @case('atomic-orbitals-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-orbital-svg">
                                <ellipse cx="150" cy="82" rx="94" ry="36" fill="none" stroke="#8294b6" stroke-width="3" transform="rotate(30 150 82)"/>
                                <ellipse cx="150" cy="82" rx="94" ry="36" fill="none" stroke="#9aabc9" stroke-width="3" transform="rotate(-30 150 82)"/>
                                <ellipse cx="150" cy="82" rx="34" ry="94" fill="#aeb9d4" fill-opacity=".18" stroke="#7186ad" stroke-width="3"/>
                            </g>
                            <circle class="ill-nucleus-svg" cx="150" cy="82" r="20" fill="#7186ad"/><circle cx="144" cy="76" r="5" fill="#d6b477"/><circle cx="157" cy="87" r="5" fill="#b8cae1"/>
                            <g class="ill-electron-svg" fill="#e6cf83"><circle cx="246" cy="82" r="7"/><circle cx="150" cy="-8" r="6"/><circle cx="54" cy="82" r="6"/></g>
                        </svg>
                        @break
                    @case('molecular-geometry-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-molecule-svg">
                                <line x1="150" y1="82" x2="66" y2="48" stroke="#91aaa1" stroke-width="8"/><line x1="150" y1="82" x2="230" y2="43" stroke="#91aaa1" stroke-width="8"/>
                                <line x1="150" y1="82" x2="74" y2="126" stroke="#91aaa1" stroke-width="8"/><line x1="150" y1="82" x2="232" y2="126" stroke="#91aaa1" stroke-width="8"/>
                                <circle cx="150" cy="82" r="25" fill="#688c83" stroke="#edf4ef" stroke-width="4"/>
                                <g fill="#d1b56f" stroke="#fff" stroke-width="3"><circle cx="66" cy="48" r="15"/><circle cx="230" cy="43" r="15"/><circle cx="74" cy="126" r="15"/><circle cx="232" cy="126" r="15"/></g>
                                <ellipse class="ill-lone-lobe" cx="150" cy="35" rx="18" ry="25" fill="#d8cda8" opacity=".9"/>
                            </g>
                            <path d="M150 82L150 20" stroke="#b8785f" stroke-width="3"/><path d="M150 20L143 31M150 20L157 31" stroke="#b8785f" stroke-width="3"/>
                        </svg>
                        @break
                    @case('organic-crystal-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-chair-svg" fill="none" stroke="#7e9675" stroke-width="5" stroke-linejoin="round">
                                <path d="M35 92L58 53L96 42L122 76L102 116L63 128Z"/><path d="M58 53L63 128M96 42L102 116"/>
                            </g>
                            <g class="ill-crystal-svg" fill="#edf2e8" stroke="#73929a" stroke-width="3">
                                <rect x="175" y="36" width="90" height="90" rx="4"/><path d="M175 36L205 60H265M205 60V126M175 126L205 126"/>
                                <g fill="#73929a"><circle cx="175" cy="36" r="5"/><circle cx="265" cy="36" r="5"/><circle cx="175" cy="126" r="5"/><circle cx="265" cy="126" r="5"/><circle cx="220" cy="81" r="7"/></g>
                            </g>
                            <line x1="151" y1="22" x2="151" y2="143" stroke="#b4c6c0" stroke-width="2" stroke-dasharray="5 5"/>
                        </svg>
                        @break
                    @case('kinetics-equilibrium-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <rect x="40" y="30" width="145" height="112" rx="18" fill="#edf2df" fill-opacity=".55" stroke="#829b78" stroke-width="4"/>
                            <g class="ill-reactants">
                                <circle cx="72" cy="65" r="8" fill="#d39c63"/><circle cx="120" cy="48" r="7" fill="#729e98"/><circle cx="151" cy="91" r="8" fill="#d39c63"/>
                                <circle cx="95" cy="112" r="7" fill="#729e98"/><circle cx="55" cy="128" r="6" fill="#729e98"/>
                            </g>
                            <circle class="ill-collision" cx="148" cy="55" r="18" fill="none" stroke="#c79f61" stroke-width="3"/>
                            <path d="M205 132C221 116 219 72 239 68C258 64 256 44 278 34" fill="none" stroke="#b7a16f" stroke-width="3"/>
                            <path d="M205 132L278 34" fill="none" stroke="#c79f61" stroke-width="3" stroke-dasharray="5 5"/>
                        </svg>
                        @break
                    @case('cell-molecular-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-exploded-cell">
                                <ellipse cx="116" cy="82" rx="92" ry="58" fill="#b8d7c7" fill-opacity=".7" stroke="#75a18b" stroke-width="4"/>
                                <circle cx="116" cy="82" r="24" fill="#7d91a9" stroke="#edf4ef" stroke-width="4"/>
                                <ellipse cx="70" cy="112" rx="27" ry="12" fill="#dfb46f" stroke="#fff" stroke-width="3"/>
                                <path d="M54 112Q70 102 86 112" fill="none" stroke="#a77757" stroke-width="3"/>
                            </g>
                            <g class="ill-dna-svg" fill="none" stroke="#617f9a" stroke-width="4">
                                <path d="M235 24C205 49 268 70 235 96C203 122 264 139 236 148"/>
                                <path d="M264 24C294 49 231 70 264 96C296 122 235 139 263 148"/>
                                <path d="M244 44H255M246 67H253M244 89H255M241 112H258M238 133H262" stroke="#b0bfca" stroke-width="3"/>
                            </g>
                        </svg>
                        @break
                    @case('human-anatomy-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-lungs-svg" fill="#d6dfd7" stroke="#9ab7aa" stroke-width="4">
                                <path d="M138 62C105 48 74 66 66 102C60 128 83 143 111 132C127 126 136 104 138 62Z"/>
                                <path d="M162 62C195 48 226 66 234 102C240 128 217 143 189 132C173 126 164 104 162 62Z"/>
                            </g>
                            <g class="ill-heart-svg"><path d="M150 64C132 44 108 65 123 87C132 101 150 112 150 112C150 112 168 101 177 87C192 65 168 44 150 64Z" fill="#b96f72" stroke="#fff" stroke-width="3"/></g>
                            <g class="ill-circulation" fill="none" stroke-width="5" stroke-linecap="round"><path d="M150 112V145" stroke="#9a5862"/><path d="M150 112L82 132" stroke="#789ab2"/><path d="M150 112L218 132" stroke="#789ab2"/></g>
                            <g class="ill-alveoli" fill="#edf5ed" stroke="#a7c1b2"><circle cx="91" cy="119" r="6"/><circle cx="209" cy="119" r="6"/></g>
                        </svg>
                        @break
                    @case('botany-ecology-3d')
                        <svg class="ill-svg" viewBox="0 0 300 165" role="presentation">
                            <g class="ill-leaf-section">
                                <path d="M24 45H276V126H24Z" fill="#d8e7b8" fill-opacity=".5" stroke="#86a66d" stroke-width="3"/>
                                <path d="M24 45H276V62H24Z" fill="#85a974" opacity=".7"/>
                                <g fill="#a6c48d" stroke="#789b68"><ellipse cx="75" cy="90" rx="20" ry="17"/><ellipse cx="120" cy="96" rx="19" ry="13"/><ellipse cx="165" cy="92" rx="23" ry="16"/></g>
                                <path d="M184 58V125M205 58V125" stroke="#cda86b" stroke-width="6"/><circle cx="194" cy="91" r="6" fill="#dce5c4"/>
                                <g class="ill-stomata-svg" fill="#dce8c6" stroke="#5f8655" stroke-width="3"><ellipse cx="238" cy="91" rx="20" ry="9"/><ellipse cx="238" cy="91" rx="5" ry="13"/></g>
                            </g>
                            <circle cx="150" cy="20" r="8" fill="#efc873"/>
                            <g class="ill-cycle-svg" fill="none" stroke="#7e9d66" stroke-width="3" stroke-dasharray="5 5"><circle cx="150" cy="145" r="48"/><path d="M198 145H276M150 97V24"/></g>
                        </svg>
                        @break
                @endswitch
            </div>
            <div class="vl-lab-card-body"><div class="vl-card-kicker">{{ $item['eyebrow'] }}</div><h3>{{ $item['name'] }}</h3><p>{{ $item['short'] }}</p><div class="vl-card-footer"><span class="vl-level"><i class="vl-icon icon-[hugeicons--signal]"></i>{{ $item['level'] }}</span><a href="{{ route('virtulab.lab', $item['slug']) }}" class="vl-arrow-link">Masuk lab <i class="vl-icon icon-[hugeicons--arrow-right-01]"></i></a></div></div>
        </article>
    @endforeach
</section>

<section class="vl-how-panel">
    <div class="vl-how-copy"><div class="vl-eyebrow">LEARNING FLOW</div><h2>Belajar dengan cara yang lebih nyata.</h2><p>Setiap laboratorium dirancang dengan alur sederhana agar konsep yang dipelajari langsung terhubung dengan praktik.</p></div>
    <div class="vl-flow-steps"><div class="vl-flow-step"><span>01</span><strong>Pelajari teori</strong><small>Pahami konsep, rumus, dan tujuan eksperimen.</small></div><i class="vl-icon icon-[hugeicons--arrow-right-01]"></i><div class="vl-flow-step"><span>02</span><strong>Lakukan praktik</strong><small>Atur alat dan parameter dalam ruang virtual.</small></div><i class="vl-icon icon-[hugeicons--arrow-right-01]"></i><div class="vl-flow-step"><span>03</span><strong>Amati hasil</strong><small>Bandingkan hasil dan tulis kesimpulan.</small></div></div>
</section>
@endsection
