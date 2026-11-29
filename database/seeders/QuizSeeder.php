<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(LaboratorySeeder::class);

        $labs = Laboratory::query()->pluck('id', 'slug');

        $catalog = [
            [
                'lab_slug' => 'fisika',
                'title' => 'Pre-Test Fisika: Konsep Dasar Gerak & Listrik',
                'description' => 'Uji pemahaman awal sebelum mempelajari materi dan simulasi Gerak Parabola serta Rangkaian Listrik.',
                'questions' => [
                    [
                        'question' => 'Pada gerak parabola di permukaan bumi, gaya utama yang memengaruhi percepatan vertikal benda (jika hambatan udara diabaikan) adalah…',
                        'option_a' => 'Gaya gesek udara',
                        'option_b' => 'Gaya gravitasi bumi',
                        'option_c' => 'Gaya sentripetal',
                        'option_d' => 'Gaya pegas',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Komponen kecepatan horizontal (sumbu-x) pada gerak parabola ideal bersifat…',
                        'option_a' => 'Selalu berubah mengikuti gravitasi',
                        'option_b' => 'Selalu nol di titik tertinggi',
                        'option_c' => 'Tetap (konstan) sepanjang lintasan',
                        'option_d' => 'Berkurang secara eksponensial',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Satuan SI untuk hambatan listrik (resistor) adalah…',
                        'option_a' => 'Volt (V)',
                        'option_b' => 'Ampere (A)',
                        'option_c' => 'Watt (W)',
                        'option_d' => 'Ohm (Ω)',
                        'correct_answer' => 'd',
                    ],
                    [
                        'question' => 'Menurut Hukum Ohm, hubungan antara tegangan (V), arus (I), dan hambatan (R) adalah…',
                        'option_a' => 'V = I × R',
                        'option_b' => 'I = V × R',
                        'option_c' => 'R = V × I',
                        'option_d' => 'V = I / R',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Pada titik tertinggi lintasan gerak parabola, nilai kecepatan vertikal (vy) adalah…',
                        'option_a' => 'Maksimum',
                        'option_b' => 'Sama dengan kecepatan awal',
                        'option_c' => 'Nol',
                        'option_d' => 'Negatif tak hingga',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Satuan Sistem Internasional (SI) untuk kuat arus listrik adalah…',
                        'option_a' => 'Volt (V)',
                        'option_b' => 'Ampere (A)',
                        'option_c' => 'Watt (W)',
                        'option_d' => 'Joule (J)',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Pada rangkaian seri dua resistor, hambatan totalnya dihitung dengan cara…',
                        'option_a' => 'Menjumlahkan kedua nilai hambatan (R₁ + R₂)',
                        'option_b' => 'Mengalikan kedua hambatan',
                        'option_c' => 'Membagi tegangan dengan daya',
                        'option_d' => 'Mengurangkan R₁ dengan R₂',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Alat ukur untuk mengukur beda potensial (tegangan) listrik adalah…',
                        'option_a' => 'Amperemeter',
                        'option_b' => 'Voltmeter',
                        'option_c' => 'Barometer',
                        'option_d' => 'Higrometer',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Besaran yang memiliki nilai dan arah sekaligus disebut besaran…',
                        'option_a' => 'Skalar',
                        'option_b' => 'Vektor',
                        'option_c' => 'Pokok',
                        'option_d' => 'Konstan',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Jika gaya dorong bekerja pada benda bermassa m, percepatan benda menurut Hukum II Newton adalah…',
                        'option_a' => 'a = ΣF / m',
                        'option_b' => 'a = m / ΣF',
                        'option_c' => 'a = ΣF × m',
                        'option_d' => 'a = m × g',
                        'correct_answer' => 'a',
                    ],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Post-Test Fisika: Evaluasi Praktikum 3D',
                'description' => 'Evaluasi setelah mencoba simulasi Gerak Parabola dan Rangkaian Listrik Seri/Paralel.',
                'questions' => [
                    [
                        'question' => 'Pada ketinggian awal dan akhir yang sama, sudut elevasi yang menghasilkan jarak tembak horizontal terjauh adalah…',
                        'option_a' => '30°',
                        'option_b' => '45°',
                        'option_c' => '60°',
                        'option_d' => '75°',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Jika peluncuran dilakukan di Bulan (g = 1,62 m/s²) dengan kecepatan awal yang sama seperti di Bumi, maka tinggi maksimumnya akan…',
                        'option_a' => 'Jauh lebih tinggi daripada di Bumi',
                        'option_b' => 'Lebih rendah daripada di Bumi',
                        'option_c' => 'Sama persis dengan di Bumi',
                        'option_d' => 'Menjadi nol',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Dua resistor R1 = 100 Ω dan R2 = 220 Ω dirangkai secara seri. Hambatan totalnya adalah…',
                        'option_a' => '68,75 Ω',
                        'option_b' => '120 Ω',
                        'option_c' => '320 Ω',
                        'option_d' => '22.000 Ω',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Dibandingkan rangkaian seri dengan nilai resistor yang sama, rangkaian paralel menghasilkan arus total yang…',
                        'option_a' => 'Lebih kecil karena hambatan total membesar',
                        'option_b' => 'Lebih besar karena hambatan total mengecil',
                        'option_c' => 'Sama besar',
                        'option_d' => 'Selalu nol',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Jika tegangan sumber V = 12 V dan hambatan total R = 300 Ω, besar arus listrik yang mengalir adalah…',
                        'option_a' => '0,04 A',
                        'option_b' => '0,40 A',
                        'option_c' => '25 A',
                        'option_d' => '3.600 A',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Pasangan sudut elevasi pada gerak parabola yang menghasilkan jarak horizontal sama adalah…',
                        'option_a' => '30° dan 60°',
                        'option_b' => '15° dan 45°',
                        'option_c' => '45° dan 80°',
                        'option_d' => '10° dan 20°',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Jika tegangan 9 V mengalirkan arus 0,1 A pada rangkaian, daya listrik totalnya (P = V × I) adalah…',
                        'option_a' => '0,09 W',
                        'option_b' => '0,9 W',
                        'option_c' => '9 W',
                        'option_d' => '90 W',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Pada rangkaian paralel, besar tegangan (beda potensial) di setiap cabang resistor adalah…',
                        'option_a' => 'Sama besar dengan tegangan sumber',
                        'option_b' => 'Selalu nol',
                        'option_c' => 'Setengah tegangan sumber',
                        'option_d' => 'Berbanding terbalik dengan arus',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Jika kecepatan awal proyektil digandakan (2×), tinggi maksimumnya menjadi…',
                        'option_a' => '2 kali lipat',
                        'option_b' => '4 kali lipat',
                        'option_c' => 'Setengahnya',
                        'option_d' => 'Tetap sama',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Pada simulasi gerak parabola, percepatan gravitasi selalu mengarah ke…',
                        'option_a' => 'Bawah (sumbu-y negatif)',
                        'option_b' => 'Kanan (sumbu-x positif)',
                        'option_c' => 'Atas (sumbu-y positif)',
                        'option_d' => 'Kiri (sumbu-x negatif)',
                        'correct_answer' => 'a',
                    ],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Pre-Test Kimia: Asam, Basa & Reaksi Kimia',
                'description' => 'Cek pemahaman awal sebelum mempelajari reaksi asam-basa di laboratorium virtual.',
                'questions' => [
                    [
                        'question' => 'Zat utama bersifat asam yang terkandung dalam cuka dapur adalah…',
                        'option_a' => 'Asam sulfat (H₂SO₄)',
                        'option_b' => 'Asam asetat (CH₃COOH)',
                        'option_c' => 'Natrium hidroksida (NaOH)',
                        'option_d' => 'Kalsium karbonat (CaCO₃)',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Nama kimia dari soda kue yang bereaksi dengan cuka adalah…',
                        'option_a' => 'Natrium klorida (NaCl)',
                        'option_b' => 'Natrium bikarbonat (NaHCO₃)',
                        'option_c' => 'Kalium nitrat (KNO₃)',
                        'option_d' => 'Amonia (NH₃)',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Salah satu ciri paling mudah diamati saat reaksi kimia menghasilkan gas adalah…',
                        'option_a' => 'Munculnya gelembung-gelembung gas',
                        'option_b' => 'Bentuk gelas kimia berubah permanen',
                        'option_c' => 'Massa total hilang menjadi nol',
                        'option_d' => 'Cairan membeku seketika',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Nilai pH untuk larutan yang bersifat asam berada pada rentang…',
                        'option_a' => 'pH = 7',
                        'option_b' => 'pH > 7',
                        'option_c' => 'pH < 7',
                        'option_d' => 'pH > 14',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Alat laboratorium berbentuk silinder kaca dengan skala mililiter untuk menampung reaksi larutan disebut…',
                        'option_a' => 'Neraca ohaus',
                        'option_b' => 'Gelas kimia (beaker)',
                        'option_c' => 'Mikroskop',
                        'option_d' => 'Multimeter',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Nilai pH untuk larutan yang bersifat netral pada suhu ruang adalah…',
                        'option_a' => '2',
                        'option_b' => '5',
                        'option_c' => '7',
                        'option_d' => '12',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Larutan yang memiliki pH kurang dari 7 bersifat…',
                        'option_a' => 'Asam',
                        'option_b' => 'Basa',
                        'option_c' => 'Netral',
                        'option_d' => 'Non-polar',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Partikel inti atom yang bermuatan positif adalah…',
                        'option_a' => 'Elektron',
                        'option_b' => 'Proton',
                        'option_c' => 'Neutron',
                        'option_d' => 'Foton',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Rumus kimia untuk gas karbon dioksida adalah…',
                        'option_a' => 'CO',
                        'option_b' => 'CO₂',
                        'option_c' => 'O₂',
                        'option_d' => 'H₂O',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Zat yang mempercepat laju reaksi tanpa ikut habis bereaksi disebut…',
                        'option_a' => 'Katalis',
                        'option_b' => 'Pereaksi pembatas',
                        'option_c' => 'Pelarut',
                        'option_d' => 'Endapan',
                        'correct_answer' => 'a',
                    ],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Post-Test Kimia: Stoikiometri Reaksi Asam–Basa',
                'description' => 'Evaluasi pemahaman setelah melakukan eksperimen reaksi cuka dan soda kue.',
                'questions' => [
                    [
                        'question' => 'Gas yang terbentuk dari reaksi antara asam asetat (cuka) dan natrium bikarbonat (soda kue) adalah…',
                        'option_a' => 'Oksigen (O₂)',
                        'option_b' => 'Hidrogen (H₂)',
                        'option_c' => 'Karbon dioksida (CO₂)',
                        'option_d' => 'Nitrogen (N₂)',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Dalam persamaan reaksi CH₃COOH + NaHCO₃ → CH₃COONa + H₂O + CO₂, perbandingan mol pereaksi adalah…',
                        'option_a' => '1 : 1',
                        'option_b' => '1 : 2',
                        'option_c' => '2 : 1',
                        'option_d' => '3 : 2',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Zat pereaksi yang lebih dulu habis sehingga membatasi jumlah produk (gas CO₂) yang terbentuk disebut…',
                        'option_a' => 'Katalisator',
                        'option_b' => 'Pereaksi pembatas',
                        'option_c' => 'Pelarut universal',
                        'option_d' => 'Indikator asam-basa',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Jika volume cuka sangat sedikit namun soda kue terus ditambahkan berlebih, maka volume gas CO₂ yang dihasilkan akan…',
                        'option_a' => 'Terus bertambah tanpa batas',
                        'option_b' => 'Berhenti bertambah setelah cuka habis bereaksi',
                        'option_c' => 'Berubah menjadi gas klorin',
                        'option_d' => 'Menurun hingga negatif',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Selain gas CO₂ dan garam natrium asetat, produk cair yang dihasilkan dari reaksi tersebut adalah…',
                        'option_a' => 'Air (H₂O)',
                        'option_b' => 'Asam klorida (HCl)',
                        'option_c' => 'Etanol (C₂H₅OH)',
                        'option_d' => 'Hidrogen peroksida (H₂O₂)',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Massa molar (Mr) natrium bikarbonat (NaHCO₃) adalah sekitar…',
                        'option_a' => '40 g/mol',
                        'option_b' => '60 g/mol',
                        'option_c' => '84 g/mol',
                        'option_d' => '100 g/mol',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Rumus menghitung jumlah mol (n) dari massa zat (gram) dan massa molar (Mr) adalah…',
                        'option_a' => 'n = massa / Mr',
                        'option_b' => 'n = massa × Mr',
                        'option_c' => 'n = Mr / massa',
                        'option_d' => 'n = massa + Mr',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Pada keadaan ruang (RTP), 1 mol gas ideal memiliki volume sekitar…',
                        'option_a' => '12 liter',
                        'option_b' => '24 liter',
                        'option_c' => '48 liter',
                        'option_d' => '100 liter',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Reaksi antara asam dan basa untuk menghasilkan garam dan air disebut reaksi…',
                        'option_a' => 'Netralisasi',
                        'option_b' => 'Fermentasi',
                        'option_c' => 'Sublimasi',
                        'option_d' => 'Distilasi',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Simbol wujud zat (g) di belakang CO₂(g) menandakan produk berbentuk…',
                        'option_a' => 'Padatan',
                        'option_b' => 'Cairan',
                        'option_c' => 'Gas',
                        'option_d' => 'Larutan',
                        'correct_answer' => 'c',
                    ],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Pre-Test Biologi: Struktur Sel & Organel',
                'description' => 'Uji pengetahuan awal tentang sel, membran, dan fungsi organel sebelum mempelajari materi Biologi.',
                'questions' => [
                    [
                        'question' => 'Unit struktural dan fungsional terkecil penyusun makhluk hidup adalah…',
                        'option_a' => 'Jaringan',
                        'option_b' => 'Organ',
                        'option_c' => 'Sel',
                        'option_d' => 'Sistem organ',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Bagian sel yang berfungsi mengendalikan seluruh aktivitas sel dan menyimpan materi genetik (DNA) adalah…',
                        'option_a' => 'Nukleus (inti sel)',
                        'option_b' => 'Dinding sel',
                        'option_c' => 'Vakuola',
                        'option_d' => 'Lisosom',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Organel sel yang dikenal sebagai penghasil energi (ATP) melalui respirasi seluler adalah…',
                        'option_a' => 'Ribosom',
                        'option_b' => 'Mitokondria',
                        'option_c' => 'Badan Golgi',
                        'option_d' => 'Sentriol',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Struktur tipis selektif permeabel yang mengatur keluar-masuknya zat dari dan ke dalam sel adalah…',
                        'option_a' => 'Membran sel',
                        'option_b' => 'Nukleolus',
                        'option_c' => 'Kromosom',
                        'option_d' => 'Sitoskeleton',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Organel yang hanya dimiliki sel tumbuhan untuk melakukan fotosintesis adalah…',
                        'option_a' => 'Mitokondria',
                        'option_b' => 'Ribosom',
                        'option_c' => 'Kloroplas',
                        'option_d' => 'Retikulum endoplasma',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Pusat kendali seluruh aktivitas sel yang menyimpan materi genetik DNA adalah…',
                        'option_a' => 'Nukleus',
                        'option_b' => 'Vakuola',
                        'option_c' => 'Lisosom',
                        'option_d' => 'Dinding sel',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Organel penghasil energi ATP melalui respirasi seluler adalah…',
                        'option_a' => 'Mitokondria',
                        'option_b' => 'Ribosom',
                        'option_c' => 'Sentriol',
                        'option_d' => 'Badan Golgi',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Perpindahan molekul air melalui membran semipermeabel disebut…',
                        'option_a' => 'Difusi',
                        'option_b' => 'Osmosis',
                        'option_c' => 'Mitosis',
                        'option_d' => 'Fotolisis',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Dinding sel tumbuhan tersusun utama oleh zat…',
                        'option_a' => 'Selulosa',
                        'option_b' => 'Protein pepsin',
                        'option_c' => 'Lemak jenuh',
                        'option_d' => 'Asam nukleat',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Cairan di dalam sel tempat organel berada disebut…',
                        'option_a' => 'Sitoplasma',
                        'option_b' => 'Kromosom',
                        'option_c' => 'Stomata',
                        'option_d' => 'Alveolus',
                        'correct_answer' => 'a',
                    ],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Post-Test Biologi: Pemahaman Sel & Ekosistem',
                'description' => 'Evaluasi setelah mempelajari materi sel, organel, dan interaksi biologis.',
                'questions' => [
                    [
                        'question' => 'Perbedaan utama antara sel prokariotik dan sel eukariotik terletak pada ada tidaknya…',
                        'option_a' => 'Ribosom',
                        'option_b' => 'Membran inti sel',
                        'option_c' => 'Sitoplasma',
                        'option_d' => 'Materi genetik',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Organel yang berperan langsung dalam sintesis protein di dalam sel adalah…',
                        'option_a' => 'Ribosom',
                        'option_b' => 'Vakuola',
                        'option_c' => 'Peroksisom',
                        'option_d' => 'Dinding sel',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Alat optik utama di laboratorium Biologi yang digunakan untuk mengamati sel dan mikroorganisme berukuran mikrometer adalah…',
                        'option_a' => 'Teleskop',
                        'option_b' => 'Mikroskop',
                        'option_c' => 'Barometer',
                        'option_d' => 'Spektroskop',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Kumpulan sel yang memiliki bentuk dan fungsi yang sama akan membentuk…',
                        'option_a' => 'Organel',
                        'option_b' => 'Jaringan',
                        'option_c' => 'Individu',
                        'option_d' => 'Bioma',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Di dalam ekosistem, organisme yang mampu menghasilkan makanannya sendiri melalui fotosintesis berperan sebagai…',
                        'option_a' => 'Produsen',
                        'option_b' => 'Konsumen tingkat I',
                        'option_c' => 'Dekomposer',
                        'option_d' => 'Parasit',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Pada perbesaran okuler 10× dan objektif 40×, perbesaran total mikroskop adalah…',
                        'option_a' => '50×',
                        'option_b' => '100×',
                        'option_c' => '400×',
                        'option_d' => '4000×',
                        'correct_answer' => 'c',
                    ],
                    [
                        'question' => 'Fase mitosis ketika kromosom berjajar di bidang ekuator adalah…',
                        'option_a' => 'Profase',
                        'option_b' => 'Metafase',
                        'option_c' => 'Anafase',
                        'option_d' => 'Telofase',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Persilangan Aa × Aa menghasilkan rasio fenotipe dominan terhadap resesif sebesar…',
                        'option_a' => '1 : 1',
                        'option_b' => '3 : 1',
                        'option_c' => '2 : 1',
                        'option_d' => '4 : 0',
                        'correct_answer' => 'b',
                    ],
                    [
                        'question' => 'Pertukaran gas O₂ dan CO₂ dalam paru-paru berlangsung di…',
                        'option_a' => 'Alveolus',
                        'option_b' => 'Kerongkongan',
                        'option_c' => 'Lambung',
                        'option_d' => 'Vena kava',
                        'correct_answer' => 'a',
                    ],
                    [
                        'question' => 'Jamur dan bakteri pengurai sisa makhluk hidup di ekosistem berperan sebagai…',
                        'option_a' => 'Produsen',
                        'option_b' => 'Dekomposer',
                        'option_c' => 'Konsumen puncak',
                        'option_d' => 'Abiotik',
                        'correct_answer' => 'b',
                    ],
                ],
            ],
        ];

        foreach ($catalog as $entry) {
            $laboratoryId = $labs[$entry['lab_slug']] ?? null;
            if (! $laboratoryId) {
                continue;
            }

            $quiz = Quiz::query()->firstOrCreate(
                [
                    'laboratory_id' => $laboratoryId,
                    'title' => $entry['title'],
                ],
                [
                    'description' => $entry['description'],
                ]
            );

            foreach ($entry['questions'] as $questionData) {
                $quiz->questions()->firstOrCreate(
                    ['question' => $questionData['question']],
                    [
                        'option_a' => $questionData['option_a'],
                        'option_b' => $questionData['option_b'],
                        'option_c' => $questionData['option_c'],
                        'option_d' => $questionData['option_d'],
                        'correct_answer' => $questionData['correct_answer'],
                    ]
                );
            }
        }
    }
}
