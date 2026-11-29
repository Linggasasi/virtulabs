<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class MaterialQuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(LaboratorySeeder::class);

        $labs = Laboratory::query()->pluck('id', 'slug');

        $catalog = [
            // BIOLOGI (8)
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Struktur & Organel Sel Makhluk Hidup',
                'description' => 'Evaluasi pemahaman tentang membran sel, sitoplasma, nukleus, serta perbedaan sel tumbuhan dan sel hewan.',
                'questions' => [
                    ['Organel yang hanya dimiliki sel tumbuhan untuk melakukan fotosintesis adalah…', 'Mitokondria', 'Kloroplas', 'Ribosom', 'Lisosom', 'b'],
                    ['Bagian sel yang berfungsi mengatur seluruh aktivitas sel dan menyimpan materi genetik (DNA) adalah…', 'Nukleus', 'Vakuola', 'Dinding sel', 'Badan Golgi', 'a'],
                    ['Penyebab bentuk sel tumbuhan lebih kaku dibandingkan sel hewan adalah keberadaan…', 'Sentriol', 'Dinding sel dari selulosa', 'Lisosom', 'Membran plasma', 'b'],
                    ['Organel yang berperan sebagai tempat respirasi seluler untuk menghasilkan energi ATP adalah…', 'Mitokondria', 'Ribosom', 'Lisosom', 'Vakuola', 'a'],
                    ['Sintesis protein di dalam sel berlangsung pada organel kecil yang disebut…', 'Badan Golgi', 'Ribosom', 'Sentriol', 'Peroksisom', 'b'],
                    ['Organel yang berfungsi mencerna zat sisa atau organel yang rusak pada sel hewan adalah…', 'Kloroplas', 'Dinding sel', 'Lisosom', 'Vakuola kontraktil', 'c'],
                    ['Sifat membran sel yang hanya mengizinkan zat-zat tertentu melewatinya disebut…', 'Impermeabel', 'Selektif permeabel', 'Rigid sempurna', 'Isotonik mutlak', 'b'],
                    ['Organel pada sel hewan yang berperan membentuk benang spindel saat pembelahan sel adalah…', 'Sentriol', 'Kloroplas', 'Amiloplas', 'Dinding sel', 'a'],
                    ['Cairan koloid di dalam sel tempat organel-organel melayang dan berlangsungnya reaksi metabolisme adalah…', 'Nukleoplasma', 'Sitoplasma', 'Vakuola', 'Kromatin', 'b'],
                    ['Sel tumbuhan dewasa memiliki satu vakuola sentral berukuran besar yang berfungsi untuk…', 'Menyimpan air, cadangan makanan, dan menjaga turgiditas sel', 'Menghasilkan energi cahaya', 'Membuat dinding sel menjadi cair', 'Membentuk sentriol baru', 'a'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Mikroskop & Teknik Pewarnaan Preparat',
                'description' => 'Uji pemahaman cara menghitung perbesaran total mikroskop cahaya dan fungsi pewarnaan preparat.',
                'questions' => [
                    ['Jika lensa okuler 10× dan lensa objektif 40× digunakan bersamaan, perbesaran total bayangan adalah…', '40×', '50×', '400×', '4000×', 'c'],
                    ['Pewarna yang sering digunakan untuk memperjelas inti sel (nukleus) pada sel epitel pipi adalah…', 'Metilen biru', 'Alkohol 70%', 'Aquades', 'Natrium klorida', 'a'],
                    ['Fungsi utama sekrup mikrometer pada mikroskop cahaya adalah…', 'Mengatur intensitas cahaya lampu', 'Mempertajam fokus bayangan secara halus', 'Memutar meja preparat ke samping', 'Mengganti sumber tegangan listrik', 'b'],
                    ['Lensa yang letaknya paling dekat dengan mata pengamat saat menggunakan mikroskop disebut…', 'Lensa objektif', 'Lensa okuler', 'Kondensor', 'Diafragma', 'b'],
                    ['Bagian mikroskop tempat meletakkan kaca objek (preparat) disebut…', 'Revolver', 'Meja preparat', 'Lengan mikroskop', 'Kaki mikroskop', 'b'],
                    ['Jika menggunakan lensa okuler 10× dan lensa objektif 10×, perbesaran totalnya adalah…', '20×', '100×', '200×', '1000×', 'b'],
                    ['Tujuan pemberian larutan iodin/Lugol pada preparat irisan umbi kentang adalah untuk mewarnai…', 'Butir amilum menjadi biru kehitaman', 'Membran plasma menjadi merah', 'Sentriol menjadi hijau', 'Mitokondria menjadi kuning', 'a'],
                    ['Bagian berputar tempat dipasangnya beberapa lensa objektif dengan perbesaran berbeda adalah…', 'Diafragma', 'Revolver', 'Makrometer', 'Tabung okuler', 'b'],
                    ['Untuk mengatur banyak sedikitnya cahaya yang masuk ke preparat dari bawah meja benda digunakan…', 'Diafragma', 'Kaca penutup', 'Sekrup makrometer', 'Lensa okuler', 'a'],
                    ['Saat memulai pengamatan preparat di mikroskop, sebaiknya diawali dengan perbesaran…', 'Paling besar (400×)', 'Paling kecil (40×) agar bidang pandang luas', 'Tanpa lensa objektif', 'Langsung dengan minyak imersi', 'b'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Transpor Membran: Difusi, Osmosis & Transpor Aktif',
                'description' => 'Evaluasi konsep perpindahan air melalui membran semipermeabel dan dampaknya bagi sel.',
                'questions' => [
                    ['Perpindahan molekul air melalui membran semipermeabel dari larutan encer ke larutan pekat disebut…', 'Difusi sederhana', 'Osmosis', 'Endositosis', 'Fagositosis', 'b'],
                    ['Jika sel tumbuhan dimasukkan ke dalam larutan hipertonik (pekat), peristiwa yang terjadi adalah…', 'Lisis', 'Turgid', 'Plasmolisis', 'Krenasi', 'c'],
                    ['Mekanisme transpor zat yang melawan gradien konsentrasi dan memerlukan energi ATP disebut…', 'Transpor aktif', 'Osmosis pasif', 'Difusi terfasilitasi', 'Plasmolisis', 'a'],
                    ['Sel darah merah (sel hewan) yang direndam dalam air murni (hipotonik) dapat mengalami…', 'Plasmolisis', 'Krenasi', 'Lisis (pecah)', 'Turgid tanpa batas', 'c'],
                    ['Proses mengkerutnya sel hewan akibat berada di lingkungan hipertonik disebut…', 'Krenasi', 'Turgid', 'Endositosis', 'Pinotosis', 'a'],
                    ['Pertukaran gas O₂ dan CO₂ di alveolus paru-paru berlangsung secara pasif melalui mekanisme…', 'Pompa ion Na⁺/K⁺', 'Difusi sederhana', 'Fagositosis', 'Eksositosis', 'b'],
                    ['Larutan yang memiliki konsentrasi zat terlarut sama dengan cairan di dalam sel disebut larutan…', 'Hipotonik', 'Hipertonik', 'Isotonik', 'Pekat', 'c'],
                    ['Pemasukan partikel padat berukuran besar oleh sel (misalnya sel darah putih menelan bakteri) disebut…', 'Fagositosis', 'Osmosis', 'Difusi', 'Plasmolisis', 'a'],
                    ['Mengapa sel tumbuhan tidak pecah ketika berada dalam larutan hipotonik?', 'Karena tidak memiliki membran sel', 'Karena ditahan oleh dinding sel yang kaku', 'Karena air tidak bisa masuk ke sel tumbuhan', 'Karena memiliki sentriol', 'b'],
                    ['Contoh transpor aktif pada membran sel saraf dan otot adalah…', 'Difusi oksigen', 'Osmosis air', 'Pompa ion Na⁺/K⁺', 'Penguapan air', 'c'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Jaringan Tumbuhan & Proses Fotosintesis',
                'description' => 'Uji pemahaman tentang xilem–floem, stomata, reaksi terang, dan siklus Calvin.',
                'questions' => [
                    ['Jaringan pengangkut pada tumbuhan yang bertugas mengedarkan hasil fotosintesis dari daun ke seluruh tubuh adalah…', 'Xilem', 'Floem', 'Epidermis', 'Meristem', 'b'],
                    ['Gas yang dilepaskan sebagai hasil sampingan reaksi terang fotosintesis di tilakoid adalah…', 'Karbon dioksida (CO₂)', 'Nitrogen (N₂)', 'Oksigen (O₂)', 'Metana (CH₄)', 'c'],
                    ['Faktor warna cahaya yang paling sedikit diserap oleh klorofil daun sehingga laju fotosintesis rendah adalah cahaya…', 'Merah', 'Biru', 'Putih', 'Hijau', 'd'],
                    ['Jaringan pengangkut yang membawa air dan mineral dari akar menuju daun adalah…', 'Floem', 'Xilem', 'Korteks', 'Endodermis', 'b'],
                    ['Celah kecil pada epidermis daun yang berfungsi sebagai tempat keluar-masuknya gas CO₂ dan O₂ adalah…', 'Lentisel', 'Stomata', 'Kutikula', 'Trikomata', 'b'],
                    ['Reaksi gelap (Siklus Calvin) pada fotosintesis berlangsung di bagian kloroplas yang disebut…', 'Tilakoid', 'Stroma', 'Membran luar', 'Krista', 'b'],
                    ['Jaringan tumbuhan yang sel-selnya aktif membelah di ujung akar dan ujung batang adalah jaringan…', 'Meristem', 'Sklerenkim', 'Epidermis', 'Kolenkim', 'a'],
                    ['Sumber atom oksigen (O₂) yang dilepaskan saat fotosintesis berasal dari pemecahan molekul…', 'Glukosa', 'Air (H₂O) melalui fotolisis', 'Karbon dioksida', 'ATP', 'b'],
                    ['Zat makanan utama yang dihasilkan pada akhir Siklus Calvin adalah…', 'Asam amino', 'Glukosa (C₆H₁₂O₆)', 'Asam lemak', 'Urea', 'b'],
                    ['Penambahan NaHCO₃ ke dalam air pada percobaan Ingenhousz (Elodea) bertujuan untuk meningkatkan ketersediaan…', 'Oksigen terlarut', 'Karbon dioksida (CO₂)', 'Nitrogen', 'Suhu air', 'b'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Sistem Pencernaan Manusia & Enzim Pencernaan',
                'description' => 'Evaluasi fungsi enzim amilase, pepsin, lipase, dan pengaruh suhu serta pH terhadap kerja enzim.',
                'questions' => [
                    ['Enzim pepsin di lambung bekerja optimal pada kondisi pH asam untuk memecah protein menjadi…', 'Glukosa', 'Pepton', 'Asam lemak', 'Gliserol', 'b'],
                    ['Enzim di rongga mulut yang mengubah amilum menjadi maltosa adalah…', 'Amilase (ptialin)', 'Lipase', 'Tripsin', 'Renin', 'a'],
                    ['Pemanasan enzim pada suhu sangat tinggi (≥ 55 °C) menyebabkan enzim tidak aktif karena mengalami…', 'Kristalisasi', 'Denaturasi', 'Osmosis', 'Fermentasi', 'b'],
                    ['Cairan empedu yang dihasilkan oleh hati berfungsi untuk…', 'Mengubah protein menjadi asam amino', 'Mengemulsikan lemak agar mudah dicerna lipase', 'Menghasilkan asam klorida', 'Menyerap vitamin C secara langsung', 'b'],
                    ['Penyerapan sari-sari makanan ke dalam pembuluh darah paling banyak terjadi di…', 'Kerongkongan', 'Lambung', 'Usus halus (ileum)', 'Usus besar', 'c'],
                    ['Enzim lipase dari pankreas berfungsi memecah lemak menjadi…', 'Asam lemak dan gliserol', 'Maltosa dan glukosa', 'Pepton dan asam amino', 'Vitamin dan mineral', 'a'],
                    ['Fungsi asam klorida (HCl) pada lambung selain membunuh kuman adalah…', 'Mengaktifkan pepsinogen menjadi pepsin', 'Mencerna selulosa', 'Menetralkan empedu', 'Menghasilkan amilum', 'a'],
                    ['Suhu tubuh normal manusia tempat enzim pencernaan bekerja paling optimal adalah sekitar…', '15 °C', '25 °C', '37 °C', '65 °C', 'c'],
                    ['Fungsi utama usus besar dalam sistem pencernaan manusia adalah…', 'Menghasilkan enzim amilase', 'Penyerapan kembali air dan pembusukan sisa makanan', 'Mengemulsikan lemak', 'Memecah protein', 'b'],
                    ['Gerakan meremas dan mendorong makanan di sepanjang kerongkongan menuju lambung disebut gerak…', 'Refleks', 'Peristaltik', 'Taksis', 'Nasti', 'b'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Sistem Peredaran Darah & Respirasi Manusia',
                'description' => 'Uji pemahaman aliran darah jantung, komponen darah, dan pertukaran gas di alveolus.',
                'questions' => [
                    ['Urutan aliran peredaran darah kecil yang benar adalah…', 'Bilik kiri → Aorta → Seluruh tubuh → Serambi kanan', 'Bilik kanan → Arteri pulmonalis → Paru-paru → Serambi kiri', 'Serambi kiri → Vena kava → Paru-paru → Bilik kanan', 'Bilik kanan → Aorta → Paru-paru → Serambi kanan', 'b'],
                    ['Pertukaran gas oksigen (O₂) dan karbon dioksida (CO₂) di paru-paru terjadi di bagian…', 'Trakea', 'Bronkus', 'Alveolus', 'Laring', 'c'],
                    ['Saat seseorang berolahraga berat, detak jantung (BPM) meningkat untuk…', 'Mengurangi aliran darah ke otot', 'Memenuhi kebutuhan O₂ dan energi sel lebih cepat', 'Menghentikan produksi ATP', 'Menurunkan suhu tubuh secara drastis', 'b'],
                    ['Protein pengikat oksigen yang terdapat di dalam sel darah merah (eritrosit) adalah…', 'Fibrinogen', 'Hemoglobin', 'Albumin', 'Globulin', 'b'],
                    ['Ruang jantung yang memiliki dinding otot paling tebal karena memompa darah ke seluruh tubuh adalah…', 'Serambi kanan', 'Serambi kiri', 'Bilik kanan', 'Bilik kiri', 'd'],
                    ['Komponen darah yang berperan utama dalam proses pembekuan darah saat terjadi luka adalah…', 'Eritrosit', 'Leukosit', 'Trombosit', 'Plasma air', 'c'],
                    ['Sel darah putih (leukosit) berfungsi utama dalam sistem tubuh sebagai…', 'Pengangkut CO₂', 'Pertahanan tubuh melawan infeksi patogen', 'Pembeku darah', 'Penghasil hormon insulin', 'b'],
                    ['Pembuluh darah yang mengalirkan darah keluar dari jantung menuju organ tubuh disebut…', 'Vena', 'Arteri', 'Kapiler limfa', 'Bronkiolus', 'b'],
                    ['Otot utama yang berkontraksi dan mendatar saat inspirasi (menarik napas) adalah…', 'Diafragma', 'Otot bisep', 'Otot jantung', 'Otot polos usus', 'a'],
                    ['Volume darah yang dipompa oleh jantung setiap menit disebut…', 'Tekanan sistol', 'Curah jantung (Cardiac Output)', 'Kapasitas vital', 'Volume tidal', 'b'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Pembelahan Sel: Mitosis & Meiosis',
                'description' => 'Evaluasi urutan fase pembelahan sel dan perbedaan mitosis dengan meiosis.',
                'questions' => [
                    ['Fase mitosis ketika seluruh kromosom berjajar rapi di bidang ekuator sel adalah…', 'Profase', 'Metafase', 'Anafase', 'Telofase', 'b'],
                    ['Pada fase Anafase, peristiwa utama yang terjadi adalah…', 'Kromatid saudara berpisah menuju kutub berlawanan', 'Membran inti terbentuk kembali', 'DNA baru mulai mengganda', 'Sel membengkak akibat osmosis', 'a'],
                    ['Pembelahan sel yang menghasilkan 4 sel anakan haploid (n) untuk pembentukan gamet adalah…', 'Mitosis', 'Meiosis', 'Amitosis', 'Sitokinesis', 'b'],
                    ['Urutan tahapan pembelahan mitosis yang benar adalah…', 'Profase → Anafase → Metafase → Telofase', 'Profase → Metafase → Anafase → Telofase', 'Metafase → Profase → Telofase → Anafase', 'Telofase → Anafase → Metafase → Profase', 'b'],
                    ['Jumlah sel anakan yang dihasilkan oleh satu kali pembelahan mitosis adalah…', '2 sel diploid (2n) identik', '4 sel haploid (n)', '1 sel raksasa', '8 sel identik', 'a'],
                    ['Fase ketika benang-benang kromatin memendek dan menebal menjadi kromosom serta nukleolus menghilang adalah…', 'Profase', 'Metafase', 'Anafase', 'Telofase', 'a'],
                    ['Proses pembagian sitoplasma hingga terbentuk dua sel anakan terpisah pada akhir telofase disebut…', 'Kariokinesis', 'Sitokinesis', 'Interfase', 'Replikasi', 'b'],
                    ['Peristiwa pindah silang (crossing over) yang menghasilkan variasi genetik terjadi pada…', 'Mitosis Profase', 'Meiosis I (Profase I)', 'Sitokinesis', 'Anafase II', 'b'],
                    ['Jika sel induk tubuh memiliki 46 kromosom (2n), maka sel anakan hasil mitosis memiliki…', '23 kromosom', '46 kromosom', '92 kromosom', '12 kromosom', 'b'],
                    ['Tujuan utama pembelahan mitosis pada organisme multiseluler adalah…', 'Membentuk sel sperma dan ovum', 'Pertumbuhan, perbaikan jaringan rusak, dan regenerasi', 'Mengurangi jumlah kromosom menjadi setengahnya', 'Menghasilkan energi ATP', 'b'],
                ],
            ],
            [
                'lab_slug' => 'biologi',
                'title' => 'Kuis: Genetika Dasar, Hukum Mendel & Ekosistem',
                'description' => 'Uji pemahaman persilangan monohibrid Hukum I Mendel serta peran produsen–konsumen.',
                'questions' => [
                    ['Persilangan monohibrid antara dua induk heterozigot (Aa × Aa) dengan dominansi penuh menghasilkan rasio fenotipe…', '1 : 1', '2 : 1', '3 : 1', '9 : 3 : 3 : 1', 'c'],
                    ['Jika induk homozigot dominan (AA) disilangkan dengan homozigot resesif (aa), maka seluruh keturunan F₁ bergenotipe…', 'AA semua', 'aa semua', 'Aa semua', '50% AA dan 50% aa', 'c'],
                    ['Dalam ekosistem, tumbuhan hijau berperan sebagai produsen karena mampu…', 'Menguraikan sisa makhluk hidup', 'Mengubah energi cahaya menjadi energi kimia', 'Memakan konsumen primer', 'Menghasilkan enzim pepsin', 'b'],
                    ['Rasio genotipe hasil persilangan monohibrid Aa × Aa adalah…', '1 AA : 2 Aa : 1 aa', '3 AA : 1 aa', '2 AA : 2 aa', '1 AA : 1 Aa : 2 aa', 'a'],
                    ['Jika individu Aa disilangkan dengan individu aa (test cross), persentase keturunan yang berfenotipe resesif (aa) adalah…', '0%', '25%', '50%', '100%', 'c'],
                    ['Sifat yang tampak dan dapat diamati secara fisik dari suatu organisme (seperti warna bunga) disebut…', 'Genotipe', 'Fenotipe', 'Alel', 'Kromosom', 'b'],
                    ['Pasangan gen alternatif pada lokus yang sama dari kromosom homolog disebut…', 'Alel', 'Kodon', 'Sentromer', 'Ribosom', 'a'],
                    ['Hukum I Mendel (Hukum Segregasi) menyatakan bahwa…', 'Pasangan alel berpisah secara bebas saat pembentukan gamet', 'Semua sifat selalu resesif', 'DNA tidak pernah diturunkan', 'Keturunan selalu identik mutlak dengan induk jantan', 'a'],
                    ['Dalam rantai makanan ekosistem, bakteri dan jamur berperan sebagai…', 'Produsen', 'Konsumen puncak', 'Dekomposer (pengurai)', 'Herbivora', 'c'],
                    ['Yang termasuk komponen abiotik dalam suatu ekosistem adalah…', 'Tumbuhan dan hewan', 'Cahaya matahari, suhu, air, dan pH tanah', 'Jamur dan bakteri', 'Fitoplankton dan zooplankton', 'b'],
                ],
            ],

            // FISIKA (8)
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Besaran, Satuan & Pengukuran Presisi',
                'description' => 'Uji pemahaman besaran pokok SI, besaran turunan, dan ketelitian alat ukur.',
                'questions' => [
                    ['Berikut ini yang termasuk kelompok besaran pokok Sistem Internasional (SI) adalah…', 'Kecepatan, massa, dan gaya', 'Panjang, massa, dan waktu', 'Luas, volume, dan energi', 'Tegangan, daya, dan hambatan', 'b'],
                    ['Alat ukur panjang yang memiliki ketelitian paling tinggi hingga 0,01 mm adalah…', 'Mistar', 'Jangka sorong', 'Mikrometer sekrup', 'Meteran gulung', 'c'],
                    ['Satuan SI untuk gaya yang diturunkan dari kg·m/s² adalah…', 'Joule (J)', 'Watt (W)', 'Newton (N)', 'Pascal (Pa)', 'c'],
                    ['Satuan Sistem Internasional (SI) untuk besaran suhu adalah…', 'Celcius (°C)', 'Fahrenheit (°F)', 'Kelvin (K)', 'Reamur (°R)', 'c'],
                    ['Ketelitian jangka sorong standar yang sering digunakan di laboratorium sekolah adalah…', '1 cm', '1 mm', '0,1 mm', '0,001 mm', 'c'],
                    ['Besaran yang mempunyai nilai sekaligus arah disebut besaran…', 'Skalar', 'Vektor', 'Pokok', 'Dimensi', 'b'],
                    ['Dimensi dari besaran kecepatan (m/s) adalah…', '[L][T]⁻¹', '[M][L][T]⁻²', '[L]²', '[M][T]⁻¹', 'a'],
                    ['Hasil pengukuran panjang 0,0450 m memiliki jumlah angka penting sebanyak…', '2 angka penting', '3 angka penting', '4 angka penting', '5 angka penting', 'b'],
                    ['Satuan SI untuk kuat arus listrik adalah…', 'Volt (V)', 'Ohm (Ω)', 'Ampere (A)', 'Coulomb (C)', 'c'],
                    ['Yang termasuk besaran turunan berikut ini adalah…', 'Massa dan waktu', 'Volume, percepatan, dan usaha', 'Panjang dan jumlah zat', 'Intensitas cahaya dan suhu', 'b'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Kinematika Gerak Parabola',
                'description' => 'Evaluasi gerak peluru, sudut elevasi optimum, dan pengaruh gravitasi.',
                'questions' => [
                    ['Pada ketinggian awal dan akhir yang sama, sudut elevasi yang menghasilkan jangkauan horizontal terjauh adalah…', '30°', '45°', '60°', '75°', 'b'],
                    ['Jika proyektil diluncurkan di Bulan (g = 1,62 m/s²) dengan kecepatan sama seperti di Bumi, jangkauannya akan…', 'Lebih pendek', 'Lebih jauh', 'Sama persis', 'Langsung nol', 'b'],
                    ['Pada gerak parabola ideal, komponen kecepatan arah horizontal (vx) bersifat…', 'Tetap (konstan)', 'Selalu nol', 'Bertambah tiap detik', 'Berubah menjadi negatif', 'a'],
                    ['Pasangan sudut elevasi yang menghasilkan jarak tembak horizontal sama (dengan kecepatan awal sama) adalah…', '15° dan 45°', '30° dan 60°', '20° dan 50°', '45° dan 80°', 'b'],
                    ['Di titik puncak lintasan gerak parabola, nilai kecepatan vertikal (vy) adalah…', 'Maksimum', 'Sama dengan v₀', 'Nol (0 m/s)', 'Negatif tak hingga', 'c'],
                    ['Bentuk lintasan proyektil jika hambatan udara diabaikan adalah…', 'Garis lurus', 'Lingkaran', 'Parabola simetris', 'Spiral', 'c'],
                    ['Komponen kecepatan awal pada sumbu vertikal dirumuskan dengan…', 'v₀ cos θ', 'v₀ sin θ', 'v₀ tan θ', '½ g t²', 'b'],
                    ['Jika kecepatan awal diperbesar 2 kali lipat, tinggi maksimum yang dicapai proyektil menjadi…', '2 kali lipat', '4 kali lipat', 'Setengahnya', 'Tetap sama', 'b'],
                    ['Percepatan yang bekerja pada benda selama berada di udara dalam model gerak parabola ideal adalah…', 'Percepatan gravitasi ke arah bawah', 'Percepatan horizontal ke depan', 'Nol di seluruh lintasan', 'Bertambah seiring ketinggian', 'a'],
                    ['Waktu yang dibutuhkan proyektil untuk mencapai titik tertinggi adalah…', 'Sama dengan waktu total di udara', 'Setengah dari waktu total di udara', 'Seperempat dari waktu total', 'Dua kali waktu total', 'b'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Hukum Newton tentang Gerak & Gaya Gesek',
                'description' => 'Uji pemahaman Hukum I, II, III Newton dan pengaruh koefisien gesek terhadap percepatan.',
                'questions' => [
                    ['Sebuah balok bermassa 4 kg didorong dengan resultan gaya 20 N. Percepatan balok menurut Hukum II Newton adalah…', '4 m/s²', '5 m/s²', '16 m/s²', '80 m/s²', 'b'],
                    ['Jika gaya dorong lebih kecil daripada gaya gesek statis maksimum permukaan, kondisi balok adalah…', 'Bergerak dipercepat', 'Tetap diam', 'Bergerak melingkar', 'Terbang ke atas', 'b'],
                    ['Permukaan lintasan yang memiliki koefisien gesek (μ) paling kecil sehingga balok paling mudah meluncur adalah…', 'Karet kasar', 'Kayu kering', 'Es licin', 'Aspal berbatu', 'c'],
                    ['Sifat benda yang cenderung mempertahankan keadaan diam atau gerak lurus beraturannya disebut…', 'Inersia (kelembaman)', 'Elastisitas', 'Gravitasi', 'Momentum sudut', 'a'],
                    ['Bunyi Hukum III Newton menjelaskan bahwa setiap gaya aksi selalu menimbulkan gaya reaksi yang…', 'Sama besar dan searah', 'Sama besar dan berlawanan arah', 'Lebih kecil dan searah', 'Selalu bernilai nol', 'b'],
                    ['Arah gaya gesek yang bekerja pada benda yang sedang meluncur ke kanan adalah…', 'Ke kanan', 'Ke kiri (berlawanan arah gerak)', 'Ke atas', 'Tegak lurus lintasan', 'b'],
                    ['Jika massa benda diperbesar menjadi 2 kali lipat pada resultan gaya tetap, percepatan benda menjadi…', '2 kali lebih besar', 'Setengah kali semula', '4 kali lebih besar', 'Tetap sama', 'b'],
                    ['Gaya normal (N) pada balok bermassa 5 kg di bidang datar (g = 10 m/s²) adalah…', '5 N', '15 N', '50 N', '500 N', 'c'],
                    ['Jika koefisien gesek kinetis μk = 0,2 dan gaya normal N = 50 N, besar gaya gesek kinetisnya adalah…', '5 N', '10 N', '25 N', '100 N', 'b'],
                    ['Contoh penerapan Hukum I Newton dalam kehidupan sehari-hari adalah…', 'Tubuh terdorong ke depan saat bus direm mendadak', 'Roket meluncur ke angkasa', 'Buah apel jatuh ke tanah', 'Bola memantul di dinding', 'a'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Usaha, Energi Kinetik & Kekekalan Energi Mekanik',
                'description' => 'Evaluasi perhitungan energi kinetik, energi potensial, dan kekekalan energi mekanik.',
                'questions' => [
                    ['Jika kecepatan awal suatu benda diperbesar menjadi 2 kali lipat, energi kinetiknya menjadi…', '2 kali lipat', '3 kali lipat', '4 kali lipat', 'Setengahnya', 'c'],
                    ['Pada titik puncak lintasan gerak vertikal/parabola, energi yang bernilai maksimum adalah…', 'Energi potensial gravitasi', 'Energi bunyi', 'Energi kimia', 'Gaya gesek', 'a'],
                    ['Rumus untuk menghitung usaha (W) oleh gaya F yang searah dengan perpindahan s adalah…', 'W = F / s', 'W = F × s', 'W = m × g', 'W = ½ m × v²', 'b'],
                    ['Satuan Sistem Internasional (SI) untuk usaha dan energi adalah…', 'Newton (N)', 'Watt (W)', 'Joule (J)', 'Hertz (Hz)', 'c'],
                    ['Sebuah benda bermassa 2 kg berada pada ketinggian 5 m (g = 10 m/s²). Energi potensial gravitasinya adalah…', '10 J', '50 J', '100 J', '200 J', 'c'],
                    ['Jika gaya 30 N mendorong benda sejauh 4 m searah gaya, besar usaha yang dilakukan adalah…', '7,5 J', '34 J', '120 J', '360 J', 'c'],
                    ['Benda bermassa 2 kg bergerak dengan kecepatan 3 m/s. Energi kinetiknya adalah…', '3 J', '6 J', '9 J', '18 J', 'c'],
                    ['Menurut Hukum Kekekalan Energi Mekanik (tanpa gesekan), jumlah energi kinetik dan energi potensial adalah…', 'Selalu berkurang', 'Selalu tetap (konstan)', 'Selalu nol', 'Bertambah terus', 'b'],
                    ['Laju perubahan energi atau besar usaha yang dilakukan tiap satuan waktu disebut…', 'Impuls', 'Daya (Power)', 'Momentum', 'Tekanan', 'b'],
                    ['Jika seseorang mendorong tembok yang kokoh hingga berkeringat namun tembok tidak bergeser sedikit pun, maka usahanya dalam fisika adalah…', 'Maksimum', 'Nol (0 Joule)', 'Negatif', 'Sangat besar', 'b'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Suhu, Kalor & Perpindahan Panas',
                'description' => 'Uji pemahaman kalor jenis, rumus Q = m·c·ΔT, dan cara perpindahan kalor.',
                'questions' => [
                    ['Zat cair yang kenaikan suhunya paling besar saat diberi kalor Q dan massa m yang sama adalah zat dengan…', 'Kalor jenis (c) paling kecil', 'Kalor jenis (c) paling besar', 'Massa jenis paling tinggi', 'Warna paling gelap', 'a'],
                    ['Perpindahan panas dari nyala api kompor ke seluruh air di dalam panci melalui aliran fluida disebut…', 'Konduksi', 'Konveksi', 'Radiasi', 'Refraksi', 'b'],
                    ['Persamaan kalor yang diperlukan untuk menaikkan suhu suatu zat tanpa mengubah wujudnya adalah…', 'Q = m × L', 'Q = m × c × ΔT', 'Q = V × I × t', 'Q = P / A', 'b'],
                    ['Perpindahan kalor dari matahari sampai ke bumi melalui ruang hampa terjadi secara…', 'Konduksi', 'Konveksi', 'Radiasi', 'Adveksi', 'c'],
                    ['Perpindahan panas melalui batang logam tanpa disertai perpindahan partikel logamnya disebut…', 'Konduksi', 'Konveksi', 'Radiasi', 'Evaporasi', 'a'],
                    ['Suhu 27 °C jika dikonversi ke skala Kelvin (K) bernilai…', '246 K', '273 K', '300 K', '327 K', 'c'],
                    ['Asas Black menyatakan bahwa dalam sistem tertutup yang dicampur, kalor yang dilepas zat bersuhu tinggi sama dengan…', 'Kalor yang hilang ke udara', 'Kalor yang diterima zat bersuhu rendah', 'Setengah energi potensial', 'Nol', 'b'],
                    ['Kalor yang diperlukan untuk mengubah wujud zat (misalnya es mencair menjadi air) pada suhu tetap disebut…', 'Kalor jenis', 'Kalor laten', 'Kapasitas kalor', 'Suhu kritis', 'b'],
                    ['Angin darat dan angin laut di daerah pesisir pantai terjadi akibat perpindahan kalor secara…', 'Konduksi', 'Konveksi', 'Radiasi', 'Sublimasi', 'b'],
                    ['Jika 1 kg air (c = 4.200 J/kg°C) dipanaskan sehingga suhunya naik 10 °C, kalor yang diserap air adalah…', '420 J', '4.200 J', '42.000 J', '420.000 J', 'c'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Gelombang Mekanik, Bunyi & Cahaya (Optika)',
                'description' => 'Evaluasi hubungan cepat rambat gelombang, frekuensi, periode, dan pembiasan cahaya.',
                'questions' => [
                    ['Jika suatu gelombang memiliki frekuensi 2 Hz dan panjang gelombang 1,5 m, cepat rambatnya adalah…', '0,75 m/s', '1,5 m/s', '3,0 m/s', '3,5 m/s', 'c'],
                    ['Hubungan antara periode gelombang (T) dan frekuensi (f) adalah…', 'T = f²', 'T = 1 / f', 'T = λ × f', 'T = 2 × f', 'b'],
                    ['Pembelokan arah rambat cahaya saat melewati dua medium berbeda kerapatan optik (seperti lensa mikroskop) disebut…', 'Refleksi', 'Refraksi (pembiasan)', 'Interferensi', 'Polarisasi', 'b'],
                    ['Gelombang yang arah getarnya tegak lurus terhadap arah rambatnya (seperti gelombang tali dan cahaya) adalah…', 'Gelombang longitudinal', 'Gelombang transversal', 'Gelombang stasioner saja', 'Gelombang bunyi', 'b'],
                    ['Simpangan maksimum partikel gelombang dari posisi setimbangnya disebut…', 'Panjang gelombang', 'Frekuensi', 'Amplitudo', 'Periode', 'c'],
                    ['Gelombang bunyi tidak dapat merambat di ruang hampa karena bunyi termasuk gelombang…', 'Elektromagnetik', 'Mekanik yang membutuhkan medium', 'Transversal murni', 'Cahaya tampak', 'b'],
                    ['Tinggi rendahnya nada bunyi yang terdengar ditentukan oleh besaran…', 'Amplitudo', 'Frekuensi', 'Cepat rambat', 'Fase awal', 'b'],
                    ['Kuat lemahnya bunyi yang terdengar dipengaruhi terutama oleh…', 'Amplitudo gelombang', 'Panjang gelombang', 'Warna sumber bunyi', 'Massa medium saja', 'a'],
                    ['Satuan SI untuk frekuensi gelombang adalah…', 'Joule (J)', 'Sekon (s)', 'Hertz (Hz)', 'Meter (m)', 'c'],
                    ['Cermin dan lensa pada mikroskop maupun teleskop bekerja memanfaatkan sifat cahaya berupa…', 'Pemantulan dan pembiasan', 'Difraksi elektron saja', 'Ionisasi gas', 'Konduksi termal', 'a'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Hukum Ohm & Rangkaian Seri–Paralel',
                'description' => 'Uji pemahaman perhitungan hambatan total, kuat arus, dan daya listrik DC.',
                'questions' => [
                    ['Dua resistor 100 Ω dan 200 Ω dirangkai secara seri. Hambatan totalnya adalah…', '66,7 Ω', '150 Ω', '300 Ω', '20.000 Ω', 'c'],
                    ['Dibandingkan rangkaian seri, arus total pada rangkaian paralel dengan sumber tegangan sama akan…', 'Lebih besar', 'Lebih kecil', 'Sama persis', 'Selalu nol', 'a'],
                    ['Pada tegangan 12 V dan hambatan total 6 Ω, kuat arus listrik yang mengalir adalah…', '0,5 A', '2 A', '6 A', '72 A', 'b'],
                    ['Dua resistor masing-masing 100 Ω dirangkai secara paralel. Hambatan penggantinya adalah…', '50 Ω', '100 Ω', '200 Ω', '10.000 Ω', 'a'],
                    ['Besaran yang bernilai sama di setiap komponen pada rangkaian seri adalah…', 'Tegangan listrik', 'Kuat arus listrik (I)', 'Hambatan masing-masing', 'Daya setiap lampu', 'b'],
                    ['Besaran yang bernilai sama di setiap cabang pada rangkaian paralel adalah…', 'Tegangan (beda potensial V)', 'Kuat arus cabang', 'Hambatan cabang', 'Panjang kabel', 'a'],
                    ['Rumus daya listrik (P) berdasarkan tegangan V dan arus I adalah…', 'P = V / I', 'P = V × I', 'P = I / V', 'P = R / V', 'b'],
                    ['Jika tegangan 10 V mengalirkan arus 2 A, maka daya listrik yang diserap rangkaian adalah…', '5 W', '8 W', '12 W', '20 W', 'd'],
                    ['Lampu-lampu di instalasi rumah umumnya dipasang secara paralel agar…', 'Jika satu lampu mati, lampu lain tetap menyala', 'Hambatan total menjadi sangat besar', 'Arus yang mengalir menjadi nol', 'Tegangan terbagi tidak rata', 'a'],
                    ['Alat ukur yang dipasang seri pada rangkaian untuk mengukur kuat arus listrik adalah…', 'Voltmeter', 'Amperemeter', 'Ohmmeter', 'Termometer', 'b'],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'title' => 'Kuis: Medan Magnet & Induksi Elektromagnetik',
                'description' => 'Evaluasi prinsip Hukum Faraday, gaya Lorentz, dan transformator.',
                'questions' => [
                    ['Alat yang bekerja mengubah energi mekanik (gerak) menjadi energi listrik berdasarkan induksi Faraday adalah…', 'Motor listrik', 'Generator', 'Resistor', 'Kapasitor', 'b'],
                    ['Transformator step-up berfungsi untuk…', 'Menaikkan tegangan listrik AC', 'Menurunkan kuat arus DC', 'Menyimpan muatan statis', 'Mengubah panas menjadi bunyi', 'a'],
                    ['Percobaan Oersted membuktikan bahwa di sekitar kawat berarus listrik timbul…', 'Medan gravitasi baru', 'Medan magnet', 'Reaksi nuklir', 'Gelombang bunyi', 'b'],
                    ['Gaya yang dialami kawat berarus listrik di dalam medan magnet disebut…', 'Gaya gesek', 'Gaya Lorentz', 'Gaya pegas', 'Gaya sentrifugal', 'b'],
                    ['Menurut Hukum Faraday, gaya gerak listrik (GGL) induksi timbul jika terjadi perubahan…', 'Massa magnet', 'Fluks magnetik yang menembus kumparan', 'Warna kawat penghantar', 'Suhu ruangan', 'b'],
                    ['Ciri utama transformator step-up adalah jumlah lilitan kumparan sekunder (Ns) dibandingkan lilitan primer (Np) adalah…', 'Lebih banyak (Ns > Np)', 'Lebih sedikit (Ns < Np)', 'Selalu sama (Ns = Np)', 'Nol', 'a'],
                    ['Alat yang bekerja mengubah energi listrik menjadi energi gerak (mekanik) dengan prinsip gaya Lorentz adalah…', 'Motor listrik', 'Transformator', 'Termometer', 'Dinamometer', 'a'],
                    ['Sifat interaksi dua kutub magnet yang senama (Utara dengan Utara) jika didekatkan adalah…', 'Tarik-menarik', 'Tolak-menolak', 'Tidak berinteraksi', 'Menghasilkan arus DC', 'b'],
                    ['Transformator hanya dapat bekerja pada sumber arus listrik berjenis…', 'Arus searah (DC) konstan', 'Arus bolak-balik (AC)', 'Listrik statis', 'Baterai kering tanpa sakelar', 'b'],
                    ['Cara memperbesar medan magnet pada elektromagnet (solenoida) adalah…', 'Mengurangi jumlah lilitan', 'Menambah jumlah lilitan dan kuat arus listrik', 'Memutus aliran arus', 'Mengganti inti besi dengan plastik', 'b'],
                ],
            ],

            // KIMIA (8)
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Struktur Atom, Konfigurasi Elektron & Tabel Periodik',
                'description' => 'Uji pemahaman partikel subatomik, nomor atom, elektron valensi, dan golongan unsur.',
                'questions' => [
                    ['Unsur Natrium (₁₁Na) memiliki konfigurasi elektron kulit K, L, M berturut-turut…', '2 · 8 · 1', '2 · 9', '2 · 4 · 5', '2 · 8 · 8', 'a'],
                    ['Partikel penyusun inti atom yang bermuatan listrik positif adalah…', 'Elektron', 'Proton', 'Neutron', 'Foton', 'b'],
                    ['Sifat kimia suatu unsur dan kemampuannya berikatan terutama ditentukan oleh…', 'Jumlah neutron', 'Elektron valensi (kulit terluar)', 'Massa jenis logam', 'Suhu ruangan', 'b'],
                    ['Partikel subatomik yang berada di dalam inti atom dan tidak bermuatan (netral) adalah…', 'Proton', 'Neutron', 'Elektron', 'Positron', 'b'],
                    ['Atom Karbon (₆C) dalam keadaan netral memiliki konfigurasi elektron…', '2 · 4', '2 · 6', '2 · 8', '1 · 5', 'a'],
                    ['Jumlah maksimum elektron yang dapat mengisi kulit pertama (kulit K) menurut model Bohr adalah…', '2 elektron', '8 elektron', '18 elektron', '32 elektron', 'a'],
                    ['Atom-atom dari unsur yang sama dengan nomor atom sama tetapi nomor massa berbeda disebut…', 'Isotop', 'Isobar', 'Isoton', 'Isomer', 'a'],
                    ['Unsur-unsur dalam satu golongan (kolom vertikal) pada Tabel Periodik memiliki kesamaan pada…', 'Jumlah kulit atom', 'Jumlah elektron valensi', 'Nomor massa', 'Jumlah neutron', 'b'],
                    ['Dari kiri ke kanan dalam satu periode pada Tabel Periodik, jari-jari atom cenderung…', 'Makin kecil', 'Makin besar', 'Tidak berubah', 'Tak terhingga', 'a'],
                    ['Unsur Oksigen (₈O) memiliki elektron valensi sebanyak…', '2', '4', '6', '8', 'c'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Ikatan Kimia: Ikatan Ion, Kovalen & Logam',
                'description' => 'Evaluasi perbedaan serah-terima elektron dan pemakaian bersama pasangan elektron.',
                'questions' => [
                    ['Ikatan yang terbentuk akibat serah-terima elektron antara logam (Na) dan non-logam (Cl) adalah ikatan…', 'Kovalen tunggal', 'Ion', 'Logam', 'Hidrogen', 'b'],
                    ['Molekul air (H₂O) dan karbon dioksida (CO₂) terbentuk melalui ikatan…', 'Ionik', 'Kovalen', 'Logam', 'Van der Waals', 'b'],
                    ['Atom Natrium (2·8·1) cenderung mencapai kestabilan oktet dengan cara…', 'Melepas 1 elektron membentuk Na⁺', 'Menarik 7 elektron', 'Membelah inti atom', 'Menyerap 2 proton', 'a'],
                    ['Atom Klorin (2·8·7) mencapai kestabilan oktet dengan cara…', 'Melepas 7 elektron', 'Menarik 1 elektron membentuk Cl⁻', 'Melepas proton', 'Menjadi gas mulia secara fisik', 'b'],
                    ['Kestabilan konfigurasi elektron dengan 8 elektron pada kulit terluar disebut aturan…', 'Duplet', 'Oktet', 'Hund', 'Pauli', 'b'],
                    ['Unsur Hidrogen (₁H) mencapai kestabilan seperti Helium (2 elektron terluar) mengikuti aturan…', 'Duplet', 'Oktet', 'Ionisasi', 'Sublimasi', 'a'],
                    ['Ikatan yang terbentuk oleh lautan elektron bebas di antara ion-ion positif logam menyebabkan logam bersifat…', 'Mudah hancur menjadi serbuk', 'Konduktor listrik dan panas yang baik', 'Tidak dapat ditempa', 'Larut sempurna dalam minyak', 'b'],
                    ['Molekul gas nitrogen (N₂) berikatan kovalen dengan menggunakan bersama sebanyak…', '1 pasang elektron', '2 pasang elektron', '3 pasang elektron (kovalen rangkap tiga)', '4 pasang elektron', 'c'],
                    ['Contoh senyawa yang berikatan ionik adalah…', 'CH₄ (metana)', 'NaCl (garam dapur)', 'H₂O (air)', 'CO₂ (karbon dioksida)', 'b'],
                    ['Atom Karbon (2·4) membutuhkan tambahan 4 elektron sehingga dapat membentuk ikatan kovalen sebanyak…', '1 tangan ikatan', '2 tangan ikatan', '4 tangan ikatan', '8 tangan ikatan', 'c'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Tata Nama Senyawa & Persamaan Reaksi Kimia',
                'description' => 'Uji pemahaman Hukum Kekekalan Massa Lavoisier dan penyetaraan reaksi kimia.',
                'questions' => [
                    ['Gas yang dihasilkan dari reaksi antara CH₃COOH(aq) dan NaHCO₃(s) adalah…', 'O₂(g)', 'H₂(g)', 'CO₂(g)', 'N₂(g)', 'c'],
                    ['Dalam menyetarakan persamaan reaksi kimia, bagian yang boleh diubah adalah…', 'Indeks rumus kimia senyawa', 'Koefisien reaksi di depan rumus kimia', 'Lambang unsur kimia', 'Wujud zat', 'b'],
                    ['Hukum Lavoisier menyatakan bahwa dalam sistem tertutup, massa zat sebelum dan sesudah reaksi adalah…', 'Selalu berkurang', 'Selalu bertambah', 'Sama (tetap)', 'Menjadi nol', 'c'],
                    ['Simbol wujud zat `(aq)` dalam persamaan reaksi kimia berarti zat tersebut dalam bentuk…', 'Padatan (solid)', 'Gas', 'Larutan berair (aqueous)', 'Cairan murni (liquid)', 'c'],
                    ['Nama kimia yang tepat untuk senyawa NaCl adalah…', 'Natrium karbonat', 'Natrium klorida', 'Natrium bikarbonat', 'Kalium klorida', 'b'],
                    ['Rumus kimia untuk natrium bikarbonat (soda kue) adalah…', 'NaOH', 'Na₂CO₃', 'NaHCO₃', 'NaCl', 'c'],
                    ['Pada reaksi pembakaran sempurna: 2 H₂(g) + O₂(g) → 2 H₂O(l), jumlah atom H di ruas kanan adalah…', '2 atom', '4 atom', '6 atom', '8 atom', 'b'],
                    ['Zat-zat yang berada di sebelah kiri tanda panah pada persamaan reaksi kimia disebut…', 'Produk', 'Reaktan (pereaksi)', 'Katalis', 'Endapan', 'b'],
                    ['Nama senyawa kovalen dengan rumus kimia CO₂ adalah…', 'Karbon monoksida', 'Karbon dioksida', 'Kalsium oksida', 'Klorin dioksida', 'b'],
                    ['Koefisien reaksi yang tepat untuk menyetarakan persamaan N₂ + H₂ → NH₃ berturut-turut adalah…', '1, 3, 2', '1, 2, 2', '2, 3, 2', '1, 1, 2', 'a'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Hukum Dasar Kimia & Stoikiometri (Konsep Mol)',
                'description' => 'Evaluasi konsep mol, massa molar (Mr), dan penentuan pereaksi pembatas.',
                'questions' => [
                    ['Jumlah mol (n) suatu zat dengan massa 8,4 gram dan massa molar (Mr) = 84 g/mol adalah…', '0,01 mol', '0,1 mol', '1,0 mol', '10 mol', 'b'],
                    ['Pereaksi yang habis terlebih dahulu sehingga membatasi jumlah produk yang terbentuk disebut…', 'Pereaksi berlebih', 'Pereaksi pembatas', 'Katalisator', 'Pelarut universal', 'b'],
                    ['Satu mol setiap zat mengandung partikel sebanyak Bilangan Avogadro, yaitu…', '6,02 × 10²³ partikel', '3,14 × 10⁸ partikel', '9,81 × 10² partikel', '1,60 × 10⁻¹⁹ partikel', 'a'],
                    ['Jika diketahui Ar H = 1 dan O = 16, maka massa molar (Mr) molekul air H₂O adalah…', '17 g/mol', '18 g/mol', '32 g/mol', '34 g/mol', 'b'],
                    ['Molaritas (M) suatu larutan didefinisikan sebagai…', 'Jumlah mol zat terlarut per liter larutan (n / V)', 'Massa pelarut dalam kilogram', 'Suhu larutan dalam Kelvin', 'Volume gas per detik', 'a'],
                    ['Jika 0,5 mol gas CO₂ diukur pada keadaan ruang (1 mol = 24 L), volume gas CO₂ yang dihasilkan adalah…', '6 liter', '12 liter', '24 liter', '48 liter', 'b'],
                    ['Hukum Perbandingan Tetap (Hukum Proust) menyatakan bahwa perbandingan massa unsur-unsur penyusun senyawa adalah…', 'Selalu berubah-ubah', 'Selalu tetap', 'Bergantung pada wadah', 'Selalu 1 : 1', 'b'],
                    ['Jika direaksikan 0,04 mol asam asetat dan 0,01 mol NaHCO₃ dengan perbandingan koefisien 1:1, maka pereaksi pembatasnya adalah…', 'Asam asetat', 'NaHCO₃', 'Gas CO₂', 'Air', 'b'],
                    ['Massa dari 2 mol gas oksigen O₂ (Mr = 32 g/mol) adalah…', '16 gram', '32 gram', '64 gram', '128 gram', 'c'],
                    ['Satuan jumlah zat standar internasional (SI) dalam ilmu kimia adalah…', 'Gram', 'Mol', 'Liter', 'Molar', 'b'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Reaksi Asam–Basa & Pembentukan Gas',
                'description' => 'Uji pemahaman reaksi asam asetat (cuka) dan natrium bikarbonat (soda kue).',
                'questions' => [
                    ['Senyawa aktif asam lemah yang terkandung dalam cuka dapur adalah…', 'Asam sulfat (H₂SO₄)', 'Asam asetat (CH₃COOH)', 'Natrium hidroksida (NaOH)', 'Amonia (NH₃)', 'b'],
                    ['Bukti visual paling jelas terjadinya reaksi kimia saat cuka dicampur soda kue adalah…', 'Terbentuknya gelembung gas CO₂', 'Larutan membeku menjadi es', 'Munculnya nyala api biru', 'Logam mengendap di dasar', 'a'],
                    ['Menurut teori Arrhenius, zat asam di dalam air akan melepaskan ion…', 'OH⁻', 'H⁺', 'Na⁺', 'Cl⁻', 'b'],
                    ['Menurut teori Arrhenius, zat basa di dalam air akan melepaskan ion…', 'H⁺', 'OH⁻', 'CO₃²⁻', 'CH₃COO⁻', 'b'],
                    ['Menurut teori Brønsted–Lowry, asam didefinisikan sebagai zat yang berperan sebagai…', 'Donor proton (pemberi H⁺)', 'Akseptor proton', 'Pelepas elektron', 'Pelarut netral', 'a'],
                    ['Produk reaksi antara cuka (CH₃COOH) dan soda kue (NaHCO₃) selain gas CO₂ dan air adalah…', 'Natrium klorida', 'Natrium asetat (CH₃COONa)', 'Natrium hidroksida', 'Asam sulfat', 'b'],
                    ['Reaksi antara larutan asam dan larutan basa yang menghasilkan garam dan air disebut reaksi…', 'Oksidasi', 'Netralisasi', 'Polimerisasi', 'Sublimasi', 'b'],
                    ['Jika volume cuka berlebih dan massa soda kue ditambah 2 kali lipat, jumlah gas CO₂ yang terbentuk akan…', 'Berkurang', 'Meningkat (hingga cuka habis)', 'Tetap nol', 'Berubah menjadi O₂', 'b'],
                    ['Sifat rasa dan kertas lakmus dari larutan asam adalah…', 'Pahit dan membirukan lakmus merah', 'Masam dan memerahkan lakmus biru', 'Manis dan tidak mengubah lakmus', 'Licin di kulit', 'b'],
                    ['Contoh basa kuat yang umum digunakan di laboratorium kimia adalah…', 'CH₃COOH', 'HCl', 'NaOH', 'NH₃', 'c'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Larutan Elektrolit, Skala pH & Titrasi',
                'description' => 'Evaluasi skala keasaman pH, indikator universal, dan prinsip titrasi asam–basa.',
                'questions' => [
                    ['Larutan dengan nilai pH = 2,0 bersifat…', 'Asam kuat', 'Netral', 'Basa lemah', 'Basa kuat', 'a'],
                    ['Saat larutan asam (pH < 7) ditetesi larutan basa NaOH sedikit demi sedikit, nilai pH larutan akan…', 'Turun mendekati 0', 'Naik menuju netral lalu basa', 'Tetap tidak berubah', 'Menjadi negatif', 'b'],
                    ['Larutan yang dapat menghantarkan arus listrik karena terionisasi menjadi ion-ion bebas disebut…', 'Larutan non-elektrolit', 'Larutan elektrolit', 'Suspensi kasar', 'Koloid padat', 'b'],
                    ['Nilai pH untuk air murni yang bersifat netral pada suhu 25 °C adalah…', '0', '5', '7', '14', 'c'],
                    ['Warna indikator universal pada larutan yang bersifat netral (pH = 7) adalah…', 'Merah tua', 'Hijau', 'Ungu pekat', 'Hitam', 'b'],
                    ['Alat kaca berskala dengan kran di bagian bawah untuk meneteskan larutan titran secara teliti adalah…', 'Pipet tetes', 'Buret', 'Labu takar', 'Corong pisah', 'b'],
                    ['Contoh larutan non-elektrolit yang tidak dapat menghantarkan arus listrik adalah…', 'Larutan HCl', 'Larutan NaCl', 'Larutan gula (sukrosa)', 'Larutan NaOH', 'c'],
                    ['Titik saat jumlah mol H⁺ dari asam tepat habis bereaksi dengan mol OH⁻ dari basa pada titrasi disebut…', 'Titik didih', 'Titik ekuivalen', 'Titik beku', 'Titik leleh', 'b'],
                    ['Larutan dengan nilai pH = 12,5 bersifat…', 'Asam kuat', 'Asam lemah', 'Netral', 'Basa kuat', 'd'],
                    ['Alat laboratorium digital yang digunakan untuk mengukur derajat keasaman larutan secara presisi adalah…', 'Kalorimeter', 'pH meter', 'Barometer', 'Amperemeter', 'b'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Laju Reaksi & Faktor yang Mempengaruhinya',
                'description' => 'Uji pemahaman teori tumbukan, konsentrasi, luas permukaan, suhu, dan katalis.',
                'questions' => [
                    ['Soda kue berbentuk serbuk halus bereaksi lebih cepat daripada bongkahan besar karena faktor…', 'Luas permukaan bidang sentuh lebih besar', 'Massa jenis lebih tinggi', 'Suhu ruangan menurun', 'Energi aktivasi meningkat', 'a'],
                    ['Fungsi katalis dalam suatu reaksi kimia adalah…', 'Menaikkan suhu hingga mendidih', 'Menurunkan energi aktivasi (Ea) reaksi', 'Menambah massa produk akhir', 'Menghentikan tumbukan partikel', 'b'],
                    ['Menurut Teori Tumbukan, kenaikan suhu mempercepat laju reaksi karena…', 'Energi kinetik partikel meningkat', 'Jumlah atom berkurang', 'Volume wadah menyusut', 'pH larutan selalu menjadi 7', 'a'],
                    ['Energi minimum yang harus dimiliki partikel pereaksi agar tumbukannya menghasilkan reaksi disebut…', 'Energi potensial', 'Energi aktivasi (Ea)', 'Energi mekanik', 'Entalpi penguapan', 'b'],
                    ['Penambahan konsentrasi reaktan akan mempercepat laju reaksi karena…', 'Jumlah partikel per satuan volume meningkat sehingga tumbukan makin sering', 'Ukuran partikel membesar', 'Energi aktivasi naik drastis', 'Suhu turun otomatis', 'a'],
                    ['Tumbukan antarpartikel pereaksi yang menghasilkan zat produk disebut…', 'Tumbukan elastis', 'Tumbukan efektif', 'Tumbukan lenting', 'Tumbukan pasif', 'b'],
                    ['Pada akhir reaksi kimia, katalis yang ikut mempercepat reaksi akan…', 'Habis bereaksi seluruhnya', 'Diperoleh kembali dalam jumlah tetap', 'Berubah menjadi gas CO₂', 'Menurunkan konsentrasi produk', 'b'],
                    ['Contoh penerapan katalis biologis di dalam tubuh makhluk hidup adalah…', 'Enzim', 'Glukosa', 'Asam lemak', 'Air', 'a'],
                    ['Mengapa bahan makanan lebih awet disimpan di dalam kulkas?', 'Suhu rendah memperlambat laju reaksi pembusukan oleh bakteri/enzim', 'Suhu rendah mempercepat oksidasi', 'Kulkas menambah katalis', 'Tekanan menjadi nol', 'a'],
                    ['Empat faktor utama yang mempercepat laju reaksi kimia adalah…', 'Massa, warna, bentuk wadah, dan waktu', 'Konsentrasi, luas permukaan, suhu, dan katalis', 'Tekanan darah, pH, osmosis, dan gravitasi', 'Volume, densitas, hambatan, dan tegangan', 'b'],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'title' => 'Kuis: Termokimia: Reaksi Eksoterm & Endoterm',
                'description' => 'Evaluasi perbedaan reaksi pelepas kalor (ΔH < 0) dan penyerap kalor (ΔH > 0).',
                'questions' => [
                    ['Reaksi kimia yang melepaskan kalor dari sistem ke lingkungan sehingga suhu lingkungan naik disebut…', 'Reaksi eksoterm (ΔH < 0)', 'Reaksi endoterm (ΔH > 0)', 'Reaksi fotolisis', 'Reaksi hidrolisis', 'a'],
                    ['Jika wadah reaksi terasa dingin saat disentuh karena menyerap kalor dari lingkungan, maka reaksi bersifat…', 'Eksoterm', 'Endoterm', 'Isoterm', 'Adiabatik', 'b'],
                    ['Persamaan kalorimeter untuk menghitung kalor reaksi (q) adalah…', 'q = m × c × ΔT', 'q = I² × R', 'q = F × s', 'q = n × V', 'a'],
                    ['Pada reaksi eksoterm, tanda perubahan entalpi (ΔH) reaksi bernilai…', 'Positif (ΔH > 0)', 'Negatif (ΔH < 0)', 'Nol (ΔH = 0)', 'Tak terdefinisi', 'b'],
                    ['Pada reaksi endoterm, entalpi produk dibandingkan entalpi reaktan adalah…', 'Lebih besar (H_produk > H_reaktan)', 'Lebih kecil (H_produk < H_reaktan)', 'Selalu sama', 'Selalu nol', 'a'],
                    ['Contoh reaksi eksoterm dalam kehidupan sehari-hari adalah…', 'Fotosintesis pada daun', 'Pembakaran kayu atau gas LPG', 'Pelarutan urea yang terasa dingin', 'Es batu mencair', 'b'],
                    ['Contoh reaksi endoterm di alam yang menyerap energi cahaya matahari adalah…', 'Respirasi sel', 'Fotosintesis tumbuhan hijau', 'Perkaratan besi', 'Ledakan petasan', 'b'],
                    ['Bagian dari alam semesta yang menjadi pusat perhatian pengamatan reaksi kimia disebut…', 'Lingkungan', 'Sistem', 'Atmosfer', 'Kalorimeter', 'b'],
                    ['Segala sesuatu di luar sistem yang dapat bertukar energi dengan sistem (seperti pelarut air dan gelas beaker) disebut…', 'Sistem tertutup', 'Lingkungan', 'Reaktan', 'Katalis', 'b'],
                    ['Menurut Hukum Hess, perubahan entalpi (ΔH) suatu reaksi hanya bergantung pada…', 'Jalan reaksi yang ditempuh', 'Keadaan awal (reaktan) dan keadaan akhir (produk)', 'Kecepatan pengadukan', 'Ukuran gelas kimia', 'b'],
                ],
            ],
        ];

        foreach ($catalog as $quizData) {
            $laboratoryId = $labs[$quizData['lab_slug']] ?? null;
            if (! $laboratoryId) {
                continue;
            }

            $quiz = Quiz::query()->updateOrCreate(
                [
                    'laboratory_id' => $laboratoryId,
                    'title' => $quizData['title'],
                ],
                [
                    'description' => $quizData['description'],
                ]
            );

            foreach ($quizData['questions'] as $q) {
                Question::query()->firstOrCreate(
                    [
                        'quiz_id' => $quiz->id,
                        'question' => $q[0],
                    ],
                    [
                        'option_a' => $q[1],
                        'option_b' => $q[2],
                        'option_c' => $q[3],
                        'option_d' => $q[4],
                        'correct_answer' => $q[5],
                    ]
                );
            }
        }
    }
}
