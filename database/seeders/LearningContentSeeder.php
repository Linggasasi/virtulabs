<?php

namespace Database\Seeders;

use App\Models\Experiment;
use App\Models\Laboratory;
use App\Models\Material;
use Illuminate\Database\Seeder;

class LearningContentSeeder extends Seeder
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
                'lab_slug' => 'biologi',
                'materials' => [
                    [
                        'title' => 'Struktur & Organel Sel Makhluk Hidup',
                        'description' => 'Memahami bagian utama sel tumbuhan dan sel hewan beserta fungsi organel penyusunnya.',
                        'content' => "Sel merupakan unit struktural, fungsional, dan herediter terkecil penyusun makhluk hidup (Teori Sel).\n\nSecara umum, sel eukariotik memiliki tiga bagian utama:\n1. Membran sel (membran plasma): lapisan fosfolipid bilayer bersifat selektif permeabel yang mengatur keluar-masuknya ion dan molekul.\n2. Sitoplasma: cairan sitosol tempat organel-organel melayang dan reaksi metabolisme sel berlangsung.\n3. Nukleus (inti sel): pusat kendali aktivitas sel yang menyimpan materi genetik (DNA) dan mengatur sintesis protein.\n\nOrganel penting lainnya meliputi mitokondria (respirasi sel penghasil ATP), ribosom (sintesis protein), retikulum endoplasma, dan badan Golgi.\n\nPerbedaan utama sel tumbuhan dan sel hewan:\n- Sel tumbuhan memiliki dinding sel kaku dari selulosa, kloroplas untuk fotosintesis, serta vakuola sentral berukuran besar.\n- Sel hewan tidak memiliki dinding sel dan kloroplas, bentuknya fleksibel, serta memiliki sentriol dan lisosom.",
                        'experiments' => [
                            [
                                'title' => 'Pengamatan Sel Tumbuhan & Sel Hewan dengan Mikroskop',
                                'description' => 'Mengamati perbedaan bentuk sel daun Elodea dan sel epitel pipi menggunakan simulasi mikroskop.',
                                'objectives' => 'Mengidentifikasi dinding sel, membran sel, nukleus, dan kloroplas pada preparat basah dengan berbagai perbesaran lensa.',
                                'instructions' => "1. Pilih preparat Sel Tumbuhan (Elodea) pada ruang praktik Biologi.\n2. Mulai dengan perbesaran total 40x lalu naikkan ke 100x dan 400x.\n3. Atur fokus mikrometer mendekati 75% hingga dinding sel dan kloroplas terlihat tajam.\n4. Ganti preparat ke Sel Hewan (Epitel Pipi) dan aktifkan pewarnaan Metilen Biru untuk melihat nukleus lebih jelas.\n5. Catat perbedaan struktur kedua sel pada lembar kerja.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Mikroskop & Teknik Pewarnaan Preparat',
                        'description' => 'Mengenal bagian lensa mikroskop cahaya serta fungsi pewarnaan iodin dan metilen biru.',
                        'content' => "Mikroskop cahaya menggunakan sistem dua lensa cembung—lensa okuler dan lensa objektif—untuk memperbesar bayangan objek mikroskopis.\n\nRumus perbesaran total:\nM_total = M_okuler × M_objektif\nContoh: jika lensa okuler 10x dipasangkan dengan lensa objektif 40x, maka perbesaran totalnya adalah 400x.\n\nTeknik pewarnaan (staining) digunakan karena sebagian besar jaringan dan sel bersifat transparan:\n- Iodin / Lugol: mewarnai butir amilum menjadi biru kehitaman dan memperjelas dinding sel tumbuhan.\n- Metilen Biru: mengikat asam nukleat sehingga inti sel (nukleus) pada sel hewan tampak kontras berwarna biru tua.",
                        'experiments' => [
                            [
                                'title' => 'Uji Kontras Pewarnaan Preparat Sel',
                                'description' => 'Membandingkan kejernihan organel sebelum dan sesudah pemberian pewarnaan biologis.',
                                'objectives' => 'Mengetahui pengaruh perbesaran lensa dan pewarnaan terhadap visibilitas inti sel dan organel.',
                                'instructions' => "1. Amati preparat dalam mode pewarnaan Alami pada perbesaran total 100x.\n2. Ubah ke mode Metilen Biru dan amati perubahan kontras nukleus.\n3. Sesuaikan fokus mikrometer dan catat organel yang paling jelas terlihat.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Transpor Membran: Difusi, Osmosis & Transpor Aktif',
                        'description' => 'Mekanisme perpindahan zat melintasi membran sel secara pasif maupun memerlukan energi ATP.',
                        'content' => "Membran sel menjaga keseimbangan lingkungan internal sel (homeostasis) melalui dua mekanisme utama:\n\n1. Transpor Pasif (tanpa energi ATP, mengikuti gradien konsentrasi):\n- Difusi sederhana: perpindahan molekul terlarut (misalnya O₂ dan CO₂) dari konsentrasi tinggi ke rendah.\n- Difusi terfasilitasi: dibantu protein kanal atau protein pembawa untuk glukosa dan ion.\n- Osmosis: perpindahan molekul air melalui membran semipermeabel dari larutan hipotonik (encer) ke hipertonik (pekat).\n\n2. Transpor Aktif (memerlukan ATP, melawan gradien konsentrasi):\n- Pompa ion Na⁺/K⁺, endositosis (fagositosis/pinositosis), dan eksositosis.\n\nDampak osmosis pada sel:\n- Sel tumbuhan di larutan hipertonik mengalami plasmolisis (membran terlepas dari dinding sel).\n- Sel hewan di larutan hipotonik dapat membengkak hingga lisis (pecah).",
                        'experiments' => [
                            [
                                'title' => 'Pengamatan Efek Osmosis pada Membran & Dinding Sel',
                                'description' => 'Membandingkan ketahanan struktur sel tumbuhan (berdinding sel) dan sel hewan (tanpa dinding sel) di mikroskop.',
                                'objectives' => 'Memahami peran dinding sel dan membran sel dalam menjaga bentuk sel saat terjadi osmosis.',
                                'instructions' => "1. Buka ruang praktik Biologi dan pilih Sel Tumbuhan (Elodea) pada perbesaran 400x.\n2. Amati batas dinding sel yang kaku di bagian luar membran sel.\n3. Ganti ke Sel Hewan (Epitel Pipi) dan amati membran selnya yang tipis tanpa dinding sel.\n4. Catat mengapa sel tumbuhan mengalami plasmolisis sedangkan sel hewan dapat lisis pada kondisi osmosis ekstrem.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Jaringan Tumbuhan & Proses Fotosintesis',
                        'description' => 'Mengenal jaringan meristem, epidermis, pengangkut (xilem–floem), serta reaksi terang dan gelap.',
                        'content' => "Tubuh tumbuhan tersusun atas jaringan meristem (aktif membelah) dan jaringan permanen:\n1. Epidermis: pelindung terluar, bermodifikasi menjadi stomata untuk pertukaran gas.\n2. Parenkim (jaringan dasar): tempat penyimpanan cadangan makanan dan fotosintesis (klorenkim).\n3. Jaringan pengangkut: Xilem mengangkut air dan mineral dari akar ke daun, sedangkan Floem mengedarkan hasil fotosintesis.\n\nReaksi Fotosintesis:\n6 CO₂ + 6 H₂O + Energi Cahaya → C₆H₁₂O₆ + 6 O₂\n\nTahapan fotosintesis terjadi di kloroplas:\n- Reaksi Terang (di tilakoid/grana): menangkap foton cahaya, memecah air (fotolisis) menghasilkan O₂, ATP, dan NADPH.\n- Siklus Calvin / Reaksi Gelap (di stroma): fiksasi CO₂ menggunakan ATP dan NADPH menjadi glukosa.",
                        'experiments' => [
                            [
                                'title' => 'Identifikasi Kloroplas pada Jaringan Daun',
                                'description' => 'Mengamati distribusi kloroplas dalam sel tumbuhan yang berperan sebagai tempat fotosintesis.',
                                'objectives' => 'Menunjukkan letak kloroplas di sitoplasma sel tumbuhan dan membandingkannya dengan sel non-fotosintetik.',
                                'instructions' => "1. Pilih preparat Sel Tumbuhan (Elodea) pada mikroskop 3D.\n2. Gunakan perbesaran total 400x dan fokuskan pada butiran hijau (kloroplas) di tepi vakuola.\n3. Catat peran klorofil dalam reaksi terang fotosintesis.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Sistem Pencernaan Manusia & Enzim Pencernaan',
                        'description' => 'Proses pencernaan mekanik dan kimiawi dari mulut hingga usus besar beserta enzim-enzimnya.',
                        'content' => "Pencernaan mengubah makromolekul makanan menjadi molekul sederhana agar dapat diserap oleh vili usus halus.\n\nSaluran pencernaan dan enzim utama:\n1. Mulut: pencernaan mekanik oleh gigi dan kimiawi oleh enzim amilase/ptialin (mengubah amilum menjadi maltosa).\n2. Lambung: asam klorida (HCl) membunuh kuman dan mengaktifkan pepsinogen menjadi pepsin (memecah protein menjadi pepton).\n3. Usus Halus (duodenum, jejunum, ileum): dibantu getah pankreas (amilase, tripsin, lipase) serta cairan empedu dari hati untuk mengemulsikan lemak.\n4. Usus Besar: penyerapan kembali air dan pembusukan sisa makanan oleh bakteri E. coli.",
                        'experiments' => [
                            [
                                'title' => 'Observasi Sel Epitel Saluran Pencernaan',
                                'description' => 'Mengamati bentuk sel epitel pipi (awal saluran pencernaan) menggunakan mikroskop cahaya 3D.',
                                'objectives' => 'Mengidentifikasi membran sel, sitoplasma, dan nukleus pada sel epitel rongga mulut.',
                                'instructions' => "1. Pilih preparat Sel Hewan (Epitel Pipi) di ruang praktik Mikroskop & Sel.\n2. Aktifkan pewarnaan Metilen Biru agar nukleus tampak kontras.\n3. Atur perbesaran total 400x dan fokus mikrometer 75% untuk mengamati struktur sel epitel.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Sistem Peredaran Darah & Respirasi Manusia',
                        'description' => 'Struktur jantung, peredaran darah kecil–besar, komponen darah, serta mekanisme pertukaran gas di alveolus.',
                        'content' => "Sistem sirkulasi manusia bersifat tertutup dan ganda (darah melewati jantung dua kali dalam satu siklus):\n- Peredaran darah kecil: Bilik kanan → Arteri pulmonalis → Paru-paru → Vena pulmonalis → Serambi kiri.\n- Peredaran darah besar: Bilik kiri → Aorta → Seluruh tubuh → Vena kava → Serambi kanan.\n\nKomponen darah meliputi plasma darah, eritrosit (hemoglobin pengikat O₂), leukosit (pertahanan tubuh), dan trombosit (pembekuan darah).\n\nPada sistem pernapasan, pertukaran O₂ dan CO₂ berlangsung secara difusi di alveolus paru-paru akibat perbedaan tekanan parsial gas.",
                        'experiments' => [
                            [
                                'title' => 'Studi Mikroskopis Sel Hewan & Organel Respirasi Sel',
                                'description' => 'Mengidentifikasi mitokondria sebagai organel respirasi sel penghasil ATP pada sel hewan.',
                                'objectives' => 'Menghubungkan proses respirasi seluler di mitokondria dengan kebutuhan oksigen dari sistem peredaran darah.',
                                'instructions' => "1. Buka simulasi Mikroskop & Sel lalu pilih Sel Hewan (Epitel Pipi).\n2. Gunakan perbesaran total 400x dengan pewarnaan Metilen Biru.\n3. Amati posisi nukleus dan mitokondria di sitoplasma, lalu tuliskan peran O₂ dalam pembentukan ATP.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Pembelahan Sel: Mitosis & Meiosis',
                        'description' => 'Tahapan siklus sel (Profase, Metafase, Anafase, Telofase) serta perbedaan pembelahan somatik dan gamet.',
                        'content' => "Setiap sel baru berasal dari pembelahan sel sebelumnya:\n\n1. Mitosis (pada sel tubuh/somatik):\n- Menghasilkan 2 sel anakan yang identik secara genetik dengan induk (diploid, 2n).\n- Berfungsi untuk pertumbuhan, perbaikan jaringan rusak, dan regenerasi.\n- Tahapannya: Profase → Metafase (kromosom sejajar di bidang ekuator) → Anafase (kromatid berpisah ke kutub) → Telofase.\n\n2. Meiosis (pada sel kelamin/gamet):\n- Berlangsung dua kali pembelahan (Meiosis I dan II) menghasilkan 4 sel anakan haploid (n) yang bervariasi secara genetik melalui pindah silang (crossing over).",
                        'experiments' => [
                            [
                                'title' => 'Pengamatan Inti Sel (Nukleus) untuk Analisis Pembelahan',
                                'description' => 'Mengamati letak dan kejelasan nukleus sebagai pusat materi genetik saat pembelahan sel.',
                                'objectives' => 'Mengidentifikasi nukleus pada sel tumbuhan dan sel hewan dengan pewarnaan kontras.',
                                'instructions' => "1. Buka ruang praktik Biologi dan aktifkan pewarnaan Metilen Biru.\n2. Bandingkan posisi nukleus pada Sel Tumbuhan (terdorong ke tepi oleh vakuola) dan Sel Hewan (di tengah sitoplasma).\n3. Catat peran nukleus pada fase Profase hingga Telofase.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Genetika Dasar, Hukum Mendel & Ekosistem',
                        'description' => 'Konsep gen, alel, persilangan monohibrid–dihibrid, serta interaksi komponen biotik dan abiotik.',
                        'content' => "Pewarisan sifat dipelajari melalui Hukum Mendel:\n- Hukum I Mendel (Segregasi): pasangan alel berpisah secara bebas saat pembentukan gamet. Persilangan monohibrid heterozigot (Aa × Aa) menghasilkan rasio fenotipe 3:1 (dominan penuh).\n- Hukum II Mendel (Asortasi Bebas): gen-gen pada kromosom berbeda berpadu secara bebas pada persilangan dihibrid (rasio 9:3:3:1).\n\nDalam skala ekologi, ekosistem terbentuk dari interaksi antara komponen biotik (produsen, konsumen, dekomposer) dan abiotik (cahaya, suhu, air, pH tanah) melalui aliran energi rantai makanan dan daur biogeokimia.",
                        'experiments' => [
                            [
                                'title' => 'Identifikasi Sel Produsen (Tumbuhan) & Konsumen (Hewan)',
                                'description' => 'Mengamati ciri khas sel produsen fotosintetik dan sel konsumen dalam ekosistem.',
                                'objectives' => 'Membedakan struktur sel tumbuhan sebagai produsen dan sel hewan sebagai konsumen.',
                                'instructions' => "1. Amati Sel Tumbuhan (Elodea) pada perbesaran 100x dan identifikasi kloroplas sebagai penangkap energi matahari.\n2. Bandingkan dengan Sel Hewan (Epitel Pipi) yang tidak memiliki kloroplas.\n3. Catat peran keduanya dalam aliran energi ekosistem.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'lab_slug' => 'fisika',
                'materials' => [
                    [
                        'title' => 'Besaran, Satuan & Pengukuran Presisi',
                        'description' => 'Memahami besaran pokok, besaran turunan, konversi Sistem Internasional (SI), dan angka penting.',
                        'content' => "Pengukuran adalah membandingkan suatu besaran dengan satuan standar yang telah ditetapkan.\n\nTujuh Besaran Pokok SI:\n1. Panjang (meter, m)\n2. Massa (kilogram, kg)\n3. Waktu (sekon, s)\n4. Suhu (kelvin, K)\n5. Kuat arus listrik (ampere, A)\n6. Intensitas cahaya (kandela, cd)\n7. Jumlah zat (mol)\n\nBesaran turunan seperti kecepatan (m/s), gaya (kg·m/s² = Newton), dan daya (Watt) diturunkan dari besaran pokok. Ketelitian alat ukur (mistar 1 mm, jangka sorong 0,1 mm, mikrometer sekrup 0,01 mm) menentukan jumlah angka penting hasil pengukuran.",
                        'experiments' => [
                            [
                                'title' => 'Praktik Pengukuran Jarak, Waktu & Kecepatan Proyektil',
                                'description' => 'Membaca besaran turunan (m, s, m/s) dan satuan SI pada simulasi peluncuran 3D.',
                                'objectives' => 'Menggunakan satuan SI (meter, sekon, m/s) secara konsisten dalam pembacaan hasil simulasi.',
                                'instructions' => "1. Buka simulasi Gerak Parabola.\n2. Atur kecepatan awal 15 m/s dan sudut 45°, lalu luncurkan.\n3. Catat jarak horizontal (m), tinggi maksimum (m), dan waktu tempuh (s) sesuai aturan angka penting.",
                                'simulation_type' => 'physics',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Kinematika Gerak Parabola',
                        'description' => 'Analisis gerak dua dimensi dari kombinasi gerak horizontal konstan dan vertikal dipercepat gravitasi.',
                        'content' => "Gerak parabola terjadi saat benda diluncurkan dengan kecepatan awal v₀ membentuk sudut elevasi θ terhadap bidang horizontal.\n\nAnalisis sumbu koordinat:\n- Sumbu-x (Gerak Lurus Beraturan): vx = v₀ cos θ (konstan), x(t) = v₀ cos θ · t\n- Sumbu-y (Gerak Lurus Berubah Beraturan): vy(t) = v₀ sin θ - g·t, y(t) = v₀ sin θ · t - ½ g·t²\n\nRumus penting pada ketinggian awal dan akhir yang sama:\n- Tinggi maksimum: h_max = (v₀² sin² θ) / (2g)\n- Jangkauan horizontal: R = (v₀² sin 2θ) / g\n\nSudut elevasi 45° menghasilkan nilai sin(2θ) = 1 sehingga memberikan jangkauan horizontal paling jauh.",
                        'experiments' => [
                            [
                                'title' => 'Simulasi Peluncuran Proyektil 3D',
                                'description' => 'Mengukur jarak jangkauan dan tinggi maksimum berdasarkan variasi sudut dan gravitasi.',
                                'objectives' => 'Membuktikan pengaruh sudut elevasi, kecepatan awal, dan gravitasi terhadap lintasan parabola.',
                                'instructions' => "1. Atur kecepatan awal 18 m/s dan sudut elevasi 45°.\n2. Jalankan peluncuran dan catat jarak horizontal serta tinggi maksimum.\n3. Ulangi dengan sudut 30° dan 60°, lalu bandingkan hasilnya untuk membuktikan pasangan sudut komplemen.",
                                'simulation_type' => 'physics',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Hukum Newton tentang Gerak & Gaya Gesek',
                        'description' => 'Memahami inersia (Hukum I), percepatan gaya (Hukum II), aksi–reaksi (Hukum III), dan gaya gesek.',
                        'content' => "Dinamika gerak benda dijelaskan oleh tiga Hukum Newton:\n1. Hukum I Newton (Kelembaman): Jika resultan gaya ΣF = 0, benda diam tetap diam atau bergerak lurus beraturan.\n2. Hukum II Newton: Percepatan benda berbanding lurus dengan resultan gaya dan berbanding terbalik dengan massa (ΣF = m · a).\n3. Hukum III Newton: Setiap gaya aksi menimbulkan gaya reaksi yang sama besar dan berlawanan arah (F_aksi = -F_reaksi).\n\nGaya gesek (f = μ · N) bekerja berlawanan dengan arah kecenderungan gerak benda, terdiri dari gaya gesek statis (fs) sebelum bergerak dan kinetis (fk) saat bergerak.",
                        'experiments' => [
                            [
                                'title' => 'Pengaruh Percepatan Gravitasi terhadap Gerak Benda',
                                'description' => 'Menguji pengaruh gaya berat (W = m·g) dengan memvariasikan gravitasi Bumi, Bulan, dan Mars.',
                                'objectives' => 'Membuktikan bahwa percepatan gravitasi memengaruhi waktu jatuh dan lintasan benda.',
                                'instructions' => "1. Buka simulasi Gerak Parabola.\n2. Pertahankan kecepatan 18 m/s dan sudut 45°, lalu ubah gravitasi dari Bumi (9,81 m/s²) ke Bulan (1,62 m/s²).\n3. Bandingkan tinggi maksimum dan waktu jatuh benda.",
                                'simulation_type' => 'physics',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Usaha, Energi Kinetik & Kekekalan Energi Mekanik',
                        'description' => 'Konsep usaha oleh gaya, energi potensial gravitasi, energi kinetik, dan daya.',
                        'content' => "Dalam fisika, usaha (W) terjadi jika gaya menyebabkan perpindahan: W = F · s · cos θ (satuan Joule).\n\nBentuk energi mekanik:\n- Energi Kinetik (gerak): Ek = ½ m · v²\n- Energi Potensial Gravitasi (ketinggian): Ep = m · g · h\n- Energi Mekanik total: Em = Ek + Ep\n\nHukum Kekekalan Energi Mekanik menyatakan bahwa tanpa gaya luar non-konservatif (seperti gesekan udara), energi mekanik total selalu tetap (Em₁ = Em₂). Daya (P = W / t) mengukur laju usaha tiap detik.",
                        'experiments' => [
                            [
                                'title' => 'Analisis Ketinggian & Energi pada Lintasan Parabola',
                                'description' => 'Mengamati hubungan energi kinetik awal dan ketinggian maksimum proyektil.',
                                'objectives' => 'Menghubungkan kecepatan awal peluncuran dengan energi potensial maksimum di puncak lintasan.',
                                'instructions' => "1. Buka ruang praktik Gerak Parabola.\n2. Uji kecepatan awal 10 m/s dan 20 m/s pada sudut 60°.\n3. Bandingkan tinggi maksimum yang dicapai (kecepatan 2x lipat menghasilkan tinggi 4x lipat).",
                                'simulation_type' => 'physics',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Suhu, Kalor & Perpindahan Panas',
                        'description' => 'Skala termometer, kalor jenis, perubahan wujud zat (Asas Black), dan konduksi–konveksi–radiasi.',
                        'content' => "Suhu menyatakan derajat panas suatu benda, sedangkan kalor (Q) adalah energi panas yang berpindah dari suhu tinggi ke rendah.\n\nRumus kalor:\n- Menaikkan suhu: Q = m · c · ΔT\n- Mengubah wujud (kalor laten): Q = m · L\n- Asas Black (kesetimbangan termal): Q_lepas = Q_terima\n\nTiga cara perpindahan kalor:\n1. Konduksi: melalui zat padat tanpa perpindahan partikel (logam).\n2. Konveksi: disertai aliran partikel fluida (air mendidih, angin darat/laut).\n3. Radiasi: pancaran gelombang elektromagnetik tanpa medium (panas matahari).",
                        'experiments' => [
                            [
                                'title' => 'Konversi Energi Listrik Menjadi Cahaya & Kalor pada Lampu',
                                'description' => 'Mengamati disipasi daya listrik (P = I²·R) yang memanaskan filamen lampu hingga berpijar.',
                                'objectives' => 'Menghubungkan besar daya listrik pada rangkaian dengan energi kalor dan cahaya yang dihasilkan lampu.',
                                'instructions' => "1. Buka ruang praktik Rangkaian Listrik.\n2. Pilih konfigurasi Paralel dengan R1 = 100 Ω, R2 = 100 Ω, dan naikkan tegangan dari 6 V ke 24 V.\n3. Tutup sakelar dan amati peningkatan daya (Watt) serta intensitas cahaya lampu.",
                                'simulation_type' => 'electrical',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Gelombang Mekanik, Bunyi & Cahaya (Optika)',
                        'description' => 'Besaran gelombang (frekuensi, panjang gelombang), sifat bunyi, serta pemantulan dan pembiasan cahaya.',
                        'content' => "Gelombang merambatkan energi tanpa memindahkan mediumnya secara permanen. Cepat rambat gelombang memenuhi persamaan:\nv = λ · f\n\n- Gelombang bunyi adalah gelombang longitudinal yang membutuhkan medium (padat, cair, gas) untuk merambat. Tinggi nada ditentukan oleh frekuensi, sedangkan kuat bunyi oleh amplitudo.\n- Cahaya adalah gelombang elektromagnetik transversal yang dapat mengalami pemantulan (hukum Snellius pada cermin) dan pembiasan (pembelokan saat melewati medium berbeda indeks bias, seperti lensa cembung pada mikroskop).",
                        'experiments' => [
                            [
                                'title' => 'Prinsip Pembiasan Lensa pada Mikroskop Optik',
                                'description' => 'Mengamati pembesaran bayangan oleh kombinasi lensa objektif dan okuler.',
                                'objectives' => 'Memahami penerapan optika geometri (lensa cembung) untuk memperbesar objek mikroskopis.',
                                'instructions' => "1. Buka simulasi Mikroskop & Sel.\n2. Ubah perbesaran total dari 40x ke 100x dan 400x.\n3. Atur fokus mikrometer untuk mengamati titik fokus tajam bayangan lensa.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Hukum Ohm & Rangkaian Seri–Paralel',
                        'description' => 'Hubungan tegangan, arus, dan hambatan pada rangkaian arus searah (DC) serta daya listrik.',
                        'content' => "Hukum Ohm menyatakan bahwa arus listrik (I) dalam penghantar sebanding dengan beda potensial/tegangan (V) dan berbanding terbalik dengan hambatan (R):\nV = I · R atau I = V / R\n\nPerbandingan konfigurasi rangkaian:\n1. Rangkaian Seri: arus di setiap komponen sama besar, tegangan terbagi, hambatan total R_total = R₁ + R₂.\n2. Rangkaian Paralel: tegangan di setiap cabang sama besar, arus terbagi (Hukum I Kirchhoff), 1/R_total = 1/R₁ + 1/R₂.\n\nDaya listrik dihitung dengan P = V · I = I² · R (satuan Watt).",
                        'experiments' => [
                            [
                                'title' => 'Perbandingan Rangkaian Seri & Paralel',
                                'description' => 'Mengamati perbedaan kuat arus dan nyala lampu pada konfigurasi seri dan paralel.',
                                'objectives' => 'Membandingkan hambatan total, arus, dan daya listrik antara rangkaian seri dan paralel.',
                                'instructions' => "1. Pilih konfigurasi Seri dengan R1 = 100 Ω dan R2 = 220 Ω pada tegangan 9 V.\n2. Tutup sakelar dan catat arus total serta daya.\n3. Ubah konfigurasi menjadi Paralel lalu tutup sakelar kembali untuk membandingkan hasilnya.",
                                'simulation_type' => 'electrical',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Medan Magnet & Induksi Elektromagnetik',
                        'description' => 'Prinsip gaya Lorentz, Hukum Faraday, dan cara kerja generator serta transformator.',
                        'content' => "Arus listrik menghasilkan medan magnet di sekitarnya (percobaan Oersted), dan sebaliknya perubahan fluks magnetik menghasilkan gaya gerak listrik (GGL) induksi (Hukum Faraday).\n\nPenerapan utama:\n- Gaya Lorentz (F = B · I · L): menjadi prinsip kerja motor listrik yang mengubah energi listrik menjadi gerak.\n- Generator: mengubah energi mekanik menjadi energi listrik melalui kumparan yang berputar di dalam medan magnet.\n- Transformator (Trafo): menaikkan (step-up) atau menurunkan (step-down) tegangan AC berdasarkan perbandingan jumlah lilitan (Vp/Vs = Np/Ns).",
                        'experiments' => [
                            [
                                'title' => 'Simulasi Aliran Arus & Daya pada Beban Listrik',
                                'description' => 'Mengamati aliran elektron pada rangkaian tertutup saat catu daya DC menyalurkan arus.',
                                'objectives' => 'Memahami hubungan arus listrik (I) yang mengalir dengan tegangan sumber dan hambatan beban.',
                                'instructions' => "1. Buka ruang praktik Rangkaian Listrik.\n2. Atur tegangan 12 V, lalu tutup sakelar dan amati aliran elektron pada kabel.\n3. Bandingkan besar arus listrik pada konfigurasi seri dan paralel.",
                                'simulation_type' => 'electrical',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'materials' => [
                    [
                        'title' => 'Struktur Atom, Konfigurasi Elektron & Tabel Periodik',
                        'description' => 'Mengenal partikel subatomik (proton, neutron, elektron), nomor atom, isotop, dan sifat periodik unsur.',
                        'content' => "Atom tersusun atas inti atom bermuatan positif (proton + neutron) dan elektron bermuatan negatif yang mengelilingi inti pada kulit/orbital tertentu.\n\nNotasi atom ᴬ_Z X:\n- Nomor atom (Z) = jumlah proton (= jumlah elektron pada atom netral).\n- Nomor massa (A) = jumlah proton + neutron.\n- Elektron valensi (elektron pada kulit terluar) menentukan sifat kimia dan golongan unsur pada Sistem Periodik Unsur (SPU).\n\nKecenderungan periodik: dari kiri ke kanan dalam satu periode, jari-jari atom mengecil sementara energi ionisasi dan keelektronegatifan cenderung meningkat.",
                        'experiments' => [
                            [
                                'title' => 'Identifikasi Unsur Penyusun Senyawa Asam–Basa',
                                'description' => 'Mengamati reaksi senyawa berbasis atom C, H, O, dan Na pada reaksi cuka dan soda kue.',
                                'objectives' => 'Mengenali unsur-unsur penyusun CH₃COOH dan NaHCO₃ serta produk gas CO₂.',
                                'instructions' => "1. Buka ruang praktik Reaksi Asam–Basa (Beaker 3D).\n2. Tambahkan cuka (CH₃COOH) dan soda kue (NaHCO₃).\n3. Jalankan reaksi dan identifikasi unsur pembentuk gelembung gas CO₂.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Ikatan Kimia: Ikatan Ion, Kovalen & Logam',
                        'description' => 'Memahami aturan oktet, serah-terima elektron pada ikatan ion, dan pemakaian bersama pada ikatan kovalen.',
                        'content' => "Unsur-unsur berikatan untuk mencapai kestabilan konfigurasi elektron seperti gas mulia (duplet/oktet).\n\n1. Ikatan Ion: terjadi karena serah-terima elektron antara atom logam (melepas elektron membentuk kation) dan non-logam (menerima elektron membentuk anion), misalnya NaCl.\n2. Ikatan Kovalen: terjadi melalui pemakaian pasangan elektron secara bersama antaratom non-logam (tunggal, rangkap dua, rangkap tiga), misalnya H₂O, CO₂, dan N₂.\n3. Ikatan Logam: ion positif logam dikelilingi lautan elektron yang bergerak bebas sehingga logam bersifat konduktor dan dapat ditempa.",
                        'experiments' => [
                            [
                                'title' => 'Pembentukan Senyawa Ion (CH₃COONa) & Kovalen (CO₂, H₂O)',
                                'description' => 'Mengamati terbentuknya produk berikatan ion dan kovalen pada reaksi penetralan bikarbonat.',
                                'objectives' => 'Membedakan senyawa ionik dan kovalen yang terbentuk dari reaksi asam asetat dan natrium bikarbonat.',
                                'instructions' => "1. Buka simulasi Beaker 3D Kimia.\n2. Campurkan cuka dan soda kue hingga muncul gelembung gas.\n3. Catat mana produk yang berikatan kovalen (CO₂, H₂O) dan mana yang berikatan ionik (CH₃COONa).",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Tata Nama Senyawa & Persamaan Reaksi Kimia',
                        'description' => 'Menuliskan rumus kimia senyawa ion–kovalen serta menyetarakan koefisien persamaan reaksi.',
                        'content' => "Persamaan reaksi kimia menggambarkan zat pereaksi (reaktan) di sisi kiri panah dan zat hasil reaksi (produk) di sisi kanan panah.\n\nContoh reaksi antara asam asetat dan natrium bikarbonat:\nCH₃COOH(aq) + NaHCO₃(s) → CH₃COONa(aq) + H₂O(l) + CO₂(g)\n\nPrinsip penyetaraan reaksi (Hukum Lavoisier):\nJumlah atom setiap unsur di ruas kiri harus sama persis dengan jumlah atom di ruas kanan dengan cara menyesuaikan koefisien reaksi (tanpa mengubah indeks rumus kimia senyawa).",
                        'experiments' => [
                            [
                                'title' => 'Verifikasi Kesetaraan Reaksi Asam Asetat & Bikarbonat',
                                'description' => 'Menghubungkan persamaan reaksi setara 1:1 dengan hasil stoikiometri pada Beaker 3D.',
                                'objectives' => 'Membuktikan perbandingan koefisien reaksi 1:1 antara CH₃COOH dan NaHCO₃.',
                                'instructions' => "1. Buka ruang praktik Kimia 3D.\n2. Uji volume cuka 40 mL dengan soda kue 3 g dan jalankan reaksi.\n3. Catat persamaan reaksi setara beserta wujud zatnya (aq, s, l, g).",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Hukum Dasar Kimia & Stoikiometri (Konsep Mol)',
                        'description' => 'Menghitung massa molar, jumlah mol, volume gas, dan menentukan pereaksi pembatas.',
                        'content' => "Mol (n) adalah satuan jumlah zat dalam kimia. Satu mol zat mengandung 6,02 × 10²³ partikel (Bilangan Avogadro).\n\nHubungan dasar stoikiometri:\n- n = massa (gram) / Mr (massa molar)\n- Molaritas larutan: M = n / Volume (liter)\n- Volume gas pada keadaan ruang (RTP, 25°C, 1 atm): V ≈ n × 24 L\n\nPereaksi Pembatas adalah reaktan yang habis bereaksi lebih dahulu sehingga membatasi jumlah produk yang terbentuk.",
                        'experiments' => [
                            [
                                'title' => 'Penentuan Pereaksi Pembatas pada Reaksi Gas CO₂',
                                'description' => 'Menghitung estimasi volume gas CO₂ dari variasi mol asam asetat dan natrium bikarbonat.',
                                'objectives' => 'Menentukan pereaksi yang habis lebih dahulu dan menghitung volume gas hasil reaksi.',
                                'instructions' => "1. Buka simulasi Beaker 3D Kimia.\n2. Tambahkan cuka 30 mL dan soda kue 2 g, lalu klik Mulai Reaksi.\n3. Naikkan massa soda kue menjadi 8 g dan amati perubahan pereaksi pembatas.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Reaksi Asam–Basa & Pembentukan Gas',
                        'description' => 'Mempelajari teori asam–basa, reaksi netralisasi, serta reaksi cuka dan soda kue.',
                        'content' => "Menurut teori Arrhenius dan Brønsted–Lowry, asam adalah zat yang melepaskan ion H⁺ (donor proton) sedangkan basa melepaskan ion OH⁻ (akseptor proton).\n\nAsam asetat (CH₃COOH) dalam cuka merupakan asam lemah yang bereaksi dengan garam basa natrium bikarbonat (NaHCO₃) menghasilkan natrium asetat, air, dan gas karbon dioksida (CO₂).\n\nTerbentuknya gelembung gas menjadi indikator visual terjadinya reaksi kimia, sedangkan perubahan suhu atau pH dapat diamati menggunakan indikator asam–basa.",
                        'experiments' => [
                            [
                                'title' => 'Reaksi Cuka & Soda Kue di Beaker 3D',
                                'description' => 'Mengamati pembentukan gelembung gas CO₂ dan menentukan pereaksi pembatas.',
                                'objectives' => 'Mengidentifikasi produk reaksi asam-basa serta pengaruh variasi volume cuka dan massa soda kue.',
                                'instructions' => "1. Tambahkan larutan cuka dan serbuk soda kue ke dalam beaker.\n2. Atur volume cuka dan massa soda kue di panel kanan.\n3. Klik Mulai Reaksi dan amati gelembung gas CO₂ serta hasil perhitungannya.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Larutan Elektrolit, Skala pH & Titrasi',
                        'description' => 'Membedakan elektrolit kuat–lemah, menghitung derajat keasaman (pH), dan prinsip titrasi.',
                        'content' => "Larutan elektrolit dapat menghantarkan arus listrik karena terionisasi menjadi ion-ion bebas (contoh: HCl, NaOH, NaCl), sedangkan non-elektrolit tidak terionisasi (contoh: larutan gula/urea).\n\nSkala pH (0–14) mengukur tingkat keasaman:\n- pH < 7: bersifat asam ([H⁺] > 10⁻⁷ M)\n- pH = 7: netral\n- pH > 7: bersifat basa ([OH⁻] > 10⁻⁷ M)\n\nTitrasi asam–basa digunakan untuk menentukan konsentrasi larutan yang belum diketahui menggunakan larutan standar hingga mencapai titik ekuivalen (ditandai perubahan warna indikator fenolftalein).",
                        'experiments' => [
                            [
                                'title' => 'Simulasi Penetralan Asam Lemah dengan Garam Basa',
                                'description' => 'Mengamati reaksi penetralan asam asetat oleh natrium bikarbonat hingga gelembung berhenti.',
                                'objectives' => 'Memahami konsep titik ekuivalen saat jumlah mol asam dan basa sebanding.',
                                'instructions' => "1. Buka simulasi Reaksi Asam–Basa 3D.\n2. Atur volume cuka 50 mL dan tambahkan soda kue bertahap dari 2 g hingga 5 g.\n3. Amati perubahan estimasi gas CO₂ dan pereaksi pembatasnya.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Laju Reaksi & Faktor yang Mempengaruhinya',
                        'description' => 'Teori tumbukan serta pengaruh konsentrasi, luas permukaan, suhu, dan katalis terhadap laju reaksi.',
                        'content' => "Laju reaksi menyatakan perubahan konsentrasi reaktan atau produk per satuan waktu.\n\nBerdasarkan Teori Tumbukan, reaksi terjadi jika partikel bertumbukan dengan orientasi tepat dan energi cukup (melampaui Energi Aktivasi, Ea).\n\nEmpat faktor yang mempercepat laju reaksi:\n1. Konsentrasi lebih tinggi: jumlah partikel per volume bertambah sehingga frekuensi tumbukan meningkat.\n2. Luas permukaan lebih besar (serbuk vs bongkahan): bidang sentuh lebih luas.\n3. Suhu lebih tinggi: energi kinetik partikel naik.\n4. Katalis: menurunkan energi aktivasi tanpa ikut habis bereaksi.",
                        'experiments' => [
                            [
                                'title' => 'Pengaruh Jumlah Reaktan terhadap Intensitas Gelembung Gas',
                                'description' => 'Mengamati kecepatan dan volume gas CO₂ yang terbentuk pada variasi massa serbuk soda kue.',
                                'objectives' => 'Membuktikan bahwa peningkatan jumlah partikel reaktan memperbesar hasil dan laju tumbukan.',
                                'instructions' => "1. Buka ruang praktik Kimia 3D.\n2. Bandingkan reaksi antara cuka 60 mL + soda kue 1 g dengan cuka 60 mL + soda kue 6 g.\n3. Amati intensitas gelembung CO₂ di dalam beaker.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Termokimia: Reaksi Eksoterm & Endoterm',
                        'description' => 'Memahami sistem dan lingkungan, perubahan entalpi (ΔH), serta kalorimetri.',
                        'content' => "Termokimia mempelajari perubahan energi kalor yang menyertai reaksi kimia:\n\n1. Reaksi Eksoterm (ΔH < 0): sistem melepaskan kalor ke lingkungan sehingga suhu lingkungan naik (contoh: pembakaran, reaksi penetralan asam–basa).\n2. Reaksi Endoterm (ΔH > 0): sistem menyerap kalor dari lingkungan sehingga suhu lingkungan turun (contoh: fotosintesis, pelarutan urea atau reaksi asam asetat dengan soda kue yang terasa sejuk).\n\nPerubahan kalor dapat diukur menggunakan kalorimeter dengan persamaan q = m · c · ΔT.",
                        'experiments' => [
                            [
                                'title' => 'Observasi Reaksi Endoterm Cuka & Soda Kue',
                                'description' => 'Mempelajari reaksi penyerapan kalor yang menyertai pembentukan gas CO₂ di beaker 3D.',
                                'objectives' => 'Mengidentifikasi ciri reaksi endoterm dan perubahan energi sistem–lingkungan.',
                                'instructions' => "1. Jalankan reaksi cuka dan soda kue di ruang praktik Kimia 3D.\n2. Amati proses pembentukan gas CO₂ dan catat mengapa wadah reaksi endoterm terasa lebih dingin saat disentuh pada praktikum nyata.",
                                'simulation_type' => 'chemistry',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($catalog as $labData) {
            $laboratoryId = $labs[$labData['lab_slug']] ?? null;
            if (! $laboratoryId) {
                continue;
            }

            foreach ($labData['materials'] as $materialData) {
                $material = Material::query()->updateOrCreate(
                    [
                        'laboratory_id' => $laboratoryId,
                        'title' => $materialData['title'],
                    ],
                    [
                        'description' => $materialData['description'],
                        'content' => $materialData['content'],
                    ]
                );

                foreach ($materialData['experiments'] as $experimentData) {
                    Experiment::query()->updateOrCreate(
                        [
                            'laboratory_id' => $laboratoryId,
                            'title' => $experimentData['title'],
                        ],
                        [
                            'material_id' => $material->id,
                            'description' => $experimentData['description'],
                            'objectives' => $experimentData['objectives'],
                            'instructions' => $experimentData['instructions'],
                            'simulation_type' => $experimentData['simulation_type'],
                        ]
                    );
                }
            }
        }
    }
}
