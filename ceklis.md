# Ceklis Pengerjaan Proyek UAS Rekayasa Web — KlinikQ

Acuan: [perencanaan.md](perencanaan.md)
Proyek: `uas_rekayasaweb_251011701031` (Tema NIM digit terakhir **1**: **KlinikQ — Sistem Reservasi Poliklinik**)

---

## Tahap 1: Setup Proyek & Fondasi Basis Data

### 1.1 Inisialisasi Proyek & Lingkungan
- [x] Membuat proyek Laravel `uas_rekayasaweb_251011701031`
- [x] Mengonfigurasi `.env` untuk koneksi database MySQL / MariaDB
- [x] Menyiapkan aset frontend (Blade, Bootstrap, JavaScript `fetch` / Axios)
- [x] Menyiapkan struktur folder sesuai rencana (`app/Http/Controllers`, `Middleware`, `Requests`, `Resources`, `Models`, `docs/`, `resources/views/{layouts,admin,pasien,reservasis}`, `tests/{Feature,Unit}`)

### 1.2 Migration Basis Data (6 Tabel Utama)
- [x] Tabel `users` (`id`, `name`, `email` UNIQUE, `password`, `role` [`admin`/`pasien`], `email_verified_at`, `remember_token`, timestamps)
- [x] Tabel `polis` (`id`, `nama_poli`, `deskripsi`, timestamps)
- [x] Tabel `dokters` (`id`, `poli_id` FK -> `polis.id`, `nama_dokter`, `spesialisasi`, `no_telepon`, timestamps)
- [x] Tabel `jadwal_dokters` (`id`, `dokter_id` FK -> `dokters.id`, `tanggal`, `jam_mulai`, `jam_selesai`, `kuota_pasien` UNSIGNED INT, timestamps)
- [x] Tabel `pasiens` (`id`, `user_id` FK UNIQUE -> `users.id`, `no_identitas` UNIQUE, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_telepon`, timestamps)
- [x] Tabel `reservasis` (`id`, `pasien_id` FK -> `pasiens.id`, `jadwal_dokter_id` FK -> `jadwal_dokters.id`, `nomor_antrian` UNSIGNED INT, `keluhan`, `surat_rujukan`, `status` [`menunggu`, `dikonfirmasi`, `selesai`, `batal`], timestamps)
- [x] Menerapkan aturan pencegahan pemesanan slot ganda pada `reservasis` (transaksi + `lockForUpdate` sehingga slot dari reservasi `batal` dapat dipakai kembali)

### 1.3 Model Eloquent, Relasi, Seeder & ERD
- [x] Model `User` (`$fillable`, `hasOne(Pasien::class)`)
- [x] Model `Poli` (`$fillable`, `hasMany(Dokter::class)`)
- [x] Model `Dokter` (`$fillable`, `belongsTo(Poli::class)`, `hasMany(JadwalDokter::class)`)
- [x] Model `JadwalDokter` (`$fillable`, `belongsTo(Dokter::class)`, `hasOne(Reservasi::class)`)
- [x] Model `Pasien` (`$fillable`, `belongsTo(User::class)`, `hasMany(Reservasi::class)`)
- [x] Model `Reservasi` (`$fillable`, `belongsTo(Pasien::class)`, `belongsTo(JadwalDokter::class)`)
- [x] Menggunakan eager loading (mis. `Reservasi::with(['pasien.user', 'jadwalDokter.dokter.poli'])`) untuk mencegah N+1 query
- [x] Membuat Seeder data awal (akun Admin, akun Pasien, data poli, dokter, jadwal dokter, dan sampel reservasi)
- [x] Menjalankan migration dan seeder tanpa error
- [x] Membuat gambar ERD visual dan menyimpannya di `docs/erd-klinikq.png`

---

## Tahap 2: Autentikasi, Otorisasi, dan Keamanan

- [x] Fitur registrasi pasien (otomatis terhubung dengan role `pasien` dan data `pasiens`)
- [x] Fitur login dan logout menggunakan Laravel Authentication
- [x] Password disimpan menggunakan hash Laravel
- [x] Rate limiting / throttle pada proses login
- [x] Middleware role untuk memisahkan akses `admin` dan `pasien`
- [x] Route yang tidak sesuai role ditolak dengan respons HTTP `403`
- [x] Seluruh form menggunakan token `@csrf`
- [x] Output tampilan Blade menggunakan `{{ }}` untuk mencegah XSS
- [x] Seluruh query menggunakan Eloquent / Query Builder dengan parameter binding
- [x] Pembatasan kepemilikan data: pasien hanya dapat melihat dan membatalkan reservasi miliknya sendiri serta mengelola profilnya sendiri

---

## Tahap 3: Tampilan, CRUD, Aturan Bisnis, & Upload Surat Rujukan

### 3.1 Layout & 10 Halaman Utama
- [x] Layout utama Blade + Bootstrap (`resources/views/layouts/`)
- [x] 1. Halaman login
- [x] 2. Halaman registrasi pasien
- [x] 3. Dashboard admin (ringkasan jumlah pasien, dokter, poli, jadwal, dan reservasi)
- [x] 4. Dashboard pasien
- [x] 5. Halaman data poli
- [x] 6. Halaman data dokter
- [x] 7. Halaman jadwal dokter
- [x] 8. Halaman daftar dan formulir reservasi
- [x] 9. Halaman detail reservasi
- [x] 10. Halaman profil pengguna

### 3.2 Fitur Admin
- [x] CRUD data poli
- [x] CRUD data dokter
- [x] CRUD jadwal dokter serta pengaturan `kuota_pasien`
- [x] Melihat seluruh reservasi
- [x] Mengubah status reservasi sesuai alur (`menunggu` -> `dikonfirmasi` -> `selesai` atau `batal`)
- [x] Melihat dan mengelola data pasien

### 3.3 Fitur Pasien
- [x] Melihat daftar poli, dokter, dan jadwal praktik yang tersedia
- [x] Membuat reservasi pada jadwal yang tersedia (mengisi keluhan dan surat rujukan opsional)
- [x] Melihat riwayat dan status reservasi milik sendiri
- [x] Membatalkan reservasi milik sendiri yang masih berstatus `menunggu`
- [x] Melihat dan mengubah profil sendiri

### 3.4 Aturan Bisnis Khusus KlinikQ (Server-Side)
- [x] Satu slot jadwal dokter tidak boleh dipesan ganda (validasi di sisi server)
- [x] Kuota pasien harian per dokter dibatasi sesuai `kuota_pasien`
- [x] Reservasi berstatus `batal` tidak dihitung sebagai pemakaian kuota
- [x] Alur status terkontrol: `menunggu` -> `dikonfirmasi` -> `selesai`, atau `menunggu` -> `batal` sesuai hak akses
- [x] Penyimpanan reservasi menggunakan `DB::transaction()` dan `lockForUpdate()` untuk mencegah race condition

### 3.5 Validasi Form & Upload Surat Rujukan
- [x] Aturan validasi `surat_rujukan`: `nullable`, `file`, `mimes:pdf,jpg,jpeg`, `max:2048` (maks 2 MB)
- [x] Pesan validasi berbahasa Indonesia
- [x] Nama file dibuat unik melalui Laravel Storage dan disimpan di **disk privat**
- [x] Unduh/lihat file hanya dapat diakses oleh pasien pemilik reservasi atau admin berwenang
- [x] File surat rujukan lama dihapus otomatis saat file diganti atau reservasi dihapus

---

## Tahap 4: RESTful API & Integrasi Dashboard

### 4.1 Laravel Sanctum & API Resource
- [x] Konfigurasi Laravel Sanctum dan token autentikasi API
- [x] Prefiks route `/api/v1` pada `routes/api.php`
- [x] Membuat API Resource untuk format respons yang konsisten
- [x] Format JSON seragam (`success`, `message`, `data`)
- [x] Kode status HTTP tepat (`200`, `201`, `401`, `403`, `404`, `422`)

### 4.2 Daftar Endpoint API
- [x] `GET /api/v1/reservasis` (daftar reservasi dengan filter dan pagination)
- [x] `GET /api/v1/reservasis/{id}` (detail reservasi)
- [x] `POST /api/v1/reservasis` (membuat reservasi)
- [x] `PUT/PATCH /api/v1/reservasis/{id}` (mengubah data/status reservasi sesuai hak akses)
- [x] `DELETE /api/v1/reservasis/{id}` (menghapus/membatalkan sesuai aturan aplikasi)
- [x] `GET /api/v1/jadwal-dokters` (daftar jadwal dokter dan ketersediaan)
- [x] `GET /api/v1/dokters/{id}/jadwal` (daftar jadwal milik dokter tertentu)
- [x] `POST /api/v1/jadwal-dokters/{id}/reservasi` (memesan slot dan menjalankan validasi slot/kuota)

### 4.3 Integrasi Dashboard & Koleksi Postman
- [x] Halaman dashboard mengambil data dari API menggunakan `fetch`
- [x] Menampilkan indikator loading dan penanganan error pada dashboard
- [x] Menyiapkan koleksi Postman minimal **8 request** beserta contoh respons dan mengekspornya ke format JSON (`docs/KlinikQ.postman_collection.json`)

---

## Tahap 5: Pengujian, Debugging, Dokumentasi, Git & Deployment

### 5.1 Automated Testing (`php artisan test`)
- [x] Konfigurasi database testing dengan `RefreshDatabase`
- [x] Test 1: Login berhasil dan gagal
- [x] Test 2: Admin dapat mengakses halaman admin, sedangkan pasien ditolak (`403`)
- [x] Test 3: Pasien hanya dapat melihat reservasi miliknya sendiri
- [x] Test 4: Reservasi berhasil dibuat ketika slot dan kuota tersedia
- [x] Test 5: Sistem menolak reservasi ganda atau reservasi ketika kuota penuh
- [x] Test 6: Validasi surat rujukan menolak format atau ukuran yang tidak sesuai
- [x] Test 7: Endpoint API memberikan respons dan kode status yang tepat
- [x] Menjalankan `php artisan test` dan memastikan seluruh test lulus

### 5.2 Rencana Debugging (Minimal 3 Masalah Dicatat di `README.md`)
- [x] Menguji dan mencatat kasus 1: Reservasi ganda saat dua pasien memesan bersamaan (`DB::transaction`, `lockForUpdate`, validasi ulang)
- [x] Menguji dan mencatat kasus 2: Kuota terlampaui saat kuota hampir penuh (hitung reservasi aktif di server dalam transaksi)
- [x] Menguji dan mencatat kasus 3: Error saat upload surat rujukan (validasi file, disk privat, hak akses)
- [x] Mencatat gejala, penyebab, dan perbaikan aktual pada `README.md`

### 5.3 Git Workflow (Minimal 5 Commit Bermakna)
- [x] Inisialisasi repositori Git dan `.gitignore`
- [x] Commit 1: `init: membuat project Laravel KlinikQ`
- [x] Commit 2: `feat: membuat migration dan relasi database`
- [x] Commit 3: `feat: menambahkan autentikasi dan role`
- [x] Commit 4: `feat: membuat CRUD poli dokter dan jadwal`
- [x] Commit 5: `feat: menambahkan reservasi dan aturan bisnis`
- [x] Commit 6: `feat: menambahkan REST API dan integrasi dashboard`
- [x] Commit 7: `test: menambahkan automated test dan dokumentasi`
- [x] Push ke GitHub dan siapkan link repositori (`https://github.com/ainunnisa4678-cmd/ainunnisa_klinikqu`)

### 5.4 Deployment (Opsional / Jika Di-deploy)
- [ ] Menyiapkan hosting/VPS dengan versi PHP dan ekstensi yang sesuai
- [ ] Mengatur `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, database produksi)
- [ ] Menjalankan migration dan seeder produksi
- [ ] Mengoptimalkan konfigurasi dan memastikan permission `storage` serta `bootstrap/cache` writable
- [ ] Menguji login, reservasi, upload file, dan endpoint API setelah deployment
- [ ] Mencantumkan URL/domain aplikasi pada `README.md`

### 5.5 Dokumentasi & Luaran Pengumpulan UAS
- [x] Menyusun `README.md` (deskripsi, fitur, instalasi, akun uji Admin & Pasien, catatan debugging, info deployment)
- [x] Paket source code proyek Laravel lengkap
- [x] File ERD `docs/erd-klinikq.png`
- [ ] Screenshot migration, seeder, model, dan relasi
- [ ] Screenshot autentikasi dan pembatasan akses role
- [ ] Screenshot CRUD serta proses reservasi
- [ ] Screenshot validasi dan upload surat rujukan
- [x] File koleksi Postman JSON (`docs/KlinikQ.postman_collection.json`, 10 request) — screenshot UI Postman menyusul saat eksekusi manual
- [ ] Screenshot hasil `php artisan test`
- [ ] Link GitHub dan URL/domain aplikasi (jika sudah di-deploy)
- [ ] Dokumen laporan PDF sesuai ketentuan dosen
