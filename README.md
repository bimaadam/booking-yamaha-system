# Proyek Sistem Booking Servis Motor (PHP Native)

Dibuat dan direfactor untuk keperluan Seminar Proposal oleh **M. Nur Kh**.

## Deskripsi Singkat

Aplikasi ini adalah sistem manajemen booking servis motor sederhana yang dibangun menggunakan PHP Native dan database MySQL. Sistem ini memiliki tiga hak akses: Customer, Admin, dan Teknisi.

## Fitur Utama

### 1. Sisi Customer
- **Registrasi & Login:** Customer dapat membuat akun baru dan masuk ke sistem.
- **Manajemen Booking:** Customer dapat membuat booking servis baru.
- **Manajemen Motor:** Saat booking, customer bisa memilih motor yang sudah terdaftar atau menambahkan data motor baru.
- **Riwayat:** Customer dapat melihat seluruh riwayat booking servisnya di halaman dashboard.

### 2. Sisi Admin
- **Login & Dashboard Terpusat:** Admin memiliki dashboard utama untuk memantau dan mengelola semua aktivitas booking.
- **Manajemen Booking:**
    - **Assign Teknisi:** Menugaskan teknisi ke booking yang masuk.
    - **Ubah Status:** Mengubah status booking (`Pending`, `Diterima`, `Selesai`, `Batal`).
    - **Hapus Booking:** Menghapus data booking jika diperlukan.
- **CRUD Layanan:** Admin dapat menambah, mengubah, dan menghapus data master layanan servis.
- **CRUD Teknisi:** Admin dapat menambah, mengubah, dan menghapus data teknisi.

### 3. Sisi Teknisi
- **Login:** Teknisi dapat login ke sistem.
- **Dashboard:** (Dasar) Teknisi memiliki halaman dashboard sendiri (saat ini belum menampilkan tugas spesifik).

## Perbaikan & Refactoring yang Dilakukan
Proyek ini telah melalui proses refactoring besar untuk meningkatkan keamanan dan memperbaiki logika bisnis, antara lain:
1.  **Peningkatan Keamanan:**
    - Mengganti semua password hashing dari **MD5** yang tidak aman ke **`password_hash()` (Bcrypt)**.
    - Memperbaiki seluruh celah keamanan **SQL Injection** dengan mengimplementasikan **Prepared Statements** di semua query database.
2.  **Perbaikan Database:** Struktur tabel diperbaiki dengan menambahkan `AUTO_INCREMENT` pada setiap Primary Key untuk memastikan integritas data.
3.  **Perbaikan Logika:**
    - Alur booking customer dirombak total agar customer bisa memilih motor yang sudah ada, tidak selalu membuat data duplikat.
    - Logika hapus data diperbaiki agar tidak merusak data relasional (contoh: menghapus teknisi tidak akan membuat error pada data booking).
    - Memusatkan semua aksi admin ke dalam satu halaman dashboard yang interaktif.

## Cara Instalasi

1.  Salin seluruh folder proyek ke dalam direktori `htdocs` di dalam folder XAMPP/LAMPP Anda.
2.  Buka **phpMyAdmin**.
3.  Buat database baru dengan nama `yamaha_service_db`.
4.  Pilih database yang baru dibuat, lalu klik tab **Import**.
5.  Pilih file `database.sql` yang ada di dalam folder ini, lalu klik **Go/Kirim**.
6.  Selesai. Aplikasi bisa diakses melalui `http://localhost/nama_folder_proyek`.

## Akun Default

- **Admin:**
    - Username: `admin`
    - Password: `admin`
- **Teknisi:**
    - Username: `teknisi1`
    - Password: `12345`
