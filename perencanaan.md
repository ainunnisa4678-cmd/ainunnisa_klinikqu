# Perencanaan Proyek UAS Rekayasa Web

## 1. Identitas Proyek

  Keterangan            Isi
  --------------------- --------------------------------------------
  Nama aplikasi         **KlinikQ -- Sistem Reservasi Poliklinik**
  Nama proyek Laravel   `uas_rekayasaweb_[NIM]`
  Framework             Laravel
  Database              MySQL / MariaDB
  Frontend              Blade, Bootstrap, JavaScript Fetch/Axios
  Role pengguna         Admin dan Pasien
  Penentuan tema        Digit terakhir NIM: **1**

**Alasan pemilihan tema:** Berdasarkan tabel tema pada soal UAS Rekayasa
Web, digit terakhir NIM 1 mendapatkan tema KlinikQ -- Reservasi
Poliklinik.

## 2. Deskripsi Aplikasi

KlinikQ merupakan aplikasi berbasis web untuk mengelola reservasi
layanan poliklinik. Aplikasi ini membantu pasien melihat informasi poli,
dokter, dan jadwal praktik, kemudian melakukan reservasi pada slot yang
tersedia. Admin bertugas mengelola data poli, dokter, jadwal dokter,
pasien, dan reservasi serta memperbarui status reservasi.

Aplikasi memiliki dua jenis pengguna, yaitu Admin dan Pasien. Setiap
pengguna memperoleh hak akses sesuai dengan role masing-masing.

## 3. Tujuan Aplikasi

1.  Mempermudah pasien melakukan reservasi jadwal dokter secara online.
2.  Membantu admin mengelola data poliklinik dan jadwal dokter.
3.  Mencegah pemesanan slot dokter yang sama oleh lebih dari satu
    pasien.
4.  Membatasi jumlah pasien harian sesuai kuota setiap dokter.
5.  Menyediakan informasi status reservasi secara terstruktur.

## 4. Role dan Hak Akses Pengguna

  Fitur                                     Admin                    Pasien
  ----------------------------------- ----------------- ---------------------------------
  Login dan logout                           Ya                        Ya
  Melihat dashboard                          Ya                        Ya
  Mengelola data poli                        Ya                       Tidak
  Mengelola data dokter                      Ya                       Tidak
  Mengelola jadwal dokter dan kuota          Ya                       Tidak
  Melihat daftar dokter dan jadwal           Ya                        Ya
  Membuat reservasi                         Tidak                      Ya
  Melihat reservasi                    Semua reservasi       Reservasi milik sendiri
  Mengubah status reservasi                  Ya                       Tidak
  Membatalkan reservasi sendiri             Tidak            Ya, jika masih menunggu
  Mengunggah surat rujukan                  Tidak                      Ya
  Mengelola data pasien                      Ya          Melihat/mengubah profil sendiri

## 5. Entitas dan Rancangan Basis Data

Basis data direncanakan memiliki enam tabel utama, yaitu `users` dan
lima tabel di luar tabel bawaan Laravel: `polis`, `dokters`,
`jadwal_dokters`, `pasiens`, dan `reservasis`.

### 5.1 Tabel `users`

Menyimpan akun untuk login dan identitas role pengguna.

  Kolom                    Tipe data              Keterangan
  ------------------------ ---------------------- -----------------------------
  id                       BIGINT, PK             ID pengguna
  name                     VARCHAR(255)           Nama pengguna
  email                    VARCHAR(255), UNIQUE   Email login
  password                 VARCHAR(255)           Password yang sudah di-hash
  role                     ENUM / VARCHAR(20)     `admin` atau `pasien`
  email_verified_at        TIMESTAMP, NULL        Waktu verifikasi email
  remember_token           VARCHAR(100), NULL     Token sesi
  created_at, updated_at   TIMESTAMP              Waktu pencatatan

### 5.2 Tabel `polis`

Menyimpan daftar poliklinik.

  Kolom                    Tipe data      Keterangan
  ------------------------ -------------- ------------------
  id                       BIGINT, PK     ID poli
  nama_poli                VARCHAR(100)   Nama poliklinik
  deskripsi                TEXT, NULL     Keterangan poli
  created_at, updated_at   TIMESTAMP      Waktu pencatatan

### 5.3 Tabel `dokters`

Menyimpan informasi dokter yang melayani pasien.

  Kolom                    Tipe data           Keterangan
  ------------------------ ------------------- ----------------------
  id                       BIGINT, PK          ID dokter
  poli_id                  BIGINT, FK          Relasi ke `polis.id`
  nama_dokter              VARCHAR(150)        Nama dokter
  spesialisasi             VARCHAR(100)        Spesialisasi dokter
  no_telepon               VARCHAR(20), NULL   Nomor telepon
  created_at, updated_at   TIMESTAMP           Waktu pencatatan

### 5.4 Tabel `jadwal_dokters`

Menyimpan jadwal praktik dan kuota pasien dokter.

  -----------------------------------------------------------------------
  Kolom                   Tipe data               Keterangan
  ----------------------- ----------------------- -----------------------
  id                      BIGINT, PK              ID jadwal

  dokter_id               BIGINT, FK              Relasi ke `dokters.id`

  tanggal                 DATE                    Tanggal praktik

  jam_mulai               TIME                    Jam mulai

  jam_selesai             TIME                    Jam selesai

  kuota_pasien            UNSIGNED INTEGER        Batas pasien pada
                                                  jadwal/hari tersebut

  created_at, updated_at  TIMESTAMP               Waktu pencatatan
  -----------------------------------------------------------------------

### 5.5 Tabel `pasiens`

Menyimpan profil pasien yang terhubung dengan akun pengguna.

  Kolom                    Tipe data             Keterangan
  ------------------------ --------------------- -----------------------------------
  id                       BIGINT, PK            ID pasien
  user_id                  BIGINT, FK, UNIQUE    Relasi satu-ke-satu ke `users.id`
  no_identitas             VARCHAR(30), UNIQUE   Nomor identitas pasien
  tanggal_lahir            DATE, NULL            Tanggal lahir
  jenis_kelamin            VARCHAR(20), NULL     Jenis kelamin
  alamat                   TEXT, NULL            Alamat pasien
  no_telepon               VARCHAR(20), NULL     Nomor telepon
  created_at, updated_at   TIMESTAMP             Waktu pencatatan

### 5.6 Tabel `reservasis`

Menyimpan transaksi reservasi pasien.

  Kolom                    Tipe data                Keterangan
  ------------------------ ------------------------ ----------------------------------------
  id                       BIGINT, PK               ID reservasi
  pasien_id                BIGINT, FK               Relasi ke `pasiens.id`
  jadwal_dokter_id         BIGINT, FK               Relasi ke `jadwal_dokters.id`
  nomor_antrian            UNSIGNED INTEGER, NULL   Nomor antrean
  keluhan                  TEXT, NULL               Keluhan pasien
  surat_rujukan            VARCHAR(255), NULL       Lokasi file surat rujukan
  status                   VARCHAR(20)              menunggu, dikonfirmasi, selesai, batal
  created_at, updated_at   TIMESTAMP                Waktu pencatatan

**Catatan rancangan:** Untuk mencegah slot jadwal yang sama dipesan
ganda, satu baris jadwal dokter diperlakukan sebagai satu slot
reservasi. Kolom `jadwal_dokter_id` pada tabel `reservasis` diberi
indeks `UNIQUE` untuk reservasi aktif/satu slot. Jika sistem mengizinkan
pasien membatalkan lalu slot dipakai kembali, penerapan aturan unik
perlu disesuaikan dengan mekanisme pembatalan, misalnya memakai validasi
transaksi dan penguncian baris jadwal (`lockForUpdate`) sebelum
reservasi dibuat. Kuota harian dihitung dari jumlah reservasi yang belum
berstatus batal pada jadwal/tanggal dokter tersebut.

## 6. Relasi Antar Tabel

Relasi basis data yang direncanakan:

1.  `polis` memiliki banyak `dokters` (one-to-many).
2.  `dokters` memiliki banyak `jadwal_dokters` (one-to-many).
3.  `users` memiliki satu `pasiens` (one-to-one untuk role pasien).
4.  `pasiens` memiliki banyak `reservasis` (one-to-many).
5.  `jadwal_dokters` memiliki reservasi sesuai slot jadwal (satu slot
    hanya untuk satu reservasi aktif).

### Gambaran ERD (teks)

``` text
users
  | 1
  |------ 1 pasiens
              |
              | 1
              |------ N reservasis N ------ 1 jadwal_dokters
                                               |
                                               | N
                                               |
                                               1
                                            dokters
                                               |
                                               | N
                                               |
                                               1
                                             polis
```

File ERD visual akan disimpan di folder `docs/` dengan nama
`erd-klinikq.png`.

## 7. Rancangan Model Eloquent

  -----------------------------------------------------------------------
  Model                               Relasi
  ----------------------------------- -----------------------------------
  User                                `hasOne(Pasien::class)`

  Poli                                `hasMany(Dokter::class)`

  Dokter                              `belongsTo(Poli::class)`,
                                      `hasMany(JadwalDokter::class)`

  JadwalDokter                        `belongsTo(Dokter::class)`,
                                      `hasOne(Reservasi::class)`

  Pasien                              `belongsTo(User::class)`,
                                      `hasMany(Reservasi::class)`

  Reservasi                           `belongsTo(Pasien::class)`,
                                      `belongsTo(JadwalDokter::class)`
  -----------------------------------------------------------------------

Setiap model akan menggunakan `$fillable` untuk membatasi mass
assignment. Pengambilan data relasi menggunakan eager loading, misalnya
`Reservasi::with(['pasien.user', 'jadwalDokter.dokter.poli'])`, untuk
mengurangi masalah N+1 query.

## 8. Rancangan Fitur Aplikasi

### 8.1 Fitur Admin

-   Login dan logout.
-   Dashboard ringkasan jumlah pasien, dokter, poli, jadwal, dan
    reservasi.
-   CRUD data poli.
-   CRUD data dokter.
-   CRUD jadwal dokter serta pengaturan kuota.
-   Melihat seluruh reservasi.
-   Mengubah status reservasi sesuai alur.
-   Melihat dan mengelola data pasien.

### 8.2 Fitur Pasien

-   Registrasi, login, dan logout.
-   Melihat dashboard pasien.
-   Melihat daftar poli, dokter, dan jadwal praktik.
-   Membuat reservasi pada jadwal yang tersedia.
-   Mengisi keluhan dan mengunggah surat rujukan.
-   Melihat riwayat dan status reservasi.
-   Membatalkan reservasi yang masih berstatus menunggu.
-   Mengelola profil sendiri.

### 8.3 Halaman Utama

1.  Halaman login.
2.  Halaman registrasi pasien.
3.  Dashboard admin.
4.  Dashboard pasien.
5.  Halaman data poli.
6.  Halaman data dokter.
7.  Halaman jadwal dokter.
8.  Halaman daftar dan formulir reservasi.
9.  Halaman detail reservasi.
10. Halaman profil pengguna.

## 9. Aturan Bisnis Khusus KlinikQ

Aturan bisnis wajib sesuai tema digit terakhir NIM 1:

1.  **Satu slot jadwal dokter tidak boleh dipesan ganda.** Sistem
    memeriksa ketersediaan slot sebelum menyimpan reservasi.
2.  **Kuota pasien harian per dokter dibatasi.** Jumlah reservasi aktif
    tidak boleh melebihi kuota yang ditetapkan pada jadwal dokter.
3.  **Alur status reservasi:** `menunggu` → `dikonfirmasi` → `selesai`,
    atau `menunggu` → `batal`. Status hanya dapat diubah oleh pihak yang
    memiliki hak akses.
4.  Reservasi yang batal tidak dihitung sebagai pemakaian kuota.
5.  Pemeriksaan slot dan kuota dilakukan di sisi server, bukan hanya
    melalui tampilan halaman.

### Alur proses reservasi

``` text
Pasien login
    |
Memilih poli dan dokter
    |
Memilih jadwal yang tersedia
    |
Mengisi keluhan dan surat rujukan (jika ada)
    |
Sistem memeriksa slot dan kuota
    |
  Apakah tersedia?
   /       \
 Tidak     Ya
  |         |
Tampilkan  Simpan reservasi
pesan      dengan status menunggu
             |
         Admin memeriksa
             |
       Konfirmasi / batal
             |
       Selesai setelah layanan
```

Penyimpanan reservasi akan menggunakan `DB::transaction()` dan
penguncian data jadwal agar dua permintaan bersamaan tidak melewati
pemeriksaan slot atau kuota.

## 10. Validasi Form dan Upload Surat Rujukan

Berkas unggahan sesuai soal adalah **surat rujukan berformat PDF atau
JPG dengan ukuran maksimal 2 MB**.

Ketentuan validasi:

-   File harus bertipe PDF atau JPG/JPEG.
-   Ukuran file maksimal 2 MB.
-   Nama file dibuat unik menggunakan mekanisme Laravel Storage.
-   File disimpan pada disk privat karena dapat memuat informasi pasien.
-   File hanya dapat diakses oleh pasien pemilik reservasi atau admin
    yang berwenang.
-   File lama dihapus ketika diganti atau reservasi dihapus, sesuai
    kebijakan penyimpanan.
-   Form menggunakan token `@csrf` dan menampilkan pesan validasi
    berbahasa Indonesia.

Contoh aturan validasi Laravel:

``` php
'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
```

## 11. Autentikasi, Otorisasi, dan Keamanan

1.  Registrasi pasien, login, dan logout menggunakan Laravel
    Authentication.
2.  Password disimpan dalam bentuk hash menggunakan fasilitas Laravel.
3.  Middleware role digunakan untuk memisahkan akses Admin dan Pasien.
4.  Route yang tidak sesuai role ditolak dengan respons 403.
5.  Seluruh form menggunakan `@csrf`.
6.  Output ditampilkan dengan Blade `{{ }}` agar karakter berbahaya
    di-escape.
7.  Query database menggunakan Eloquent atau Query Builder dengan
    parameter binding.
8.  `$fillable` digunakan untuk mencegah mass assignment.
9.  Login diberi pembatasan percobaan menggunakan rate
    limiting/throttle.
10. Pasien hanya dapat melihat dan membatalkan reservasi miliknya
    sendiri.

## 12. Rancangan RESTful API

API menggunakan prefiks `/api/v1` dan autentikasi token Laravel Sanctum.

Contoh endpoint untuk entitas reservasi:

  -----------------------------------------------------------------------------------------
  Method                  Endpoint                                  Fungsi
  ----------------------- ----------------------------------------- -----------------------
  GET                     `/api/v1/reservasis`                      Menampilkan daftar
                                                                    reservasi dengan filter
                                                                    dan pagination

  GET                     `/api/v1/reservasis/{id}`                 Menampilkan detail
                                                                    reservasi

  POST                    `/api/v1/reservasis`                      Membuat reservasi

  PUT/PATCH               `/api/v1/reservasis/{id}`                 Mengubah data reservasi
                                                                    sesuai hak akses

  DELETE                  `/api/v1/reservasis/{id}`                 Menghapus/membatalkan
                                                                    sesuai aturan aplikasi

  GET                     `/api/v1/jadwal-dokters`                  Melihat jadwal dokter
                                                                    dan ketersediaan

  GET                     `/api/v1/dokters/{id}/jadwal`             Melihat jadwal milik
                                                                    dokter

  POST                    `/api/v1/jadwal-dokters/{id}/reservasi`   Memesan slot dan
                                                                    menjalankan pemeriksaan
                                                                    slot/kuota
  -----------------------------------------------------------------------------------------

Respons API menggunakan format JSON konsisten:

``` json
{
  "success": true,
  "message": "Reservasi berhasil dibuat",
  "data": {}
}
```

Kode status yang digunakan antara lain 200 (berhasil), 201 (data
dibuat), 401 (belum terautentikasi), 403 (tidak berhak), 404 (data tidak
ditemukan), dan 422 (validasi gagal).

Halaman dashboard akan mengambil data dari API menggunakan `fetch` atau
Axios, dilengkapi indikator loading dan penanganan error. Koleksi
Postman disiapkan minimal 8 request beserta contoh respons dan diekspor
dalam format JSON.

## 13. Pengujian Aplikasi

Minimal lima automated test direncanakan mencakup:

1.  Login berhasil dan gagal.
2.  Admin dapat mengakses halaman admin, sedangkan pasien ditolak.
3.  Pasien hanya dapat melihat reservasi miliknya.
4.  Reservasi berhasil dibuat ketika slot dan kuota tersedia.
5.  Sistem menolak reservasi ganda atau reservasi ketika kuota penuh.
6.  Validasi surat rujukan menolak format atau ukuran yang tidak sesuai.
7.  Endpoint API memberikan respons dan kode status yang tepat.

Pengujian dijalankan menggunakan:

``` bash
php artisan test
```

Database testing menggunakan `RefreshDatabase`.

## 14. Rencana Debugging

Minimal tiga masalah akan dicari, diperbaiki, dan dicatat pada README:

  -----------------------------------------------------------------------------------
  No.               Kemungkinan       Cara pemeriksaan             Rencana perbaikan
                    masalah                                        
  ----------------- ----------------- ---------------------------- ------------------
  1                 Reservasi ganda   Uji dua permintaan pada slot Gunakan transaksi,
                    saat dua pasien   yang sama dan periksa log    `lockForUpdate`,
                    memesan bersamaan                              dan validasi ulang

  2                 Kuota terlampaui  Uji reservasi saat kuota     Hitung reservasi
                                      hampir penuh                 aktif di server
                                                                   dalam transaksi

  3                 Error saat upload Periksa validasi dan         Perbaiki aturan
                    surat rujukan     `storage/logs/laravel.log`   file, disk privat,
                                                                   dan hak akses
  -----------------------------------------------------------------------------------

Gejala, penyebab, dan perbaikan aktual akan dicatat setelah proses
pengujian dilakukan.

## 15. Rencana Deployment dan Git

### Deployment

-   Menyiapkan hosting atau VPS yang mendukung versi PHP dan ekstensi
    Laravel.
-   Mengatur `.env` untuk konfigurasi produksi dan database.
-   Mengatur `APP_ENV=production` dan `APP_DEBUG=false`.
-   Menjalankan migration dan seeder yang diperlukan.
-   Mengoptimalkan konfigurasi aplikasi dan memastikan folder `storage`
    serta `bootstrap/cache` dapat ditulis.
-   Menguji login, reservasi, upload file, dan endpoint API setelah
    deployment.
-   Mencantumkan URL/domain aplikasi pada README.

### Git

Proyek dikelola menggunakan Git dengan minimal lima commit bermakna,
misalnya:

1.  `init: membuat project Laravel KlinikQ`
2.  `feat: membuat migration dan relasi database`
3.  `feat: menambahkan autentikasi dan role`
4.  `feat: membuat CRUD poli dokter dan jadwal`
5.  `feat: menambahkan reservasi dan aturan bisnis`
6.  `feat: menambahkan REST API dan integrasi dashboard`
7.  `test: menambahkan automated test dan dokumentasi`

## 16. Struktur Folder yang Direncanakan

``` text
uas_rekayasaweb_[NIM]/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   └── Http/Resources/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
│   └── erd-klinikq.png
├── resources/
│   └── views/
│       ├── layouts/
│       ├── admin/
│       ├── pasien/
│       └── reservasis/
├── routes/
│   ├── web.php
│   └── api.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── README.md
└── perencanaan.md
```

## 17. Tahapan Pengerjaan

  -----------------------------------------------------------------------
  Tahap                   Pekerjaan               Hasil yang diharapkan
  ----------------------- ----------------------- -----------------------
  1                       Membuat project         Fondasi database
                          Laravel, konfigurasi    KlinikQ
                          database, ERD,          
                          migration, seeder, dan  
                          model                   

  2                       Membuat registrasi,     Autentikasi Admin dan
                          login, logout,          Pasien
                          middleware role, dan    
                          keamanan                

  3                       Membuat layout Blade,   Modul utama aplikasi
                          CRUD                    
                          poli/dokter/jadwal,     
                          reservasi, validasi,    
                          upload, dan aturan      
                          bisnis                  

  4                       Membuat API Sanctum,    API dan integrasi
                          API Resource, integrasi berjalan
                          dashboard, dan koleksi  
                          Postman                 

  5                       Membuat automated test, Aplikasi siap diuji dan
                          debugging, README, Git, dipresentasikan
                          dan deployment          
  -----------------------------------------------------------------------

## 18. Luaran yang Dikumpulkan

Sesuai petunjuk UAS, paket pengumpulan direncanakan berisi:

-   Source code proyek Laravel.
-   Gambar ERD pada folder `docs/`.
-   Screenshot migration, seeder, model, dan relasi.
-   Screenshot autentikasi dan pembatasan akses role.
-   Screenshot CRUD serta proses reservasi.
-   Screenshot validasi dan upload surat rujukan.
-   Screenshot endpoint API dan koleksi Postman JSON (minimal 8
    request).
-   Screenshot hasil `php artisan test`.
-   README.md berisi deskripsi, fitur, instalasi, akun uji setiap role,
    debugging, dan deployment.
-   Link GitHub dan URL/domain aplikasi jika sudah di-deploy.
-   Dokumen laporan PDF sesuai ketentuan dosen.

## 19. Kesimpulan

KlinikQ dirancang sebagai aplikasi reservasi poliklinik berbasis Laravel
dengan dua role, yaitu Admin dan Pasien. Perencanaan mencakup enam tabel
inti, relasi Eloquent, autentikasi dan keamanan, CRUD, upload surat
rujukan, serta API yang terintegrasi dengan dashboard. Fitur utama
mengikuti ketentuan tema digit terakhir NIM 1, yaitu pencegahan
pemesanan slot dokter secara ganda, pembatasan kuota pasien harian, dan
alur status reservasi dari menunggu hingga dikonfirmasi, selesai, atau
batal.
