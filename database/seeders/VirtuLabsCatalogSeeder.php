<?php

namespace Database\Seeders;

use App\Models\Experiment;
use App\Models\Laboratory;
use App\Models\Material;
use Illuminate\Database\Seeder;

class VirtuLabsCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = [
            'fisika' => [
                [
                    'title' => 'Mekanika & Gerak (Kinematika dan Dinamika 3D)',
                    'description' => 'Analisis lintasan parabola, bidang miring, bandul, serta vektor gaya pada ruang 3D.',
                    'content' => "Konsep inti: hubungan sudut elevasi, kecepatan awal, massa, gesekan, dan gravitasi terhadap gerak benda serta komponen vektor gaya.\n\nRumus inti:\n- Tinggi maksimum: h_max = v0^2 sin^2(theta) / (2g)\n- Jangkauan mendatar: x_max = v0^2 sin(2theta) / g",
                    'objectives' => 'Memahami hubungan sudut elevasi, kecepatan awal, massa, gesekan, dan gravitasi terhadap gerak benda serta komponen vektor gaya.',
                    'instructions' => 'Atur nilai kecepatan awal, sudut elevasi, massa, dan koefisien gesek; amati lintasan 3D serta panjang panah vektor gaya secara real-time.',
                    'simulation_type' => 'mechanics-3d',
                ],
                [
                    'title' => 'Listrik & Magnet (Medan Magnet & Gaya Lorentz)',
                    'description' => 'Visualisasi garis medan magnet di sekitar penghantar berarus, kaidah tangan kanan 3D, dan lintasan heliks muatan.',
                    'content' => "Konsep inti: arah medan magnet dan gaya Lorentz pada partikel bermuatan atau kawat berarus dalam medan magnet.\n\nRumus inti:\n- Gaya Lorentz: F = q(v x B)\n- Gaya pada kawat berarus: F = B I L sin(theta)",
                    'objectives' => 'Menentukan arah medan magnet dan gaya Lorentz pada partikel bermuatan atau kawat berarus dalam medan magnet.',
                    'instructions' => 'Ubah arah dan besar arus listrik, kerapatan fluks magnet, serta jenis muatan (+q atau -q), lalu amati lintasan partikel 3D.',
                    'simulation_type' => 'electromagnetism-3d',
                ],
                [
                    'title' => 'Gelombang & Optik (Lensa, Cermin, & Interferensi)',
                    'description' => 'Simulasi pembentukan bayangan 3D pada lensa/cermin lengkung serta pola interferensi celah ganda.',
                    'content' => "Konsep inti: letak dan sifat bayangan berdasarkan jarak benda dan fokus, serta pola terang-gelap gelombang cahaya.\n\nRumus inti:\n- Persamaan lensa tipis: 1/f = 1/s + 1/s'\n- Interferensi konstruktif: d sin(theta) = n lambda",
                    'objectives' => 'Menganalisis letak dan sifat bayangan berdasarkan jarak benda dan fokus, serta pola terang-gelap gelombang cahaya.',
                    'instructions' => 'Geser posisi benda atau ubah jarak fokus serta panjang gelombang, lalu perhatikan berkas sinar istimewa dan pola interferensi.',
                    'simulation_type' => 'optics-waves-3d',
                ],
                [
                    'title' => 'Tata Surya & Astrofisika (Orbit, Gravitasi, & Gerhana)',
                    'description' => 'Simulasi orbit benda langit, kemiringan sumbu rotasi, fase bulan, dan geometri bayangan gerhana dalam ruang 3D.',
                    'content' => "Konsep inti: hukum gravitasi universal, dinamika orbit, serta posisi relatif Matahari, Bumi, dan Bulan saat gerhana.\n\nRumus inti:\n- Hukum Gravitasi Newton: F = G m1 m2 / r^2",
                    'objectives' => 'Memahami hukum gravitasi universal, dinamika orbit, serta posisi relatif Matahari, Bumi, dan Bulan saat gerhana.',
                    'instructions' => 'Sesuaikan kecepatan simulasi, pilih sudut pandang orbit, dan amati perubahan fase Bulan serta kerucut umbra/penumbra.',
                    'simulation_type' => 'astronomy-3d',
                ],
            ],
            'kimia' => [
                [
                    'title' => 'Struktur Atom & Sistem Periodik (Orbital 3D & Tren Periodik)',
                    'description' => 'Visualisasi bentuk 3D orbital atom (s, p, d) dan perbandingan jari-jari atom berdasarkan konfigurasi elektron.',
                    'content' => "Konsep inti: bilangan kuantum (n, l, m, s), aturan Aufbau, dan tren jari-jari atom.\n\nHubungan penting:\n- Bilangan kuantum dan konfigurasi elektron menentukan bentuk awan probabilitas orbital.\n- Konfigurasi elektron digunakan untuk membandingkan tren keperiodikan unsur.",
                    'objectives' => 'Mengaitkan bilangan kuantum dan konfigurasi elektron dengan bentuk awan probabilitas orbital serta tren keperiodikan unsur.',
                    'instructions' => 'Pilih nomor atom atau jenis orbital, aktifkan mode irisan bila perlu, dan bandingkan ukuran relatif atom.',
                    'simulation_type' => 'atomic-orbitals-3d',
                ],
                [
                    'title' => 'Ikatan & Geometri Molekul (Teori VSEPR & Kepolaran)',
                    'description' => 'Eksplorasi geometri molekul 3D, sudut ikatan, pasangan elektron bebas (PEB), dan kepolaran molekul.',
                    'content' => "Konsep inti: tolakan domain elektron PEB-PEB > PEB-PEI > PEI-PEI serta simetri momen dipol.\n\nHubungan penting:\n- Jumlah pasangan elektron ikatan (PEI) dan pasangan elektron bebas (PEB) menentukan geometri dan sudut ikatan.\n- Simetri momen dipol menentukan kepolaran molekul.",
                    'objectives' => 'Memprediksi bentuk molekul dan sudut ikatan berdasarkan domain elektron serta menentukan kepolaran molekul.',
                    'instructions' => 'Atur jumlah pasangan elektron ikatan (PEI) dan PEB di sekitar atom pusat, lalu amati perubahan sudut dan momen dipol.',
                    'simulation_type' => 'molecular-geometry-3d',
                ],
                [
                    'title' => 'Kimia Organik & Kristalografi (Konformasi, Kiralitas, & Sel Satuan)',
                    'description' => 'Visualisasi konformasi sikloheksana (chair/boat), isomer optik/kiralitas, dan struktur sel satuan kristal 3D.',
                    'content' => "Konsep inti: posisi aksial-ekuatorial, enantiomer, dan geometri sel satuan kristal.\n\nHubungan penting:\n- Konformer sikloheksana memiliki kestabilan yang dipengaruhi posisi aksial dan ekuatorial.\n- Pusat kiral menghasilkan molekul yang dapat dibedakan melalui bayangan cerminnya.",
                    'objectives' => 'Membedakan kestabilan konformer, mengenali pusat kiral, dan memahami susunan partikel pada sel satuan kristal.',
                    'instructions' => 'Putar sudut konformasi, uji bayangan cermin molekul kiral, atau alihkan tipe sel satuan kristal untuk mengamati susunan atom.',
                    'simulation_type' => 'organic-crystal-3d',
                ],
                [
                    'title' => 'Kinetika & Kesetimbangan Kimia (Tumbukan & Asas Le Chatelier)',
                    'description' => 'Simulasi tumbukan partikel 3D dengan energi aktivasi serta pergeseran kesetimbangan saat kondisi sistem diubah.',
                    'content' => "Konsep inti: teori tumbukan efektif, energi aktivasi (Ea), dan pergeseran kesetimbangan.\n\nHubungan penting:\n- Suhu, konsentrasi, tekanan/volume, dan katalis memengaruhi laju reaksi.\n- Perubahan kondisi sistem dapat menggeser komposisi kesetimbangan dinamis.",
                    'objectives' => 'Menganalisis pengaruh suhu, konsentrasi, tekanan/volume, dan katalis terhadap laju reaksi dan kesetimbangan dinamis.',
                    'instructions' => 'Ubah suhu, konsentrasi, atau tambahkan katalis, lalu amati frekuensi tumbukan efektif dan komposisi partikel reaktan/produk.',
                    'simulation_type' => 'kinetics-equilibrium-3d',
                ],
            ],
            'biologi' => [
                [
                    'title' => 'Biologi Sel & Molekuler (Organel Sel 3D, DNA, & Sintesis Protein)',
                    'description' => 'Eksplorasi struktur sel hewan dan tumbuhan (exploded view), heliks ganda DNA, serta alur ekspresi genetik dalam 3D.',
                    'content' => "Konsep inti: fungsi organel sel, pasangan basa nitrogen, serta transkripsi dan translasi.\n\nHubungan penting:\n- Struktur dan fungsi organel mendukung kerja sel eukariotik.\n- Informasi genetik mengalir melalui proses transkripsi dan translasi.",
                    'objectives' => 'Mengidentifikasi fungsi organel sel eukariotik serta memahami struktur DNA dan tahapan sintesis protein.',
                    'instructions' => 'Gunakan mode exploded view atau hotspot pada organel dan jalankan tahapan proses molekuler untuk mengamati perannya.',
                    'simulation_type' => 'cell-molecular-3d',
                ],
                [
                    'title' => 'Anatomi & Fisiologi Manusia (Sirkulasi, Respirasi, & Sistem Organ)',
                    'description' => 'Pengamatan 3D sistem peredaran darah (jantung & pembuluh), pernapasan hingga alveolus, serta koordinasi/ekskresi organ.',
                    'content' => "Konsep inti: siklus jantung dan katup, difusi gas di alveolus, serta integrasi sistem organ.\n\nHubungan penting:\n- Aliran darah mengangkut zat melalui jantung dan pembuluh.\n- Pertukaran gas di alveolus mendukung respirasi dan koordinasi sistem organ.",
                    'objectives' => 'Menelusuri mekanisme kerja organ dan aliran zat/gas pada sistem fisiologis manusia.',
                    'instructions' => 'Aktifkan mode cutaway/X-ray, sesuaikan laju/parameter simulasi, dan telusuri jalur aliran pada struktur organ.',
                    'simulation_type' => 'human-anatomy-3d',
                ],
                [
                    'title' => 'Botani & Ekologi (Anatomi Daun, Stomata, & Siklus Biogeokimia)',
                    'description' => 'Visualisasi sayatan 3D jaringan daun, mekanisme buka-tutup stomata, dan siklus biogeokimia dalam ekosistem.',
                    'content' => "Konsep inti: jaringan palisade/spons, stomata, fotosintesis, dan siklus biogeokimia.\n\nHubungan penting:\n- Jaringan daun mendukung fotosintesis dan transpirasi.\n- Faktor lingkungan memengaruhi respons stomata dan perputaran unsur dalam ekosistem.",
                    'objectives' => 'Menghubungkan struktur jaringan tumbuhan dengan fotosintesis/transpirasi serta menganalisis perputaran unsur dalam ekosistem.',
                    'instructions' => 'Ubah intensitas cahaya atau faktor lingkungan dan pilih lapisan siklus untuk mengamati respons jaringan maupun ekosistem.',
                    'simulation_type' => 'botany-ecology-3d',
                ],
            ],
        ];

        foreach ($catalog as $laboratorySlug => $materials) {
            $laboratory = Laboratory::query()->where('slug', $laboratorySlug)->firstOrFail();

            foreach ($materials as $catalogItem) {
                $material = Material::query()->updateOrCreate(
                    [
                        'laboratory_id' => $laboratory->id,
                        'title' => $catalogItem['title'],
                    ],
                    [
                        'description' => $catalogItem['description'],
                        'content' => $catalogItem['content'],
                    ],
                );

                Experiment::query()->updateOrCreate(
                    ['simulation_type' => $catalogItem['simulation_type']],
                    [
                        'laboratory_id' => $laboratory->id,
                        'material_id' => $material->id,
                        'title' => $catalogItem['title'],
                        'description' => $catalogItem['description'],
                        'objectives' => $catalogItem['objectives'],
                        'instructions' => $catalogItem['instructions'],
                    ],
                );
            }
        }
    }
}
