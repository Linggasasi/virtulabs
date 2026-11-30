<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VirtuLabController extends Controller
{
    /**
     * Demo content for the VirtuLab interface.
     * Replace this array with Eloquent queries when the PostgreSQL schema is ready.
     */
    private array $labs = [
        'physics' => [
            'slug' => 'physics',
            'name' => 'Gerak Parabola',
            'subject' => 'Fisika',
            'eyebrow' => 'PHYSICS LABORATORY',
            'short' => 'Amati bagaimana sudut dan kecepatan awal memengaruhi lintasan proyektil.',
            'duration' => '15–20 menit',
            'level' => 'Menengah',
            'accent' => '#4c9d91',
            'objective' => 'Memahami hubungan antara kecepatan awal, sudut elevasi, gravitasi, dan lintasan benda yang bergerak secara parabola.',
            'theory' => 'Gerak parabola merupakan gabungan gerak lurus beraturan pada sumbu horizontal dan gerak lurus berubah beraturan pada sumbu vertikal. Dalam model ideal, hambatan udara diabaikan sehingga komponen kecepatan horizontal tetap, sedangkan komponen vertikal dipengaruhi gravitasi.',
            'concepts' => [
                ['title' => 'Komponen horizontal', 'body' => 'Kecepatan horizontal bernilai tetap selama hambatan udara diabaikan.'],
                ['title' => 'Komponen vertikal', 'body' => 'Kecepatan vertikal berubah karena percepatan gravitasi yang arahnya ke bawah.'],
                ['title' => 'Titik tertinggi', 'body' => 'Pada titik tertinggi, komponen kecepatan vertikal sesaat bernilai nol.'],
            ],
            'formulas' => [
                ['label' => 'Waktu total', 'value' => 't = 2v₀ sin(θ) / g'],
                ['label' => 'Tinggi maksimum', 'value' => 'h = v₀² sin²(θ) / 2g'],
                ['label' => 'Jarak horizontal', 'value' => 'R = v₀² sin(2θ) / g'],
            ],
            'steps' => ['Atur kecepatan awal pada panel eksperimen.', 'Tentukan sudut elevasi peluncur.', 'Pilih nilai gravitasi yang akan digunakan.', 'Jalankan simulasi dan amati lintasan proyektil.', 'Bandingkan jarak serta tinggi maksimum pada beberapa percobaan.'],
            'safety' => 'Simulasi menggunakan model gerak ideal. Hambatan udara dan bentuk proyektil tidak diperhitungkan.',
        ],
        'chemistry' => [
            'slug' => 'chemistry',
            'name' => 'Reaksi Asam–Basa',
            'subject' => 'Kimia',
            'eyebrow' => 'CHEMISTRY LABORATORY',
            'short' => 'Pelajari reaksi cuka dan natrium bikarbonat melalui pengamatan pembentukan gas.',
            'duration' => '10–15 menit',
            'level' => 'Dasar',
            'accent' => '#6c9da8',
            'objective' => 'Mengidentifikasi pereaksi dan produk reaksi asam–basa serta memahami konsep pereaksi pembatas melalui perubahan jumlah bahan.',
            'theory' => 'Asam asetat dalam cuka bereaksi dengan natrium bikarbonat (soda kue). Reaksi menghasilkan natrium asetat, air, dan gas karbon dioksida. Gelembung yang terlihat pada percobaan merupakan gas karbon dioksida yang terbentuk selama reaksi.',
            'concepts' => [
                ['title' => 'Reaktan', 'body' => 'Cuka mengandung asam asetat, sedangkan soda kue mengandung natrium bikarbonat.'],
                ['title' => 'Produk reaksi', 'body' => 'Reaksi menghasilkan natrium asetat, air, dan karbon dioksida.'],
                ['title' => 'Pereaksi pembatas', 'body' => 'Pereaksi pembatas adalah bahan yang habis lebih dahulu dan membatasi jumlah produk.'],
            ],
            'formulas' => [
                ['label' => 'Persamaan reaksi', 'value' => 'CH₃COOH + NaHCO₃ → CH₃COONa + H₂O + CO₂'],
                ['label' => 'Perbandingan mol', 'value' => '1 mol : 1 mol'],
                ['label' => 'Gas terbentuk', 'value' => 'n(CO₂) = mol pereaksi pembatas'],
            ],
            'steps' => ['Amati beaker dan bahan yang tersedia.', 'Atur volume larutan cuka.', 'Atur massa soda kue yang akan ditambahkan.', 'Masukkan soda kue ke dalam beaker untuk memulai reaksi.', 'Amati gelembung dan bandingkan jumlah gas berdasarkan variasi bahan.'],
            'safety' => 'Ini adalah simulasi pembelajaran, bukan panduan praktikum keselamatan. Hasil gas menggunakan pendekatan stoikiometri ideal dan kondisi ruang asumsi.',
        ],
        'electrical' => [
            'slug' => 'electrical',
            'name' => 'Rangkaian Listrik',
            'subject' => 'Fisika',
            'eyebrow' => 'ELECTRICAL LABORATORY',
            'short' => 'Susun komponen rangkaian seri dan paralel, lalu amati arus dan tegangan.',
            'duration' => '15 menit',
            'level' => 'Dasar–Menengah',
            'accent' => '#c49a61',
            'objective' => 'Membandingkan karakteristik rangkaian seri dan paralel serta memahami hubungan tegangan, arus, hambatan, dan daya listrik.',
            'theory' => 'Rangkaian seri memiliki satu jalur arus sehingga arus yang melewati setiap komponen sama. Rangkaian paralel memiliki lebih dari satu cabang sehingga tegangan pada setiap cabang sama. Hukum Ohm menjelaskan hubungan tegangan, arus, dan hambatan.',
            'concepts' => [
                ['title' => 'Hukum Ohm', 'body' => 'Tegangan sama dengan arus dikalikan hambatan (V = I × R).'],
                ['title' => 'Rangkaian seri', 'body' => 'Hambatan total merupakan jumlah seluruh hambatan komponen.'],
                ['title' => 'Rangkaian paralel', 'body' => 'Kebalikan hambatan total sama dengan jumlah kebalikan hambatan setiap cabang.'],
            ],
            'formulas' => [
                ['label' => 'Hukum Ohm', 'value' => 'V = I × R'],
                ['label' => 'Hambatan seri', 'value' => 'Rₜ = R₁ + R₂'],
                ['label' => 'Hambatan paralel', 'value' => '1/Rₜ = 1/R₁ + 1/R₂'],
            ],
            'steps' => ['Pilih konfigurasi seri atau paralel.', 'Atur tegangan sumber dan nilai resistor.', 'Periksa susunan komponen pada papan rangkaian.', 'Tutup sakelar untuk mengalirkan arus.', 'Bandingkan arus, hambatan total, dan daya pada setiap konfigurasi.'],
            'safety' => 'Simulasi menggunakan rangkaian DC ideal. Hambatan kabel, suhu komponen, dan toleransi resistor tidak diperhitungkan.',
        ],
        'biology' => [
            'slug' => 'biology',
            'name' => 'Mikroskop & Struktur Sel',
            'subject' => 'Biologi',
            'eyebrow' => 'BIOLOGY LABORATORY',
            'short' => 'Amati struktur sel tumbuhan dan sel hewan dengan mikroskop virtual, atur perbesaran, fokus, dan pewarnaan.',
            'duration' => '15 menit',
            'level' => 'Dasar–Menengah',
            'accent' => '#3f9678',
            'objective' => 'Mengenali organel utama sel eukariotik (nukleus, membran sel, dinding sel, dan kloroplas) serta memahami peran perbesaran dan pewarnaan mikroskop.',
            'theory' => 'Sel adalah unit terkecil penyusun makhluk hidup. Sel tumbuhan memiliki dinding sel yang kaku dan kloroplas untuk fotosintesis, sedangkan sel hewan tidak memiliki dinding sel dan berbentuk lebih fleksibel. Untuk mengamati organel yang transparan, mikroskop cahaya memadukan lensa objektif dengan teknik pewarnaan seperti metilen biru.',
            'concepts' => [
                ['title' => 'Sel Tumbuhan vs Hewan', 'body' => 'Sel tumbuhan memiliki dinding sel dan kloroplas, sedangkan sel hewan tidak memilikinya.'],
                ['title' => 'Perbesaran Total', 'body' => 'Perbesaran total adalah hasil kali lensa okuler (10×) dengan lensa objektif yang dipilih.'],
                ['title' => 'Pewarnaan (Staining)', 'body' => 'Metilen biru atau iodin meningkatkan kontras nukleus dan dinding sel agar mudah diamati.'],
            ],
            'formulas' => [
                ['label' => 'Perbesaran total', 'value' => 'M_total = M_okuler × M_objektif'],
                ['label' => 'Skala mikrometer', 'value' => '1 mm = 1.000 µm'],
                ['label' => 'Diameter sel rata-rata', 'value' => '10 µm – 100 µm'],
            ],
            'steps' => ['Pilih jenis preparat (Sel Tumbuhan atau Sel Hewan).', 'Tentukan perbesaran lensa objektif.', 'Atur ketajaman fokus mikrometer.', 'Aktifkan pewarnaan bila ingin memperjelas nukleus.', 'Klik Amati Preparat dan catat organel yang terlihat.'],
            'safety' => 'Simulasi ini menggunakan model visual edukatif untuk pengamatan struktur sel dasar.',
        ],
    ];

    public function index(): View
    {
        return view('virtulab.dashboard', [
            'labs' => $this->labs,
            'pageTitle' => 'Dashboard',
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        abort_unless(array_key_exists($slug, $this->labs), 404);

        $lab = $this->labs[$slug];
        $lab['sim_mode'] = $lab['slug'];
        $activeLaboratorySlug = null;
        $materialQuizId = null;
        $materialId = $request->integer('material');

        if ($materialId > 0) {
            $material = Material::query()
                ->with(['laboratory', 'experiments'])
                ->find($materialId);

            if ($material) {
                $experiment = $material->experiments->first();
                $activeLaboratorySlug = $material->laboratory->slug;
                $materialQuizId = Quiz::query()
                    ->where('laboratory_id', $material->laboratory_id)
                    ->where('title', 'Kuis: '.$material->title)
                    ->value('id');
                $lab['name'] = $material->title;
                $lab['short'] = $material->description ?: $lab['short'];
                $lab['subject'] = $material->laboratory->name;
                $lab['eyebrow'] = strtoupper($material->laboratory->slug).' LABORATORY';
                $lab['theory'] = $material->content;
                $lab['objective'] = $experiment?->objectives ?: ($material->description ?: $lab['objective']);
                $lab['back_url'] = route('laboratories.show', $material->laboratory->slug);
                $lab['back_label'] = $material->laboratory->name;
                $lab['sim_mode'] = $this->resolveSimulationMode($material->title, $experiment?->simulation_type ?? $lab['slug']);

                $paragraphs = array_values(array_filter(
                    array_map('trim', preg_split('/\R{2,}/', (string) $material->content) ?: [])
                ));

                if (count($paragraphs) > 0) {
                    $lab['concepts'] = array_map(
                        static function (string $paragraph, int $index): array {
                            $lines = preg_split('/\R/', $paragraph) ?: [$paragraph];
                            $heading = trim((string) ($lines[0] ?? ''));
                            $title = mb_strlen($heading) <= 64
                                ? rtrim($heading, ':')
                                : 'Konsep '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                            $body = count($lines) > 1
                                ? implode(' ', array_slice($lines, 1))
                                : $paragraph;

                            return [
                                'title' => $title,
                                'body' => $body,
                            ];
                        },
                        array_slice($paragraphs, 0, 3),
                        array_keys(array_slice($paragraphs, 0, 3))
                    );
                }

                if ($experiment && $experiment->instructions) {
                    $steps = array_values(array_filter(array_map(
                        static fn (string $line): string => trim((string) preg_replace('/^\d+\.\s*/', '', trim($line))),
                        preg_split('/\R/', $experiment->instructions) ?: []
                    )));

                    if (count($steps) > 0) {
                        $lab['steps'] = $steps;
                    }
                }
            }
        }

        $recentSubject = match ($activeLaboratorySlug ?? $slug) {
            'fisika', 'physics' => 'physics',
            'kimia', 'chemistry' => 'chemistry',
            'biologi', 'biology' => 'biology',
            'electrical' => 'electrical',
            default => 'physics',
        };

        $currentUrl = $request->fullUrl();
        $recentLabs = array_values(array_filter(
            (array) $request->session()->get('recent_labs', []),
            static fn (array $item): bool => ($item['url'] ?? '') !== $currentUrl
        ));
        array_unshift($recentLabs, [
            'title' => $lab['name'],
            'url' => $currentUrl,
            'subject' => $recentSubject,
        ]);
        $request->session()->put('recent_labs', array_slice($recentLabs, 0, 3));

        return view('virtulab.lab', [
            'lab' => $lab,
            'labs' => $this->labs,
            'pageTitle' => $lab['name'],
            'activeLaboratorySlug' => $activeLaboratorySlug,
            'materialQuizId' => $materialQuizId,
        ]);
    }

    private function resolveSimulationMode(string $title, string $fallback): string
    {
        $lower = mb_strtolower($title);

        if (str_contains($lower, 'newton') || str_contains($lower, 'gaya gesek')) {
            return 'newton';
        }
        if (str_contains($lower, 'suhu') || str_contains($lower, 'kalor')) {
            return 'thermo';
        }
        if (str_contains($lower, 'gelombang') || str_contains($lower, 'bunyi') || str_contains($lower, 'cahaya')) {
            return 'waves';
        }
        if (str_contains($lower, 'elektrolit') || str_contains($lower, 'titrasi') || str_contains($lower, 'skala ph')) {
            return 'ph';
        }
        if (str_contains($lower, 'struktur atom') || str_contains($lower, 'ikatan kimia')) {
            return 'atom';
        }
        if (str_contains($lower, 'transpor membran') || str_contains($lower, 'osmosis')) {
            return 'osmosis';
        }
        if (str_contains($lower, 'fotosintesis') || str_contains($lower, 'jaringan tumbuhan')) {
            return 'photosynthesis';
        }
        if (str_contains($lower, 'pencernaan') || str_contains($lower, 'enzim')) {
            return 'digestion';
        }
        if (str_contains($lower, 'peredaran darah') || str_contains($lower, 'respirasi')) {
            return 'circulation';
        }
        if (str_contains($lower, 'pembelahan sel') || str_contains($lower, 'mitosis')) {
            return 'mitosis';
        }
        if (str_contains($lower, 'genetika') || str_contains($lower, 'mendel') || str_contains($lower, 'ekosistem')) {
            return 'genetics';
        }

        return $fallback;
    }
}
