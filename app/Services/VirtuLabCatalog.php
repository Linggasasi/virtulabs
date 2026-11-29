<?php

namespace App\Services;

class VirtuLabCatalog
{
    public const MODULE_SLUGS = [
        'mechanics-3d',
        'electromagnetism-3d',
        'optics-waves-3d',
        'astronomy-3d',
        'atomic-orbitals-3d',
        'molecular-geometry-3d',
        'organic-crystal-3d',
        'kinetics-equilibrium-3d',
        'cell-molecular-3d',
        'human-anatomy-3d',
        'botany-ecology-3d',
    ];

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return [
            'mechanics-3d' => $this->mechanics(),
            'electromagnetism-3d' => $this->electromagnetism(),
            'optics-waves-3d' => $this->optics(),
            'astronomy-3d' => $this->astronomy(),
            'atomic-orbitals-3d' => $this->atomicOrbitals(),
            'molecular-geometry-3d' => $this->molecularGeometry(),
            'organic-crystal-3d' => $this->organicCrystal(),
            'kinetics-equilibrium-3d' => $this->kineticsEquilibrium(),
            'cell-molecular-3d' => $this->cellMolecular(),
            'human-anatomy-3d' => $this->humanAnatomy(),
            'botany-ecology-3d' => $this->botanyEcology(),
        ];
    }

    public function find(string $slug): ?array
    {
        return $this->all()[$slug] ?? null;
    }

    public function practiceContext(string $slug): ?array
    {
        $lab = $this->find($slug);

        if ($lab === null || blank($lab['theory']) || blank($lab['objective']) || empty($lab['steps'])) {
            return null;
        }

        return [
            'application' => 'VirtuLabs',
            'application_help' => [
                'navigation' => 'Gunakan tab Teori untuk membaca konsep dan tab Praktik untuk membuka ruang simulasi.',
                'simulation' => 'Putar ruang 3D dengan drag, gunakan scroll atau tombol kamera untuk zoom, atur variabel di Panel eksperimen, lalu jalankan simulasi.',
                'results' => 'Hasil pengamatan tampil di bawah ruang praktik. Prediksi dan kesimpulan dapat dicatat pada Lembar kerja eksperimen.',
            ],
            'subject' => $lab['subject'],
            'module' => $lab['name'],
            'source' => 'Konten pembelajaran yang ditampilkan pada halaman simulasi aktif.',
            'learning_objective' => $lab['objective'],
            'theory' => $lab['theory'],
            'concepts' => $lab['concepts'],
            'formulas' => $lab['formulas'],
            'practice_steps' => $lab['steps'],
            'simulation_notes' => $lab['safety'],
        ];
    }

    /** @return array<string, mixed> */
    private function mechanics(): array
    {
        return $this->module(
            'mechanics-3d', 'Mekanika & Gerak', 'Fisika', 'PHYSICS LABORATORY · MECHANICS', '#4c9d91',
            'Analisis lintasan parabola, bidang miring, bandul, serta vektor gaya pada ruang 3D.',
            'Memahami hubungan sudut elevasi, kecepatan awal, massa, gesekan, dan gravitasi terhadap gerak benda serta komponen vektor gaya.',
            'Gerak mekanika dalam ruang 3D mencakup kinematika dan dinamika seperti lintasan proyektil, gerak pada bidang miring, ayunan bandul, serta keseimbangan dan resultan vektor gaya.',
            [
                ['title' => 'Kinematika gerak', 'body' => 'Posisi, kecepatan, dan percepatan berubah sesuai waktu dan lintasan gerak.'],
                ['title' => 'Vektor gaya', 'body' => 'Gaya berat, normal, dan gesek menentukan percepatan menurut Hukum Newton.'],
                ['title' => 'Lintasan parabola', 'body' => 'Gerak horizontal seragam berpadu dengan percepatan gravitasi vertikal.'],
            ],
            [['label' => 'Tinggi maksimum', 'value' => 'hₘₐₓ = v₀² sin²(θ) / 2g'], ['label' => 'Jangkauan mendatar', 'value' => 'xₘₐₓ = v₀² sin(2θ) / g'], ['label' => 'Hukum II Newton', 'value' => 'ΣF = ma']],
            ['Atur kecepatan awal, sudut elevasi, massa, dan koefisien gesek.', 'Amati lintasan 3D serta panjang panah vektor gaya secara real-time.', 'Bandingkan jangkauan dan tinggi maksimum antar variasi parameter.'],
            'Simulasi menggunakan model kinematika dan dinamika ideal pada ruang virtual.',
        );
    }

    /** @return array<string, mixed> */
    private function electromagnetism(): array
    {
        return $this->module(
            'electromagnetism-3d', 'Listrik & Magnet', 'Fisika', 'PHYSICS LABORATORY · ELECTROMAGNETISM', '#4c9d91',
            'Visualisasi garis medan magnet di sekitar penghantar berarus, kaidah tangan kanan 3D, dan lintasan heliks muatan.',
            'Menentukan arah medan magnet dan gaya Lorentz pada partikel bermuatan atau kawat berarus dalam medan magnet.',
            'Arus listrik pada penghantar menimbulkan medan magnet, sedangkan muatan yang bergerak di dalam medan mengalami gaya Lorentz tegak lurus terhadap kecepatan dan medan magnet.',
            [['title' => 'Medan magnet arus', 'body' => 'Arah garis medan mengelilingi kawat mengikuti kaidah tangan kanan.'], ['title' => 'Gaya Lorentz', 'body' => 'Partikel bermuatan yang bergerak memotong garis medan mengalami gaya pembelok.'], ['title' => 'Lintasan heliks', 'body' => 'Komponen kecepatan sejajar dan tegak lurus medan menghasilkan gerak heliks.']],
            [['label' => 'Gaya Lorentz muatan', 'value' => 'F⃗ = q(v⃗ × B⃗)'], ['label' => 'Gaya kawat berarus', 'value' => 'F = BIL sin(θ)'], ['label' => 'Besar gaya magnet', 'value' => 'F = qvB sin(θ)']],
            ['Ubah arah dan besar arus serta kerapatan fluks magnet.', 'Perhatikan orientasi medan magnet dan arah gaya pada ruang 3D.', 'Amati lintasan partikel bermuatan saat variabel diubah.'],
            'Simulasi medan magnet dan gaya Lorentz ditampilkan secara konseptual dalam ruang virtual.',
        );
    }

    /** @return array<string, mixed> */
    private function optics(): array
    {
        return $this->module(
            'optics-waves-3d', 'Gelombang & Optik', 'Fisika', 'PHYSICS LABORATORY · OPTICS & WAVES', '#4c9d91',
            'Simulasi pembentukan bayangan 3D pada lensa/cermin lengkung serta pola interferensi celah ganda.',
            'Menganalisis letak dan sifat bayangan berdasarkan jarak benda dan fokus, serta pola terang-gelap gelombang cahaya.',
            'Berkas cahaya melalui lensa atau dipantulkan cermin membentuk bayangan menurut jarak benda, fokus, dan jarak bayangan. Superposisi gelombang pada celah ganda menghasilkan pola interferensi.',
            [['title' => 'Pembentukan bayangan', 'body' => 'Perpotongan sinar istimewa menentukan posisi dan sifat bayangan.'], ['title' => 'Sinar istimewa', 'body' => 'Sinar sejajar sumbu utama, melalui fokus, atau pusat optik mengikuti aturan geometri.'], ['title' => 'Interferensi celah ganda', 'body' => 'Beda lintasan menentukan pola terang konstruktif dan gelap destruktif.']],
            [['label' => 'Persamaan lensa tipis', 'value' => '1/f = 1/s + 1/s′'], ['label' => 'Perbesaran linear', 'value' => 'M = |s′/s|'], ['label' => 'Interferensi konstruktif', 'value' => 'd sin(θ) = nλ']],
            ['Geser posisi benda atau ubah jarak fokus serta panjang gelombang.', 'Perhatikan berkas sinar istimewa dan posisi bayangan.', 'Bandingkan pola terang-gelap saat jarak celah atau panjang gelombang berubah.'],
            'Simulasi optik geometris dan gelombang cahaya menggunakan model ideal tanpa paparan cahaya nyata.',
        );
    }

    /** @return array<string, mixed> */
    private function astronomy(): array
    {
        return $this->module(
            'astronomy-3d', 'Tata Surya & Astrofisika', 'Fisika', 'PHYSICS LABORATORY · ASTRONOMY', '#4c9d91',
            'Simulasi orbit benda langit, kemiringan sumbu rotasi, fase bulan, dan geometri bayangan gerhana dalam ruang 3D.',
            'Memahami hukum gravitasi universal, dinamika orbit, serta posisi relatif Matahari, Bumi, dan Bulan saat gerhana.',
            'Gaya gravitasi menjaga orbit planet dan satelit. Posisi relatif Matahari, Bumi, dan Bulan menentukan fase Bulan serta pembentukan bayangan umbra dan penumbra.',
            [['title' => 'Gaya gravitasi', 'body' => 'Gaya tarik berbanding lurus dengan perkalian massa dan berbanding terbalik dengan kuadrat jarak.'], ['title' => 'Orbit & kemiringan sumbu', 'body' => 'Rotasi dan revolusi memengaruhi orientasi serta dinamika tata surya.'], ['title' => 'Fase dan gerhana', 'body' => 'Sudut pandang cahaya Matahari menentukan fase Bulan dan geometri bayangan.']],
            [['label' => 'Gravitasi Newton', 'value' => 'F = Gm₁m₂/r²'], ['label' => 'Kecepatan orbit', 'value' => 'v = √(GM/r)']],
            ['Sesuaikan kecepatan simulasi dan pilih sudut pandang orbit.', 'Amati perubahan posisi benda langit serta fase Bulan.', 'Perhatikan kerucut umbra dan penumbra pada konfigurasi gerhana.'],
            'Skala jarak dan ukuran benda langit disesuaikan untuk kejelasan visual ruang 3D.',
        );
    }

    /** @return array<string, mixed> */
    private function atomicOrbitals(): array
    {
        return $this->module(
            'atomic-orbitals-3d', 'Struktur Atom & Sistem Periodik', 'Kimia', 'CHEMISTRY LABORATORY · ATOMIC STRUCTURE', '#6c9da8',
            'Visualisasi bentuk 3D orbital atom (s, p, d) dan perbandingan jari-jari atom berdasarkan konfigurasi elektron.',
            'Mengaitkan bilangan kuantum dan konfigurasi elektron dengan bentuk awan probabilitas orbital serta tren keperiodikan unsur.',
            'Elektron menempati tingkat energi dan orbital tertentu yang digambarkan melalui bilangan kuantum. Bentuk orbital dan ukuran atom menunjukkan pola periodik unsur.',
            [['title' => 'Bentuk orbital 3D', 'body' => 'Orbital s berbentuk bola, p berbentuk cuping ganda, dan d memiliki geometri kompleks.'], ['title' => 'Bilangan kuantum', 'body' => 'n, l, m, dan s menyatakan keadaan elektron dalam atom.'], ['title' => 'Tren jari-jari atom', 'body' => 'Jari-jari bertambah ke bawah golongan dan berkurang ke kanan periode.']],
            [['label' => 'Bilangan azimut', 'value' => 'l = 0, 1, …, n − 1'], ['label' => 'Bilangan magnetik', 'value' => 'm ∈ [−l, +l]'], ['label' => 'Kapasitas kulit', 'value' => '2n² elektron']],
            ['Pilih nomor atom atau jenis orbital.', 'Aktifkan mode irisan untuk melihat struktur internal.', 'Bandingkan ukuran relatif atom dan konfigurasi elektronnya.'],
            'Model orbital 3D merupakan representasi probabilitas elektron, bukan lintasan klasik padat.',
        );
    }

    /** @return array<string, mixed> */
    private function molecularGeometry(): array
    {
        return $this->module(
            'molecular-geometry-3d', 'Ikatan & Geometri Molekul', 'Kimia', 'CHEMISTRY LABORATORY · VSEPR & POLARITY', '#6c9da8',
            'Eksplorasi geometri molekul 3D, sudut ikatan, pasangan elektron bebas (PEB), dan kepolaran molekul.',
            'Memprediksi bentuk molekul dan sudut ikatan berdasarkan domain elektron serta menentukan kepolaran molekul.',
            'Teori VSEPR menyatakan pasangan elektron di sekitar atom pusat saling menempati posisi sejauh mungkin. PEB memengaruhi sudut ikatan dan resultan momen dipol.',
            [['title' => 'Tolakan domain elektron', 'body' => 'PEB–PEB > PEB–PEI > PEI–PEI.'], ['title' => 'Sudut ikatan', 'body' => 'Linear, trigonal planar, tetrahedral, bengkok, dan piramida trigonal memiliki sudut khas.'], ['title' => 'Kepolaran molekul', 'body' => 'Molekul polar memiliki momen dipol bersih yang tidak saling meniadakan.']],
            [['label' => 'Domain elektron', 'value' => 'Domain = PEI + PEB'], ['label' => 'Momen dipol', 'value' => 'μ⃗ = qd⃗']],
            ['Atur jumlah PEI dan PEB di sekitar atom pusat.', 'Amati perubahan bentuk 3D dan sudut ikatan.', 'Periksa arah momen dipol untuk menentukan kepolaran.'],
            'Visualisasi molekul menggunakan geometri ruang ideal untuk memudahkan analisis struktur.',
        );
    }

    /** @return array<string, mixed> */
    private function organicCrystal(): array
    {
        return $this->module(
            'organic-crystal-3d', 'Kimia Organik & Kristalografi', 'Kimia', 'CHEMISTRY LABORATORY · ORGANIC & CRYSTALS', '#6c9da8',
            'Visualisasi konformasi sikloheksana (chair/boat), isomer optik/kiralitas, dan struktur sel satuan kristal 3D.',
            'Membedakan kestabilan konformer, mengenali pusat kiral, dan memahami susunan partikel pada sel satuan kristal.',
            'Sikloheksana dapat berkonformasi kursi atau perahu. Molekul kiral memiliki bayangan cermin yang tidak berimpit, sedangkan kristal tersusun atas sel satuan berulang.',
            [['title' => 'Posisi aksial–ekuatorial', 'body' => 'Substituen besar umumnya lebih stabil pada posisi ekuatorial.'], ['title' => 'Enantiomer & kiralitas', 'body' => 'Pasangan enantiomer adalah bayangan cermin yang tidak dapat berimpit.'], ['title' => 'Sel satuan kristal', 'body' => 'Susunan partikel menentukan kepadatan dan geometri kisi kristal.']],
            [['label' => 'SC', 'value' => 'Z = 8 × 1/8 = 1'], ['label' => 'BCC', 'value' => 'Z = 8 × 1/8 + 1 = 2'], ['label' => 'FCC', 'value' => 'Z = 8 × 1/8 + 6 × 1/2 = 4']],
            ['Putar sudut konformasi untuk membandingkan bentuk kursi dan perahu.', 'Uji bayangan cermin molekul kiral.', 'Alihkan tipe sel satuan untuk mengamati susunan partikel.'],
            'Struktur 3D ditampilkan sebagai model edukasi dan tidak melibatkan bahan kimia fisik.',
        );
    }

    /** @return array<string, mixed> */
    private function kineticsEquilibrium(): array
    {
        return $this->module(
            'kinetics-equilibrium-3d', 'Kinetika & Kesetimbangan Kimia', 'Kimia', 'CHEMISTRY LABORATORY · KINETICS & EQUILIBRIUM', '#6c9da8',
            'Simulasi tumbukan partikel 3D dengan energi aktivasi serta pergeseran kesetimbangan saat kondisi sistem diubah.',
            'Menganalisis pengaruh suhu, konsentrasi, tekanan/volume, dan katalis terhadap laju reaksi dan kesetimbangan dinamis.',
            'Reaksi berlangsung saat partikel bertumbukan dengan orientasi tepat dan energi cukup setara energi aktivasi. Perubahan kondisi menggeser kesetimbangan sesuai asas Le Chatelier.',
            [['title' => 'Tumbukan efektif', 'body' => 'Hanya tumbukan berorientasi dan berenergi cukup yang menghasilkan reaksi.'], ['title' => 'Energi aktivasi & katalis', 'body' => 'Katalis mempercepat laju melalui jalur dengan energi aktivasi lebih rendah.'], ['title' => 'Le Chatelier', 'body' => 'Kesetimbangan merespons gangguan untuk mengurangi pengaruh gangguan tersebut.']],
            [['label' => 'Laju reaksi', 'value' => 'v = −Δ[A]/Δt = +Δ[B]/Δt'], ['label' => 'Tetapan kesetimbangan', 'value' => 'Kc = [C]ᶜ[D]ᵈ/[A]ᵃ[B]ᵇ']],
            ['Ubah suhu, konsentrasi, atau tambahkan katalis.', 'Amati frekuensi tumbukan efektif dan perubahan partikel.', 'Perhatikan pergeseran komposisi reaktan dan produk.'],
            'Simulasi tumbukan dan kesetimbangan menggunakan model partikel ideal dalam ruang virtual.',
        );
    }

    /** @return array<string, mixed> */
    private function cellMolecular(): array
    {
        return $this->module(
            'cell-molecular-3d', 'Biologi Sel & Molekuler', 'Biologi', 'BIOLOGY LABORATORY · CELL & MOLECULAR', '#4c9d91',
            'Eksplorasi struktur sel hewan dan tumbuhan (exploded view), heliks ganda DNA, serta alur ekspresi genetik dalam 3D.',
            'Mengidentifikasi fungsi organel sel eukariotik serta memahami struktur DNA dan tahapan sintesis protein.',
            'Sel eukariotik memiliki organel terspesialisasi. Informasi genetik diekspresikan melalui transkripsi DNA menjadi RNA dan translasi menjadi polipeptida.',
            [['title' => 'Fungsi organel', 'body' => 'Organel menjalankan fungsi mulai dari regulasi genetik hingga respirasi atau fotosintesis.'], ['title' => 'Struktur DNA', 'body' => 'A berpasangan dengan T, dan G berpasangan dengan C.'], ['title' => 'Transkripsi & translasi', 'body' => 'Informasi disalin ke mRNA lalu diterjemahkan menjadi asam amino di ribosom.']],
            [['label' => 'Pasangan basa', 'value' => 'A = T dan G ≡ C'], ['label' => 'Ekspresi genetik', 'value' => 'DNA → mRNA → Polipeptida']],
            ['Gunakan exploded view atau hotspot pada organel.', 'Bandingkan komponen sel hewan dan sel tumbuhan.', 'Jalankan tahapan proses molekuler untuk mengamati alur informasi.'],
            'Model sel dan struktur molekuler merupakan visualisasi edukatif mikroskopis dalam ruang virtual.',
        );
    }

    /** @return array<string, mixed> */
    private function humanAnatomy(): array
    {
        return $this->module(
            'human-anatomy-3d', 'Anatomi & Fisiologi Manusia', 'Biologi', 'BIOLOGY LABORATORY · HUMAN ANATOMY', '#4c9d91',
            'Pengamatan 3D sistem peredaran darah, pernapasan hingga alveolus, serta koordinasi dan ekskresi organ.',
            'Menelusuri mekanisme kerja organ dan aliran zat/gas pada sistem fisiologis manusia.',
            'Sistem organ manusia bekerja terkoordinasi menjaga homeostasis. Jantung memompa darah, paru memfasilitasi pertukaran gas, dan organ regulasi menjaga keseimbangan tubuh.',
            [['title' => 'Siklus jantung & katup', 'body' => 'Kontraksi dan relaksasi ruang jantung serta katup menjaga aliran darah searah.'], ['title' => 'Difusi gas alveolus', 'body' => 'O₂ dan CO₂ berdifusi melintasi membran alveolus dan kapiler.'], ['title' => 'Integrasi sistem organ', 'body' => 'Peredaran darah, pernapasan, saraf, dan ekskresi saling mendukung.']],
            [['label' => 'Curah jantung', 'value' => 'CO = HR × SV'], ['label' => 'Ventilasi paru', 'value' => 'V̇E = f × VT']],
            ['Aktifkan mode cutaway/X-ray pada struktur organ.', 'Sesuaikan laju atau parameter simulasi.', 'Telusuri jalur aliran darah, udara, atau sinyal.'],
            'Visualisasi anatomi 3D digunakan untuk pembelajaran biologi dan fisiologi.',
        );
    }

    /** @return array<string, mixed> */
    private function botanyEcology(): array
    {
        return $this->module(
            'botany-ecology-3d', 'Botani & Ekologi', 'Biologi', 'BIOLOGY LABORATORY · BOTANY & ECOLOGY', '#4c9d91',
            'Visualisasi sayatan 3D jaringan daun, mekanisme buka-tutup stomata, dan siklus biogeokimia dalam ekosistem.',
            'Menghubungkan struktur jaringan tumbuhan dengan fotosintesis/transpirasi serta menganalisis perputaran unsur dalam ekosistem.',
            'Jaringan daun mengatur fotosintesis dan transpirasi. Unsur seperti karbon dan nitrogen bersirkulasi melalui komponen biotik dan abiotik ekosistem.',
            [['title' => 'Jaringan daun & stomata', 'body' => 'Mesofil menjadi lokasi utama fotosintesis, sedangkan stomata mengatur pertukaran gas.'], ['title' => 'Xilem & floem', 'body' => 'Xilem mengangkut air dan mineral, floem mengedarkan hasil fotosintesis.'], ['title' => 'Siklus biogeokimia', 'body' => 'Unsur berpindah melalui proses biologis, geologis, dan kimia.']],
            [['label' => 'Fotosintesis', 'value' => '6CO₂ + 6H₂O → C₆H₁₂O₆ + 6O₂'], ['label' => 'Respirasi', 'value' => 'C₆H₁₂O₆ + 6O₂ → 6CO₂ + 6H₂O + Energi']],
            ['Ubah intensitas cahaya atau faktor lingkungan.', 'Amati respons jaringan daun dan bukaan stomata.', 'Pilih lapisan siklus untuk menelusuri alur unsur.'],
            'Simulasi jaringan tumbuhan dan ekosistem disajikan sebagai model pembelajaran konseptual.',
        );
    }

    /**
     * @param  array<int, array<string, string>>  $concepts
     * @param  array<int, array<string, string>>  $formulas
     * @param  array<int, string>  $steps
     * @return array<string, mixed>
     */
    private function module(
        string $slug,
        string $name,
        string $subject,
        string $eyebrow,
        string $accent,
        string $short,
        string $objective,
        string $theory,
        array $concepts,
        array $formulas,
        array $steps,
        string $safety,
    ): array {
        $duration = str_starts_with($slug, 'atomic-orbitals') || str_starts_with($slug, 'molecular-geometry')
            ? '15 menit'
            : '15–20 menit';

        return [
            'slug' => $slug,
            'name' => $name,
            'subject' => $subject,
            'eyebrow' => $eyebrow,
            'short' => $short,
            'duration' => $duration,
            'level' => str_starts_with($slug, 'astronomy')
                || str_starts_with($slug, 'cell-molecular')
                || str_starts_with($slug, 'human-anatomy')
                || str_starts_with($slug, 'botany')
                    ? 'Dasar–Menengah'
                    : 'Menengah',
            'accent' => $accent,
            'objective' => $objective,
            'theory' => $theory,
            'concepts' => $concepts,
            'formulas' => $formulas,
            'steps' => $steps,
            'safety' => $safety,
        ];
    }
}
