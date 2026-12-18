# KlinikQ — Sistem Reservasi Poliklinik

Aplikasi web berbasis **Laravel** untuk mengelola reservasi layanan poliklinik. Dibuat untuk memenuhi proyek **UAS Rekayasa Web** (`uas_rekayasaweb_251011701031`, tema digit terakhir NIM **1**).

---

## Deskripsi & Fitur Utama

KlinikQ memiliki dua peran pengguna (**Admin** dan **Pasien**) dengan pembatasan hak akses berbasis middleware role.

### Fitur Admin
- Login dan logout dengan rate limiting.
- Dashboard ringkasan data (poli, dokter, jadwal, pasien, reservasi) yang terintegrasi dengan REST API (`/api/v1`).
- CRUD data **Poli**, **Dokter**, dan **Jadwal Dokter** beserta pengaturan kuota harian (`kuota_pasien`).
- Melihat seluruh reservasi dan memperbarui status sesuai alur bisnis (`menunggu` → `dikonfirmasi` → `selesai`, atau `menunggu` → `batal`).
- Mengelola data **Pasien**.

### Fitur Pasien
- Registrasi akun pasien (otomatis terhubung ke tabel `pasiens`), login, logout, dan pengelolaan profil sendiri.
- Dashboard pasien yang memuat riwayat reservasi dan jadwal tersedia via API `fetch`.
- Melihat daftar poli, dokter, dan jadwal praktik yang tersedia.
- Membuat reservasi baru dengan pengisian keluhan dan unggah **surat rujukan** opsional (PDF/JPG/JPEG, maks. 2 MB).
- Melihat riwayat dan status reservasi milik sendiri serta membatalkan reservasi yang masih berstatus `menunggu`.

### Aturan Bisnis Khusus KlinikQ (Server-Side)
1. **Anti Pemesanan Slot Ganda:** Satu slot jadwal dokter tidak dapat dipesan oleh lebih dari satu reservasi aktif (`status != 'batal'`).
2. **Pembatasan Kuota Harian Dokter:** Jumlah reservasi aktif dokter pada tanggal praktik yang sama tidak boleh melebihi `kuota_pasien`.
3. **Reservasi Batal Membebaskan Slot & Kuota:** Reservasi berstatus `batal` tidak dihitung dalam pemakaian kuota harian maupun penguncian slot.
4. **Kontrol Alur Status:** Transisi status hanya diizinkan melalui `Reservasi::canTransitionTo()` sesuai role yang berhak.
5. **Integritas Transaksi:** Seluruh pembuatan reservasi dibungkus dalam `DB::transaction()` dan `lockForUpdate()` melalui `App\Services\ReservasiService`.

---

## Struktur Basis Data & ERD

Enam tabel inti: `users`, `polis`, `dokters`, `jadwal_dokters`, `pasiens`, dan `reservasis` (ditambah `personal_access_tokens` untuk Laravel Sanctum).

Diagram ERD tersedia pada: [`docs/erd-klinikq.png`](docs/erd-klinikq.png)

---

## Instalasi Lokal

1. Pastikan **PHP 8.2+**, **Composer**, dan **MySQL / MariaDB** berjalan (misalnya melalui Laragon).
2. Salin konfigurasi lingkungan jika belum ada dan sesuaikan database:
   ```bash
   cp .env.example .env
   ```
   Pastikan bagian database pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=klinikq
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Install dependensi dan buat key aplikasi:
   ```bash
   composer install
   php artisan key:generate
   ```
4. Buat database `klinikq` di MySQL, lalu jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

---

## Akun Uji Setiap Role

Data akun berikut otomatis tersedia setelah menjalankan `php artisan db:seed` (`KlinikQSeeder`):

| Role   | Nama          | Email                 | Password   |
| ------ | ------------- | --------------------- | ---------- |
| Admin  | Admin KlinikQ | `admin@klinikq.test`  | `password` |
| Pasien | Budi Santoso  | `budi@klinikq.test`   | `password` |
| Pasien | Siti Aminah   | `siti@klinikq.test`   | `password` |

---

## RESTful API & Koleksi Postman

Prefiks seluruh endpoint API adalah `/api/v1` dengan autentikasi **Laravel Sanctum** (Bearer Token maupun sesi SPA `statefulApi()` untuk dashboard).

| Method      | Endpoint                               | Fungsi                                          |
| ----------- | -------------------------------------- | ----------------------------------------------- |
| `POST`      | `/api/v1/auth/login`                   | Autentikasi dan memperoleh Bearer token Sanctum |
| `POST`      | `/api/v1/auth/logout`                  | Mencabut token akses yang sedang digunakan      |
| `GET`       | `/api/v1/user`                         | Melihat profil pengguna terautentikasi          |
| `GET`       | `/api/v1/jadwal-dokters`               | Melihat daftar jadwal dokter & ketersediaan     |
| `GET`       | `/api/v1/dokters/{id}/jadwal`          | Melihat daftar jadwal milik dokter tertentu     |
| `POST`      | `/api/v1/jadwal-dokters/{id}/reservasi`| Memesan slot jadwal dengan validasi slot/kuota  |
| `GET`       | `/api/v1/reservasis`                   | Daftar reservasi (filter status & pagination)   |
| `GET`       | `/api/v1/reservasis/{id}`              | Detail reservasi                                |
| `POST`      | `/api/v1/reservasis`                   | Membuat reservasi baru                          |
| `PUT/PATCH` | `/api/v1/reservasis/{id}`              | Mengubah status (Admin) atau keluhan (Pasien)   |
| `DELETE`    | `/api/v1/reservasis/{id}`              | Menghapus (Admin) atau membatalkan (Pasien)     |

File koleksi Postman siap impor (10 request lengkap dengan contoh respons):
[`docs/KlinikQ.postman_collection.json`](docs/KlinikQ.postman_collection.json)

---

## Pengujian Otomatis (`php artisan test`)

Pengujian menggunakan `RefreshDatabase` dan mencakup seluruh 7 skenario pada perencanaan:
1. Login berhasil (Admin & Pasien) dan gagal.
2. Pembatasan akses halaman Admin (`403` untuk Pasien).
3. Pembatasan akses data reservasi milik sendiri bagi Pasien.
4. Pembuatan reservasi saat slot & kuota tersedia beserta unggah surat rujukan di disk privat.
5. Penolakan reservasi ganda pada slot sama, penolakan saat kuota penuh, serta pembebasan kuota/slot setelah status `batal`.
6. Validasi format (PDF/JPG/JPEG) dan ukuran maksimal (2 MB) pada surat rujukan.
7. Kode status dan struktur JSON endpoint API (`200`, `201`, `401`, `403`, `404`, `422`).

Jalankan pengujian:
```bash
php artisan test
```
Hasil pengujian terakhir: **12 passed (90 assertions)**.

---

## Catatan Debugging

Berikut 3 kasus masalah yang diuji, dianalisis, dan diperbaiki selama pengembangan:

### 1. Potensi Reservasi Ganda pada Slot yang Sama
- **Gejala:** Ketika dua pasien memilih slot jadwal yang sama secara bersamaan, tanpa penguncian baris kedua permintaan berisiko lolos pemeriksaan ketersediaan awal dan menciptakan dua reservasi aktif untuk satu slot.
- **Penyebab:** Pemeriksaan ketersediaan dilakukan terpisah dari proses penyimpanan tanpa transaksi dan row-level lock, serta indeks unik kolom tunggal tidak membolehkan pemakaian ulang slot yang sudah berstatus `batal`.
- **Perbaikan Aktual:** Seluruh pembuatan reservasi dipusatkan pada `ReservasiService::buatReservasi()` menggunakan `DB::transaction()` dan `JadwalDokter::query()->lockForUpdate()`, lalu memvalidasi ulang apakah ada reservasi aktif (`status != 'batal'`) pada slot tersebut sebelum melakukan `create()`. Diverifikasi melalui `ReservasiWebTest::test_sistem_menolak_reservasi_ganda_dan_kuota_penuh_serta_bebaskan_saat_batal`.

### 2. Kuota Harian Dokter Terlampaui Saat Kuota Hampir Penuh
- **Gejala:** Dokter memiliki beberapa slot jam praktik di hari yang sama, sehingga penguncian satu slot saja tidak mencegah permintaan di slot jam berbeda pada hari yang sama melewati `kuota_pasien`.
- **Penyebab:** Perhitungan kuota sebelumnya tidak mengunci seluruh baris `jadwal_dokters` milik dokter pada tanggal tersebut secara bersamaan.
- **Perbaikan Aktual:** Di dalam `DB::transaction()`, sistem mengambil dan mengunci seluruh `id` slot dokter pada tanggal yang sama menggunakan `lockForUpdate()`, kemudian menghitung total reservasi aktif harian (`whereIn('jadwal_dokter_id', $slotIdsHarian)->where('status', '!=', 'batal')->count()`) dan membandingkannya dengan `kuota_pasien` sebelum menyimpan.

### 3. Error & Keamanan Akses Upload Surat Rujukan
- **Gejala:** Berkas surat rujukan dapat gagal divalidasi (ukuran/ekstensi tidak sesuai), meninggalkan file yatim di storage bila transaksi database gagal, atau berisiko diakses publik bila disimpan di disk `public`.
- **Penyebab:** Penyimpanan file di `public/storage` membuka akses URL langsung tanpa pengecekan role/kepemilikan, dan kegagalan transaksi setelah `store()` tidak membersihkan file yang terlanjur ditulis.
- **Perbaikan Aktual:**
  - Validasi ketat di `StoreReservasiRequest` (`nullable|file|mimes:pdf,jpg,jpeg|max:2048`) dengan pesan kesalahan berbahasa Indonesia.
  - Berkas disimpan pada disk privat `local` (`storage/app/private/surat-rujukan`).
  - Akses file hanya dilayani melalui route terautentikasi `reservasis.surat-rujukan` dengan pemeriksaan `authorizeView()` (hanya pasien pemilik atau admin), dan apabila terjadi exception saat transaksi `buatReservasi()` maka file yang baru diunggah otomatis dihapus kembali.

---

## Panduan Deployment (Produksi)

1. Siapkan server/VPS dengan PHP 8.2+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `tokenizer`, `xml`, `ctype`) dan MySQL/MariaDB.
2. Atur konfigurasi `.env` produksi:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com
   ```
3. Jalankan optimasi dan migrasi:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan db:seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis (writable) untuk web server.
5. Status saat ini: berjalan di lingkungan lokal Laragon (`http://localhost:8000` / `http://127.0.0.1:8000`); URL produksi dapat ditambahkan di sini setelah di-deploy ke hosting/VPS.

---

## Repositori GitHub

- https://github.com/ainunnisa4678-cmd/ainunnisa_klinikqu
