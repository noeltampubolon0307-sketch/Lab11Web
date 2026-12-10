# Lab10Web - Praktikum 10 & 11

| | |
|---|---|
| Nama | Noel Marihot Tampubolon |
| NIM | 312510419 |
| Kelas | I251D |
| Program Studi | Teknik Informatika |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |

- **Praktikum 10**: PHP OOP dan Framework Modular
- **Praktikum 11**: Autentikasi dan Manajemen Sesi PHP (diintegrasikan ke `lab10_php_oop/`, lihat bagian [Praktikum 11](#praktikum-11-autentikasi-dan-manajemen-sesi-php))

## Praktikum 10: PHP OOP dan Framework Modular

## Deskripsi Project
Kumpulan latihan PHP OOP: class dan object, class library Form, class Database (MySQLi + prepared statement),
serta aplikasi CRUD modular dengan front controller, routing whitelist, template bersama, dan URL rewrite.

| Folder | Isi |
|---|---|
| `latihan1_class_object/` | Latihan 1: class `Mahasiswa` (dan praktik class `Mobil`) |
| `latihan2_form/` | Latihan 2: pengembangan class `Form` (date, required, default, halaman penerima POST) |
| `latihan3_database/` | Latihan 3: class `Database`, uji koneksi, CRUD dengan pesan berhasil/gagal |
| `lab10_php_oop/` | Tugas Integrasi Utama: aplikasi CRUD modular (module user) |

## Kebutuhan Perangkat
PHP 8.0+, Apache dengan `mod_rewrite`, MySQL/MariaDB (XAMPP/Laragon), browser, Visual Studio Code.

## Instalasi dan Konfigurasi Database
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP).
2. Jalankan Apache dan MySQL, buka `http://localhost/phpmyadmin`, tab **SQL**, tempel isi `lab10_php_oop/database.sql` lalu **Go**
   (membuat database `latihan_oop`, tabel `users`, dan data contoh; untuk Praktikum 10 saja bisa memakai `latihan3_database/database.sql`,
   untuk Praktikum 11 gunakan `lab10_php_oop/database.sql` atau `migrasi_praktikum11.sql`, lihat bagian Praktikum 11).
3. Sesuaikan `config.php` (di `latihan3_database/` dan `lab10_php_oop/`) bila kredensial MySQL berbeda. Default: root tanpa password.

## Alamat Pengujian
- Latihan 1: `http://localhost/Lab10Web/latihan1_class_object/mahasiswa.php` dan `.../mobil.php`
- Latihan 2: `http://localhost/Lab10Web/latihan2_form/form_input.php`
- Latihan 3: `http://localhost/Lab10Web/latihan3_database/uji_koneksi.php` lalu `.../user.php`
- Tugas integrasi: `http://localhost/Lab10Web/lab10_php_oop/`

## Struktur Folder Tugas Integrasi
```
lab10_php_oop/
├── .htaccess          # URL rewrite ke index.php
├── config.php         # konfigurasi koneksi database
├── index.php          # front controller + router (whitelist, route terlindungi, role)
├── database.sql       # instalasi baru (tabel users + kolom password_hash, role)
├── migrasi_praktikum11.sql   # [P11] migrasi untuk database P10 yang sudah berisi data
├── class/
│   ├── Database.php   # koneksi dan operasi data (prepared statement) [diperluas di P11]
│   ├── Form.php       # pembuat form dinamis
│   ├── Helper.php     # escaping, URL, flash message, CSRF
│   └── Auth.php       # [P11] status login dan role
├── module/
│   ├── user/          # index, tambah, ubah, hapus, _form (CRUD dari P10)
│   ├── auth/          # [P11] register, login, logout
│   ├── dashboard/     # [P11] index, profil
│   └── admin/         # [P11] kelola (hanya role admin)
├── template/          # header, sidebar, footer, 404, 403 [P11]
└── assets/css/style.css
```

## Daftar Route
| Route | File | Akses | Keterangan |
|---|---|---|---|
| `/user/index` (default) | module/user/index.php | publik | daftar pengguna (tombol Ubah/Hapus hanya tampil setelah login) |
| `/user/tambah` | module/user/tambah.php | **login** | form tambah (class Form, kini dengan password) |
| `/user/ubah?id=N` | module/user/ubah.php | **login** | form ubah (password kosong = tidak diganti) |
| `/user/hapus` | module/user/hapus.php | **login** | hapus, hanya POST + token CSRF |
| `/auth/register` | module/auth/register.php | publik | registrasi (role selalu `user`) |
| `/auth/login` | module/auth/login.php | publik | login |
| `/auth/logout` | module/auth/logout.php | publik | logout (POST + CSRF; GET menampilkan tombol konfirmasi) |
| `/dashboard/index` | module/dashboard/index.php | **login** | dashboard |
| `/dashboard/profil` | module/dashboard/profil.php | **login** | profil dari session |
| `/admin/kelola` | module/admin/kelola.php | **login + role admin** | daftar pengguna beserta role |
| selain itu | template/404.php | - | HTTP 404 |
| route admin oleh role `user` | template/403.php | - | HTTP 403 |

Jika `.htaccess` belum berfungsi, ubah `const USE_REWRITE = true;` menjadi `false` di `index.php`;
URL menjadi `.../index.php/user/index`.

## Langkah Pengujian
1. Buka `/Lab10Web/lab10_php_oop/` : daftar pengguna tampil.
2. Tambah pengguna (coba email salah, email duplikat, dan nama dengan tanda kutip seperti `O'Connor`).
3. Ubah pengguna, lalu hapus pengguna (muncul konfirmasi).
4. Buka `/Lab10Web/lab10_php_oop/admin/rahasia` : harus tampil 404.
5. Buka `/Lab10Web/lab10_php_oop/user/hapus` lewat URL (GET) : data tidak terhapus.

## Kendala dan Solusi
(Isi dengan kendala Anda sendiri.)

## Screenshot
Class Mobil, class Form, penggunaan Form, koneksi Database, struktur direktori, template, routing, dan hasil pengujian CRUD.

---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Fitur login, registrasi, logout, session, dan hak akses ditambahkan ke project `lab10_php_oop/` (tidak membuat aplikasi baru).
Seluruh CRUD, class `Form`, class `Database`, template, dan routing Praktikum 10 tetap dipertahankan.

## Perubahan yang Dilakukan
| File | Perubahan |
|---|---|
| `class/Database.php` | + `findUserByEmail()`, `registerUser()`, `getAllUsersWithRole()`, `updateUserPassword()`; `insertUser()` kini menyimpan `password_hash` |
| `class/Auth.php` (baru) | `check()`, `user()`, `hasRole()`, `requireLogin()`, `requireRole()` |
| `index.php` | memuat `Auth.php`; daftar `$protectedRoutes` dan `$roleRoutes`; route auth/dashboard/admin masuk whitelist |
| `module/auth/` (baru) | `register.php`, `login.php`, `logout.php` |
| `module/dashboard/` (baru) | `index.php`, `profil.php` |
| `module/admin/kelola.php` (baru) | halaman khusus role `admin` |
| `template/sidebar.php`, `header.php` | menu menyesuaikan status login; nama + role tampil di header |
| `template/403.php` (baru) | halaman akses ditolak |
| `module/user/*` | form tambah/ubah memiliki password; Ubah/Hapus disembunyikan bagi pengunjung; akun yang sedang login tidak bisa menghapus dirinya |
| `database.sql`, `migrasi_praktikum11.sql` | skema `users` + `password_hash`, `role` |

## Skema Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT | primary key |
| `nama` | VARCHAR(100) | wajib |
| `email` | VARCHAR(120) | **UNIQUE** |
| `password_hash` | VARCHAR(255) | hasil `password_hash()`, bukan teks biasa |
| `role` | VARCHAR(20) | default `user`; `admin` hanya diatur lewat phpMyAdmin |

## Konfigurasi Database dan Menjalankan Aplikasi
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP), jalankan Apache dan MySQL.
2. **Instalasi baru**: di phpMyAdmin tab **SQL**, jalankan `lab10_php_oop/database.sql`.
   **Database Praktikum 10 sudah berisi data**: jalankan `lab10_php_oop/migrasi_praktikum11.sql` satu kali (migrasi bertahap sesuai modul bagian 4).
3. Kredensial MySQL ada di `lab10_php_oop/config.php` (default `root` tanpa password, database `latihan_oop`).
4. Buka `http://localhost/Lab10Web/lab10_php_oop/` lalu `.../auth/register` atau `.../auth/login`.
5. Menjadikan akun sebagai admin (pengayaan role), lewat phpMyAdmin:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
   ```

### Akun Uji
| Email | Role | Password |
|---|---|---|
| `admin@example.com` | admin | password uji **dummy** `Uji12345` (hanya ada di `database.sql`, bentuk hash) |
| `rina@example.com`, `budi@example.com` | user | sama (dummy) |

Password pada tabel di atas hanya password uji bawaan seed, bukan password asli. Ganti setelah pengujian.
Akun baru dibuat lewat halaman registrasi (role otomatis `user`).

> Catatan: `latihan3_database/` memakai database `latihan_oop` yang sama dan tidak diubah. Setelah migrasi,
> kolom `password_hash` wajib diisi, sehingga fitur tambah data di Latihan 3 perlu database terpisah
> (ubah `db_name` pada `latihan3_database/config.php`) bila ingin tetap dijalankan.

## Pengujian (Skenario Modul)
| No | Skenario | Hasil | Bukti |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | `01` |
| 2 | Data kosong / email tidak valid | Ditolak server-side | `02` |
| 3 | Password < 8 karakter | Ditolak (`Password minimal 8 karakter.`) | `02` |
| 4 | Email sudah digunakan | `Email sudah terdaftar.` | diuji |
| 5 | Registrasi valid | Tersimpan, password berupa hash `$2y$...` | `03`, `04` |
| 6 | Login password salah | Pesan umum `Email atau password tidak sesuai.` | `06` |
| 7 | Login benar | Session dibuat, dashboard terbuka | `07` |
| 8 | Dashboard tanpa login | Dialihkan ke login | `05` |
| 9 | Refresh dashboard | Status login tetap aktif | diuji |
| 10 | Logout lalu akses dashboard | Session berakhir, dialihkan ke login | `14`, `15` |
| 11 | Route tak terdaftar | 404 | `12` |
| 12 | Role `user` membuka route admin | 403 | `11` |
| + | Role `admin` membuka `/admin/kelola` | Tampil | `16` |
| + | Registrasi dengan `role=admin` disisipkan manual di request | Diabaikan, role tetap `user` | diuji |
| + | Hapus/ubah tanpa login (termasuk POST langsung) | Dialihkan ke login | diuji |

## Screenshot Praktikum 11
Semua gambar ada di `screenshots/praktikum11/`.

**Struktur direktori**

![Struktur direktori](screenshots/praktikum11/00_struktur_direktori.png)

**Registrasi: form**

![Form registrasi](screenshots/praktikum11/01_register_form.png)

**Registrasi: validasi (password kurang dari 8 karakter)**

![Validasi registrasi](screenshots/praktikum11/02_register_validasi.png)

**Registrasi berhasil**

![Registrasi berhasil](screenshots/praktikum11/03_register_berhasil.png)

**Password tersimpan sebagai hash di database**

![Hash password](screenshots/praktikum11/04_hash_password_database.png)

**Akses dashboard tanpa login dialihkan ke login**

![Dashboard tanpa login](screenshots/praktikum11/05_dashboard_tanpa_login.png)

**Login gagal (pesan umum)**

![Login gagal](screenshots/praktikum11/06_login_gagal.png)

**Login berhasil dan dashboard**

![Dashboard](screenshots/praktikum11/07_login_dashboard.png)

**Halaman profil**

![Profil](screenshots/praktikum11/08_profil.png)

**Daftar pengguna setelah login (Ubah/Hapus tampil) dan sebelum login (tanpa aksi)**

![Daftar pengguna login](screenshots/praktikum11/09_daftar_pengguna_login.png)
![Daftar pengguna publik](screenshots/praktikum11/13_daftar_pengguna_publik.png)

**Form tambah pengguna (dengan password)**

![Tambah pengguna](screenshots/praktikum11/10_tambah_pengguna.png)

**Role `user` membuka route admin: 403**

![403](screenshots/praktikum11/11_akses_admin_ditolak_403.png)

**Route tidak terdaftar: 404**

![404](screenshots/praktikum11/12_route_tak_terdaftar_404.png)

**Logout dan akses dashboard setelah logout**

![Logout](screenshots/praktikum11/14_logout.png)
![Dashboard setelah logout](screenshots/praktikum11/15_dashboard_setelah_logout.png)

**Role admin membuka `/admin/kelola`**

![Admin kelola](screenshots/praktikum11/16_admin_kelola.png)

## Kendala dan Solusi
1. **Tambah pengguna dari CRUD Praktikum 10 gagal setelah kolom `password_hash` NOT NULL ditambahkan.**
   `insertUser()` lama hanya menyimpan nama dan email. Solusi: `insertUser()` menerima `$passwordHash`, form tambah diberi field
   password (minimal 8 karakter, di-hash dengan `password_hash()`), dan form ubah memiliki password opsional (kosong = tidak diganti).
2. **Pesan "Anda telah logout" tidak muncul setelah logout.** `session_destroy()` lalu `session_start()` di request yang sama memakai
   ID lama sehingga cookie baru tidak terkirim. Solusi: `session_id(session_create_id())` sebelum `session_start()` agar session baru
   (bersih, ID baru) membawa pesan flash.
3. **URL pada contoh modul memakai `/Lab10Web/...` yang di-hardcode.** Struktur project ini memakai `Helper::url()` dan opsi `USE_REWRITE`,
   sehingga semua redirect dan link auth dibuat lewat `Helper::url()` dan tetap benar di folder `lab10_php_oop`.

## Jawaban Pertanyaan Pemahaman
1. **Autentikasi vs otorisasi.** Autentikasi memastikan identitas (siapa Anda: email + password). Otorisasi menentukan hak akses setelah identitas diketahui (apa yang boleh dilakukan, mis. hanya admin ke `/admin/kelola`).
2. **Mengapa password tidak disimpan sebagai teks biasa.** Jika database bocor, semua password langsung terbaca dan sering dipakai ulang di layanan lain. Dengan hash satu arah, password asli tidak bisa dibaca kembali.
3. **`password_hash()` vs `password_verify()`.** `password_hash()` membuat hash (dengan salt otomatis) untuk disimpan saat registrasi. `password_verify()` membandingkan password yang diketik dengan hash tersimpan saat login dan mengembalikan true/false.
4. **Fungsi `session_start()` dan mengapa sebelum output.** Memulai/melanjutkan session (membaca session ID dari cookie dan memuat `$_SESSION`). Harus sebelum output karena mengirim header cookie; jika sudah ada output, muncul error "headers already sent".
5. **Mengapa `session_regenerate_id(true)` setelah login.** Mengganti session ID agar ID sebelum login tidak bisa dipakai penyerang (session fixation); parameter `true` menghapus session lama.
6. **Data yang layak disimpan di session.** Data identitas non-rahasia secukupnya: id, nama, email, role. Jangan password atau password_hash.
7. **Mengapa dashboard diperiksa di sisi server.** Kode di browser dapat dimanipulasi dan URL bisa diketik langsung. Hanya pemeriksaan server (`Auth::requireLogin()` di router) yang tidak bisa dilewati klien.
8. **Menyembunyikan menu vs membatasi route.** Menyembunyikan menu hanya mengubah tampilan; halaman tetap bisa dibuka lewat URL. Pembatasan route menolak request di server (redirect login atau 403).
9. **Mengapa role tidak boleh dipilih bebas saat registrasi.** Siapa pun bisa mendaftar sebagai admin (eskalasi hak akses). Role dikunci `user` di `registerUser()`; admin diatur lewat database.
10. **Alur login sampai dashboard.** Browser kirim email+password (POST + token CSRF) -> server validasi dan cari akun dengan `findUserByEmail()` (prepared statement) -> `password_verify()` -> `session_regenerate_id(true)` -> isi `$_SESSION["user"]` -> redirect ke `/dashboard/index` -> router memeriksa `Auth::requireLogin()` -> modul dashboard menampilkan data dari session.
