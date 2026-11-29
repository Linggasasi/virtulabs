---
name: virtulabs-11-materials
description: Otomatis men-generate, menyinkronkan, dan memvalidasi 11 materi sains (Fisika, Kimia, Biologi) pada VirtuLabs — mencakup VirtuLabCatalog, tampilan dashboard & sidebar Blade, serta seeder database Material dan Experiment. Gunakan skill ini setiap kali diminta melengkapi, memperbarui, atau meng-generate 11 materi dari VIRTULABS_11_MATERI.md.
---

# VirtuLabs 11 Materials Auto-Generator Skill

Skill ini menginstruksikan agen AI untuk **langsung mengeksekusi perubahan kode** (bukan sekadar menjelaskan) agar seluruh lapisan aplikasi VirtuLabs menampilkan dan menyimpan **11 materi** dari `VIRTULABS_11_MATERI.md`.

## Daftar 11 Slug Wajib (`MODULE_SLUGS` / `simulation_type`)
1. `mechanics-3d` (Fisika — `fisika`)
2. `electromagnetism-3d` (Fisika — `fisika`)
3. `optics-waves-3d` (Fisika — `fisika`)
4. `astronomy-3d` (Fisika — `fisika`)
5. `atomic-orbitals-3d` (Kimia — `kimia`)
6. `molecular-geometry-3d` (Kimia — `kimia`)
7. `organic-crystal-3d` (Kimia — `kimia`)
8. `kinetics-equilibrium-3d` (Kimia — `kimia`)
9. `cell-molecular-3d` (Biologi — `biologi`)
10. `human-anatomy-3d` (Biologi — `biologi`)
11. `botany-ecology-3d` (Biologi — `biologi`)

---

## Alur Eksekusi Otomatis (Wajib Dijalankan Berurutan)

### Langkah 1: Perbarui `app/Services/VirtuLabCatalog.php`
1. Baca spesifikasi lengkap dari `VIRTULABS_11_MATERI.md`.
2. Perbarui `VirtuLabCatalog::MODULE_SLUGS` agar memuat tepat ke-11 slug di atas.
3. Perbarui `VirtuLabCatalog::all()` agar mengembalikan 11 entri dengan kunci lengkap:
   `slug`, `name`, `subject`, `eyebrow`, `short`, `duration`, `level`, `accent`, `objective`, `theory`, `concepts`, `formulas`, `steps`, `safety`.
4. Pastikan `VirtuLabCatalog::practiceContext(string $slug)` tetap mengembalikan struktur konteks penuh untuk ke-11 slug tersebut.

### Langkah 2: Perbarui Tampilan Dashboard & Sidebar Blade
Periksa dan perbarui file Blade agar tidak lagi menampilkan angka statis `03` / `03 LABS` atau mengecek slug lama (`physics`, `chemistry`, `electrical`):
1. **`resources/views/virtulab/dashboard.blade.php`:**
   - Hitung jumlah modul secara dinamis dari `$labs` (misalnya `count($labs)` dengan format dua digit `str_pad((string) count($labs), 2, '0', STR_PAD_LEFT)` -> `11` dan `11 LABS`).
   - Pastikan seluruh 11 item pada `$labs` dirender menjadi kartu laboratorium tanpa pemotongan (`slice`/`take`).
   - Petakan ilustrasi kartu berdasarkan `$item['subject']` (`Fisika`, `Kimia`, `Biologi`) alih-alih slug lama.
2. **`resources/views/virtulab/layout.blade.php`:**
   - Pastikan navigasi sidebar me-render seluruh 11 item `$labs` dengan ikon yang sesuai dengan `$item['subject']` (`Fisika`, `Kimia`, `Biologi`).
3. **`resources/views/virtulab/lab.blade.php` (dan controller terkait di `app/Http/Controllers/`):**
   - Pastikan rute `/virtulab/lab/{slug}` menerima seluruh 11 slug tanpa fallback ke 3 modul lama.

### Langkah 3: Sinkronkan Seeder Database (`Material` & `Experiment`)
1. Buat atau perbarui `database/seeders/MaterialAndExperimentSeeder.php`:
   - Ambil referensi `Laboratory` berdasarkan slug `fisika`, `kimia`, dan `biologi` (panggil `LaboratorySeeder` terlebih dahulu jika belum ada).
   - Gunakan `Material::updateOrCreate(['laboratory_id' => $lab->id, 'title' => ...], [...])` untuk menyimpan ke-11 materi (`description`, `content`).
   - Gunakan `Experiment::updateOrCreate(['simulation_type' => $slug], [...])` untuk menautkan setiap eksperimen ke `laboratory_id` dan `material_id` beserta `title`, `description`, `objectives`, dan `instructions`.
2. Panggil `MaterialAndExperimentSeeder::class` di dalam `database/seeders/DatabaseSeeder.php`.

### Langkah 4: Verifikasi & Pembersihan Cache
1. Jalankan `php artisan db:seed --class=MaterialAndExperimentSeeder` (atau `php artisan migrate:fresh --seed` jika di lingkungan lokal pengembangan yang aman).
2. Jalankan `php artisan optimize:clear` agar route, config, dan compiled Blade views langsung memuat 11 materi.
3. Jalankan test suite (`php artisan test`) atau perbarui test terkait (`DatabaseSeederTest`, `DomainRelationshipsTest`, dan test fitur `/virtulab`) untuk memastikan `count($labs) === 11`, `Material::count() === 11`, dan `Experiment::count() === 11`.