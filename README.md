# VirtuLabs

Virtual Laboratory adalah aplikasi Laravel untuk mendukung pembelajaran Fisika, Kimia, dan Biologi melalui katalog laboratorium kelas virtual.

## Teknologi

- Laravel 13 dan PHP 8.3+
- Blade, Tailwind CSS 4, dan JavaScript
- PostgreSQL

## Menyiapkan aplikasi

1. Pasang dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Buat konfigurasi lokal dan application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Isi konfigurasi PostgreSQL di `.env`. Buat database `virtulabs` dan role aplikasi non-superuser `virtulabs_app` dengan `LOGIN`, hak `CONNECT` pada database, serta hak `USAGE` dan `CREATE` pada schema `public`. Isi password role hanya di `.env`; jangan commit file tersebut.

4. Buat schema dan katalog laboratorium resmi:

   ```bash
   php artisan migrate --seed
   ```

   Seeder hanya menambahkan tiga kategori Fisika, Kimia, dan Biologi jika belum ada. Seeder tidak membuat akun atau aktivitas pembelajaran contoh. Hindari `migrate:fresh` pada database yang berisi data.

5. Build asset dan jalankan aplikasi:

   ```bash
   npm run build
   php artisan serve
   ```

   Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Akun dan role

Registrasi publik membuat akun siswa. Untuk memberi role administrator kepada akun yang sudah terdaftar, jalankan:

```bash
php artisan users:assign-role nama@contoh.com admin
```

Role yang didukung adalah `admin` dan `student`. Perintah ini tidak membuat akun atau mengubah password. Administrator terakhir tidak dapat diturunkan rolenya. Login menggunakan halaman `/login`; dashboard dialihkan sesuai role.

## Dashboard dan konten pembelajaran

Administrator dapat mengelola akun di `/admin/users`, menambah dan memperbarui materi di `/admin/materials`, serta mengelola panduan eksperimen di `/admin/experiments`. Penghapusan konten tidak disediakan agar riwayat pembelajaran yang sudah tercatat tidak hilang. Siswa melihat progres pada dashboard dan dapat membuka materi serta panduan melalui halaman laboratorium.

## AI Pendamping Praktik

AI tersedia melalui tombol mengambang pada halaman simulasi Physics, Chemistry, dan Electrical untuk akun Student. Sesi praktik dibuat saat siswa pertama kali membuka simulasi, digunakan kembali setelah refresh atau login ulang, dan kuota tiga pertanyaan hanya dimulai ulang melalui tindakan **Mulai sesi praktik baru**. Sesi video call tidak memengaruhi sesi maupun kuota AI.

Integrasi menggunakan endpoint chat-completions yang kompatibel dengan OpenAI. Secara default AI tidak aktif. Untuk mengaktifkannya, isi `AI_API_KEY` dan `AI_MODEL` di `.env`, lalu atur `AI_PRACTICE_ENABLED=true`. `AI_BASE_URL` dapat diarahkan ke endpoint kompatibel lain; `AI_SCOPE_MODEL` opsional dan secara default memakai model yang sama. Jangan commit API key. Model klasifikasi topik dipanggil sebelum model jawaban; pertanyaan di luar cakupan memakai satu panggilan, sedangkan pertanyaan dalam cakupan memakai tiga panggilan (klasifikasi, jawaban, dan verifikasi jawaban). Tidak ada retry otomatis. Jika provider gagal, percakapan dan kuota tidak disimpan/dikurangi.

Konteks diambil dari konten teori, tujuan, konsep, rumus, langkah, catatan simulasi, dan panduan UI yang ditampilkan pada modul aktif. Nama, email, password, token, dan data student lain tidak dikirim ke provider. Riwayat dan penggunaan disimpan di database terikat pada pemilik serta sesi praktik; endpoint menolak akses lintas student. Riwayat percakapan sesi sebelumnya dihapus saat siswa secara eksplisit memulai sesi baru. Terapkan kebijakan privasi provider sebelum mengaktifkan layanan untuk pengguna.

## Pretest, posttest, dan token AI

Administrator mengelola pertanyaan pilihan ganda resmi di `/admin/assessments`, dengan empat pilihan dan kunci jawaban untuk tiap modul serta tahap. Siswa menerima soal tanpa kunci; skor dihitung server-side dan nilai terbaik disimpan. Posttest mensyaratkan pretest dan tindakan **Selesai Praktikum & Lanjut Posttest**. Nilai sempurna pada kedua tahap memberi satu token global per siswa per modul.

Token global digunakan setelah kuota tiga pertanyaan pada sesi AI aktif habis dan dapat dipakai pada modul lain. Token hanya dipotong setelah jawaban AI atau penolakan scope guard diproses; kegagalan provider tidak mengurangi token. Tidak ada soal evaluasi contoh yang disemai otomatis. Sebelum menambahkan bank soal resmi melalui editor administrator, evaluasi ditandai belum tersedia dan simulasi tetap dapat digunakan.

## Video call

Pengguna yang sudah masuk dapat membuka ruang umum dari navigasi atau ruang khusus dari halaman simulasi Physics, Chemistry, dan Electrical. Admin memulai sesi sebagai Tutor / Specialist; akun Student hanya dapat bergabung ke sesi aktif. Sesi disimpan di database, memakai UUID room yang berbeda untuk setiap sesi dan subject, dan dapat diakhiri oleh admin yang memulainya.

Prototype menggunakan Jitsi Meet publik (`meet.jit.si`) tanpa API key secara default. Login VirtuLabs dan nama room acak tidak membatasi akses di layanan Jitsi publik; jangan gunakan konfigurasi ini untuk percakapan privat. Untuk kontrol akses, atur JaaS dengan `JITSI_DOMAIN=8x8.vc`, `JITSI_APP_ID` (ID aplikasi, dengan atau tanpa awalan `vpaas-magic-cookie-`), dan `JITSI_KEY_ID`, simpan private key di luar repository lalu isi `JITSI_PRIVATE_KEY_PATH` (atau `JITSI_PRIVATE_KEY` dengan newline yang di-escape), dan aktifkan `JITSI_JWT_ENABLED=true`. JWT diterbitkan oleh server untuk satu room; hanya akun Admin yang tervalidasi sebagai Tutor memperoleh claim moderator. Private key tidak pernah dikirim ke browser. Masa berlaku token dapat diatur melalui `JITSI_TOKEN_TTL_SECONDS`.

## Pengujian

```bash
php artisan test
```

Test suite menggunakan database SQLite in-memory agar tidak mengubah data PostgreSQL lokal.
