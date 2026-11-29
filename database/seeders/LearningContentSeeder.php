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
                        'content' => "Sel merupakan unit struktural dan fungsional terkecil penyusun makhluk hidup.\n\nSecara umum, sel eukariotik memiliki tiga bagian utama:\n1. Membran sel: lapisan tipis selektif permeabel yang mengatur keluar-masuknya zat.\n2. Sitoplasma: cairan sel tempat organel-organel melayang dan reaksi metabolisme berlangsung.\n3. Nukleus (inti sel): pusat kendali aktivitas sel yang menyimpan materi genetik (DNA).\n\nPerbedaan penting sel tumbuhan dan sel hewan:\n- Sel tumbuhan memiliki dinding sel (kaku dari selulosa), kloroplas untuk fotosintesis, serta vakuola berukuran besar.\n- Sel hewan tidak memiliki dinding sel dan kloroplas, sehingga bentuknya lebih fleksibel dan memiliki sentriol untuk pembelahan sel.",
                        'experiments' => [
                            [
                                'title' => 'Pengamatan Sel Tumbuhan & Sel Hewan dengan Mikroskop',
                                'description' => 'Mengamati perbedaan bentuk sel daun Elodea dan sel epitel pipi menggunakan simulasi mikroskop.',
                                'objectives' => 'Mengidentifikasi dinding sel, membran sel, nukleus, dan kloroplas pada preparat basah dengan berbagai perbesaran lensa.',
                                'instructions' => "1. Pilih preparat Sel Tumbuhan (Elodea) pada ruang praktik Biologi.\n2. Mulai dengan perbesaran 40x lalu naikkan ke 100x dan 400x.\n3. Atur fokus mikrometer hingga dinding sel dan kloroplas terlihat tajam.\n4. Ganti preparat ke Sel Hewan (Epitel Pipi) dan aktifkan pewarnaan metilen biru untuk melihat nukleus lebih jelas.\n5. Catat perbedaan struktur kedua sel pada lembar kerja.",
                                'simulation_type' => 'biology',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Mikroskop & Teknik Pewarnaan Preparat',
                        'description' => 'Mengenal bagian lensa mikroskop cahaya serta fungsi pewarnaan iodin dan metilen biru.',
                        'content' => "Mikroskop cahaya menggunakan lensa okuler dan lensa objektif untuk memperbesar bayangan objek mikroskopis.\n\nPerbesaran total dihitung dengan mengalikan perbesaran lensa okuler (umumnya 10x) dengan lensa objektif (4x, 10x, 40x).\n\nTeknik pewarnaan (staining) digunakan karena sebagian besar sel bersifat transparan:\n- Iodin / Lugol: menonjolkan dinding sel tumbuhan dan butir amilum.\n- Metilen Biru: mewarnai inti sel (nukleus) pada sel hewan agar kontras dan mudah diamati.",
                        'experiments' => [
                            [
                                'title' => 'Uji Kontras Pewarnaan Preparat Sel',
                                'description' => 'Membandingkan kejernihan organel sebelum dan sesudah pemberian pewarnaan biologis.',
                                'objectives' => 'Mengetahui pengaruh perbesaran lensa dan pewarnaan terhadap visibilitas inti sel dan organel.',
                                'instructions' => "1. Amati preparat dalam mode pewarnaan Alami pada perbesaran 100x.\n2. Ubah ke mode Pewarnaan (Staining) dan amati perubahan kontras nukleus.\n3. Sesuaikan fokus mikrometer dan catat organel yang paling jelas terlihat.",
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
                        'title' => 'Kinematika Gerak Parabola',
                        'description' => 'Analisis gerak dua dimensi dari kombinasi gerak horizontal konstan dan vertikal dipercepat gravitasi.',
                        'content' => "Gerak parabola terjadi saat benda diluncurkan dengan kecepatan awal membentuk sudut elevasi terhadap bidang horizontal.\n\nKomponen sumbu-x (horizontal) bergerak lurus beraturan (vx = v0 cos θ), sedangkan komponen sumbu-y (vertikal) dipengaruhi percepatan gravitasi g ke bawah.\n\nPada ketinggian awal dan akhir yang sama, sudut 45° menghasilkan jarak tempuh horizontal maksimum.",
                        'experiments' => [
                            [
                                'title' => 'Simulasi Peluncuran Proyektil 3D',
                                'description' => 'Mengukur jarak jangkauan dan tinggi maksimum berdasarkan variasi sudut dan gravitasi.',
                                'objectives' => 'Membuktikan pengaruh sudut elevasi, kecepatan awal, dan gravitasi terhadap lintasan parabola.',
                                'instructions' => "1. Atur kecepatan awal 18 m/s dan sudut 45°.\n2. Jalankan peluncuran dan catat jarak horizontal serta tinggi maksimum.\n3. Ulangi dengan sudut 30° dan 60°, lalu bandingkan hasilnya.",
                                'simulation_type' => 'physics',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Hukum Ohm & Rangkaian Seri–Paralel',
                        'description' => 'Hubungan tegangan, arus, dan hambatan pada rangkaian arus searah (DC).',
                        'content' => "Hukum Ohm menyatakan bahwa arus listrik (I) sebanding dengan tegangan (V) dan berbanding terbalik dengan hambatan (R): I = V / R.\n\nPada rangkaian seri, hambatan total dijumlahkan langsung (R_total = R1 + R2). Pada rangkaian paralel, kebalikan hambatan total sama dengan jumlah kebalikan tiap cabang sehingga hambatan total lebih kecil dan arus total lebih besar.",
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
                ],
            ],
            [
                'lab_slug' => 'kimia',
                'materials' => [
                    [
                        'title' => 'Reaksi Asam–Basa & Pembentukan Gas',
                        'description' => 'Mempelajari reaksi asam asetat (cuka) dan natrium bikarbonat (soda kue) serta stoikiometri gas CO₂.',
                        'content' => "Asam asetat (CH₃COOH) dalam cuka bereaksi dengan natrium bikarbonat (NaHCO₃) menghasilkan natrium asetat (CH₃COONa), air (H₂O), dan gas karbon dioksida (CO₂).\n\nTerbentuknya gelembung gas menjadi indikator visual terjadinya reaksi kimia. Jumlah gas yang dihasilkan bergantung pada pereaksi pembatas, yaitu pereaksi yang lebih dulu habis bereaksi.",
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
                ],
            ],
        ];

        foreach ($catalog as $labData) {
            $laboratoryId = $labs[$labData['lab_slug']] ?? null;
            if (! $laboratoryId) {
                continue;
            }

            foreach ($labData['materials'] as $materialData) {
                $material = Material::query()->firstOrCreate(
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
                    Experiment::query()->firstOrCreate(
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
