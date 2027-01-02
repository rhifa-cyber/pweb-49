
# TOKO KOSMETIK

## Identitas Mahasiswa

- **Nama:** Rhifalina Hasanah
- **NIM:** 25010110049
- **Kelas:** A
- **Program Studi:** S1 Ilmu Komputer
- **Universitas:** Universitas Bumigora

## Deskripsi Project

Project ini merupakan aplikasi web toko kosmetik yang dibuat untuk memenuhi tugas akhir mata kuliah Pemrograman Web.

Aplikasi ini dikembangkan menggunakan CodeIgniter 3 dan MySQL. Sistem dirancang untuk membantu admin mengelola data kategori dan produk kosmetik melalui halaman dashboard.

## Teknologi yang Digunakan

- PHP 8.2
- CodeIgniter 3.1.13
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap / AdminLTE

## Fitur Aplikasi

1. Login dan logout admin.
2. Dashboard admin.
3. Pengelolaan kategori kosmetik.
4. Tambah kategori.
5. Edit kategori.
6. Hapus kategori.
7. Pengelolaan produk kosmetik.
8. Tambah produk.
9. Edit produk.
10. Hapus produk.
11. Upload gambar produk.
12. Validasi formulir.

## Struktur Database

Database yang digunakan bernama `pweb_tugas`, dengan tabel:

1. `users` — menyimpan data pengguna.
2. `kategori` — menyimpan data kategori kosmetik.
3. `produk` — menyimpan data produk kosmetik.

Tabel produk memiliki relasi dengan tabel kategori melalui `kategori_id`.

## Cara Menjalankan Project

1. Pastikan XAMPP sudah terinstal.
2. Aktifkan Apache dan MySQL.
3. Salin folder project ke dalam folder `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `pweb_tugas`.
6. Import file `database/pweb_tugas.sql`.
7. Sesuaikan konfigurasi database pada `application/config/database.php`.
8. Buka aplikasi melalui browser:

   `http://localhost/pweb-25010110049/`

## Akun Login Admin

- Email: admin@pweb.test
- Password: admin123

## Pengembang

**Rhifalina Hasanah**  
NIM: 25010110049  
Kelas: A  
Program Studi S1 Ilmu Komputer  
Universitas Bumigora

