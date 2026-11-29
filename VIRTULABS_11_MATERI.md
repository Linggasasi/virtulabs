# Panduan Maksimalkan 11 Lab 3D, Ilustrasi, Hugeicons & Sidebar Scroll — VirtuLabs

Dokumen ini menjadi panduan teknis bagi agen AI untuk menyempurnakan seluruh 11 materi di **VirtuLabs** agar:
1. Setiap materi memiliki **simulasi 3D interaktif spesifik** di ruang lab (`resources/js/virtulab.js` / modul 3D terkait).
2. Setiap kartu di dashboard memiliki **ilustrasi `.vl-lab-illustration` unik per materi** (bukan sekadar ilustrasi umum per mata pelajaran).
3. Seluruh ikon `<i class="vl-icon ...">` di `<nav class="vl-nav">` menggunakan **Hugeicons** (`icon-[hugeicons--...]`) sesuai dengan topik dan menu.
4. `<aside class="vl-sidebar is-ready" id="vlSidebar">` dapat di-**scroll secara vertikal** dengan nyaman saat daftar 11 lab melebihi tinggi layar.

---

## 1. Pemetaan Simulasi 3D, Ilustrasi `.vl-lab-illustration` & Ikon Hugeicons (11 Materi)

| No | Slug (`simulation_type`) | Materi | Ikon Hugeicons (`nav` & menu) | Fokus Ilustrasi Kartu (`.vl-lab-illustration`) | Fokus Simulasi 3D Interaktif |
|---|---|---|---|---|---|
| 1 | `mechanics-3d` | Mekanika & Gerak | `icon-[hugeicons--rocket-01]` | Lintasan parabola + bidang miring + vektor gaya | Proyektil 3D, bidang miring, bandul, & panah vektor gaya real-time |
| 2 | `electromagnetism-3d` | Listrik & Magnet | `icon-[hugeicons--magnet-01]` | Kawat berarus + cincin medan magnet + lintasan heliks | Garis medan magnet konsentris, kaidah tangan kanan 3D, & gerak heliks muatan |
| 3 | `optics-waves-3d` | Gelombang & Optik | `icon-[hugeicons--glasses]` / `icon-[hugeicons--focus-point]` | Lensa/cermin + berkas sinar + pola interferensi | Sinar istimewa lensa/cermin 3D, pembentukan bayangan, & celah ganda |
| 4 | `astronomy-3d` | Tata Surya & Astrofisika | `icon-[hugeicons--planet-01]` | Orbit elips + planet/bulan + kerucut bayangan | Sistem Matahari–Bumi–Bulan 3D, orbit, fase bulan, & umbra/penumbra |
| 5 | `atomic-orbitals-3d` | Struktur Atom & Sistem Periodik | `icon-[hugeicons--atom-01]` | Inti atom + cuping orbital ($s/p/d$) + awan elektron | Visualisasi orbital $s, p, d$ 3D, mode irisan, & perbandingan jari-jari atom |
| 6 | `molecular-geometry-3d` | Ikatan & Geometri Molekul | `icon-[hugeicons--molecule]` / `icon-[hugeicons--hexagon-01]` | Atom pusat + ikatan 3D + lobus PEB | Geometri VSEPR 3D (linear, trigonal, tetrahedral, bengkok, piramida), sudut & dipol |
| 7 | `organic-crystal-3d` | Kimia Organik & Kristalografi | `icon-[hugeicons--cubes]` / `icon-[hugeicons--diamond-01]` | Cincin sikloheksana (*chair/boat*) + kisi sel satuan kristal | Konformasi sikloheksana 3D, cermin kiralitas, & sel satuan kristal (SC/BCC/FCC) |
| 8 | `kinetics-equilibrium-3d` | Kinetika & Kesetimbangan Kimia | `icon-[hugeicons--flask-conical]` | Wadah partikel + tumbukan berenergi + kurva aktivasi | Tumbukan partikel 3D, ambang energi aktivasi, katalis, & kesetimbangan dinamis |
| 9 | `cell-molecular-3d` | Biologi Sel & Molekuler | `icon-[hugeicons--dna-01]` | *Exploded* organel sel + heliks ganda DNA | Sel hewan/tumbuhan (*exploded view*), *hotspot* organel, DNA & sintesis protein |
| 10 | `human-anatomy-3d` | Anatomi & Fisiologi Manusia | `icon-[hugeicons--heart-check]` / `icon-[hugeicons--lungs]` | Jantung/alveolus + aliran sirkulasi/respirasi | Model organ 3D (jantung/paru/sistem organ), mode *cutaway/X-ray*, & aliran zat |
| 11 | `botany-ecology-3d` | Botani & Ekologi | `icon-[hugeicons--leaf-01]` | Sayatan jaringan daun + stomata + siklus ekosistem | Penampang daun 3D, mekanisme buka-tutup stomata, & siklus biogeokimia |

> **Catatan Ikon Hugeicons:** Sesuaikan nama kelas `icon-[hugeicons--...]` dengan daftar ikon yang tersedia di `@iconify-json/hugeicons` pada proyek (misalnya `icon-[hugeicons--atom-01]`, `icon-[hugeicons--flask-conical]`, `icon-[hugeicons--dna-01]`, `icon-[hugeicons--rocket-01]`, `icon-[hugeicons--magnet-01]`, `icon-[hugeicons--planet-01]`, `icon-[hugeicons--cubes]`, `icon-[hugeicons--leaf-01]`, `icon-[hugeicons--heart-check]`, `icon-[hugeicons--layers-01]`, `icon-[hugeicons--home-01]`, `icon-[hugeicons--video-01]`).

---

## 2. Spesifikasi Visual `.vl-lab-illustration` per Materi

Setiap kartu di `resources/views/virtulab/dashboard.blade.php` harus memiliki kelas unik berbasis slug, misalnya:
`<div class="vl-lab-illustration illustration-{{ $item['slug'] }}" aria-hidden="true">...</div>`

Aturan visual:
- Jangan lagi menyamakan semua kartu Fisika hanya dengan satu ilustrasi balok/bola, dan jangan menyamakan semua kartu Kimia hanya dengan satu ilustrasi gelas kimia/botol.
- Buat komposisi elemen visual/SVG/CSS yang **khas untuk masing-masing dari 11 slug** agar siswa bisa langsung mengenali topiknya sekilas.
- Jaga agar tinggi ilustrasi tetap seragam di grid kartu sehingga tata letak baris kartu tetap rata dan rapi.

---

## 3. Spesifikasi Scroll Vertikal pada `<aside class="vl-sidebar is-ready" id="vlSidebar">`

Masalah yang terlihat pada tangkapan layar: daftar item di sidebar terpotong di bagian bawah dan tidak bisa di-scroll vertikal saat daftar 11 materi ditampilkan.

Standar perbaikan layout & CSS sidebar:
1. `<aside class="vl-sidebar ...">` harus memiliki batasan tinggi viewport (`height: 100vh; max-height: 100dvh; position: sticky; top: 0;` atau `position: fixed; top: 0; bottom: 0;`) dan `display: flex; flex-direction: column; overflow: hidden;` pada wadah luarnya.
2. Area navigasi di dalamnya (`<nav class="vl-nav">` atau pembungkus menu di bawah header brand) harus memiliki:
   - `flex: 1 1 auto; min-height: 0;`
   - `overflow-y: auto; overflow-x: hidden;`
   - `-webkit-overflow-scrolling: touch;`
3. Pastikan tidak ada properti `overflow: hidden` pada `<nav class="vl-nav">` atau elemen pembungkus langsung daftar link di dalam sidebar, dan footer sidebar (jika ada) memakai `flex-shrink: 0` agar tidak menindih atau mengunci scroll daftar lab.

---

## 4. Spesifikasi Simulasi 3D untuk Semua 11 Materi

Pada halaman lab (`resources/views/virtulab/lab.blade.php` dan `resources/js/virtulab.js` / modul 3D):
- Setiap `simulation_type` dari ke-11 materi harus memiliki **renderer / scene 3D tersendiri** (bukan fallback generik yang sama untuk beberapa materi berbeda).
- Setiap scene 3D harus mendukung:
  - Interaksi kamera standar (`orbit` / `drag` rotasi, `zoom`, dan tombol `reset`).
  - Minimal 2–3 kontrol parameter interaktif yang memengaruhi objek/animasi 3D secara langsung.
  - Panel hasil/metrik pengamatan yang diperbarui saat parameter berubah atau simulasi dijalankan.