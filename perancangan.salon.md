# PERANCANGAN PROJECT CRUD LARAVEL 12

## Studi Kasus: Sistem Data Entri Pelanggan Salon

### 1. Identitas Project

-   **Nama project:** Sistem Informasi Data Pelanggan Salon
-   **Framework:** Laravel 12
-   **Jenis aplikasi:** Aplikasi berbasis web
-   **Studi kasus:** Pencatatan dan pengelolaan data pelanggan salon

### 2. Latar Belakang

Salon membutuhkan pencatatan data pelanggan agar informasi pelanggan
tersimpan dengan rapi dan mudah ditemukan. Jika pencatatan dilakukan
secara manual, data berisiko hilang, rusak, atau tercatat lebih dari
satu kali. Oleh karena itu, dirancang aplikasi CRUD berbasis Laravel 12
untuk membantu admin mengelola data pelanggan salon.

### 3. Tujuan

1.  Mempermudah pencatatan data pelanggan salon.
2.  Memudahkan admin melihat dan mencari data pelanggan.
3.  Memungkinkan admin menambah, mengubah, dan menghapus data.
4.  Mengurangi kesalahan pencatatan.
5.  Menerapkan konsep CRUD menggunakan Laravel 12.

### 4. Ruang Lingkup dan Pengguna

Aplikasi digunakan oleh admin salon untuk mengelola data pelanggan. Pada
versi awal, aplikasi berfokus pada pengelolaan data pelanggan dan belum
mencakup transaksi pembayaran, stok produk, maupun pengelolaan karyawan.

### 5. Fitur Utama

  No.   Fitur      Keterangan
  ----- ---------- -----------------------------------------------------
  1     Create     Menambahkan data pelanggan baru.
  2     Read       Menampilkan daftar dan detail data pelanggan.
  3     Update     Mengubah informasi pelanggan.
  4     Delete     Menghapus data pelanggan.
  5     Validasi   Memeriksa agar data wajib terisi dan sesuai format.

### 6. Rancangan Data

Data pelanggan yang disimpan:

  No.   Nama Field       Tipe Data      Keterangan
  ----- ---------------- -------------- --------------------------------
  1     id               BIGINT         Primary key, dibuat otomatis.
  2     nama             VARCHAR(100)   Nama lengkap pelanggan.
  3     jenis_kelamin    VARCHAR(20)    Laki-laki atau Perempuan.
  4     no_hp            VARCHAR(20)    Nomor telepon pelanggan.
  5     alamat           TEXT           Alamat pelanggan.
  6     layanan          VARCHAR(100)   Layanan salon yang dipilih.
  7     tanggal_daftar   DATE           Tanggal pelanggan didaftarkan.
  8     created_at       TIMESTAMP      Waktu data dibuat.
  9     updated_at       TIMESTAMP      Waktu data diperbarui.

**Nama database:** `db_salon`\
**Nama tabel:** `pelanggans`

Setiap pelanggan memiliki ID yang berbeda sebagai primary key. Tabel
`pelanggans` berdiri sendiri pada rancangan awal sehingga belum
membutuhkan tabel relasi.

### 7. Rancangan Halaman

1.  **Halaman utama/data pelanggan:** menampilkan judul aplikasi, jumlah
    pelanggan (jika ditambahkan), tabel data pelanggan, serta tombol
    Tambah, Edit, dan Hapus.
2.  **Halaman tambah pelanggan:** berisi formulir nama, jenis kelamin,
    nomor HP, alamat, layanan, dan tanggal daftar.
3.  **Halaman edit pelanggan:** menampilkan data yang sudah tersimpan
    agar admin dapat memperbaruinya.
4.  **Konfirmasi hapus:** meminta konfirmasi sebelum data pelanggan
    dihapus.

### 8. Alur Penggunaan

1.  Admin membuka aplikasi.
2.  Sistem menampilkan daftar pelanggan.
3.  Admin memilih Tambah Pelanggan untuk memasukkan data baru.
4.  Sistem memvalidasi data, lalu menyimpannya ke database.
5.  Data yang tersimpan ditampilkan pada daftar pelanggan.
6.  Admin dapat memilih Edit untuk memperbarui data.
7.  Admin dapat memilih Hapus dan mengonfirmasi penghapusan data.

### 9. Rancangan Route

  Method      URL                             Fungsi
  ----------- ------------------------------- -------------------------------
  GET         `/pelanggan`                    Menampilkan daftar pelanggan.
  GET         `/pelanggan/create`             Menampilkan formulir tambah.
  POST        `/pelanggan`                    Menyimpan pelanggan baru.
  GET         `/pelanggan/{pelanggan}/edit`   Menampilkan formulir edit.
  PUT/PATCH   `/pelanggan/{pelanggan}`        Memperbarui data pelanggan.
  DELETE      `/pelanggan/{pelanggan}`        Menghapus data pelanggan.

Route dapat dibuat menggunakan
`Route::resource('pelanggan', PelangganController::class);` pada
`routes/web.php`.

### 10. Rancangan Struktur File

``` text
salon_laravel/
├── app/
│   ├── Models/
│   │   └── Pelanggan.php
│   └── Http/
│       └── Controllers/
│           └── PelangganController.php
├── database/
│   └── migrations/
│       └── xxxx_xx_xx_create_pelanggans_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── pelanggan/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
└── routes/
    └── web.php
```

Nama file migration akan dibuat otomatis oleh Laravel ketika perintah
migration dijalankan.

### 11. Teknologi yang Digunakan

-   **Laravel 12:** framework pengembangan aplikasi.
-   **PHP:** bahasa pemrograman.
-   **MySQL:** database untuk menyimpan data pelanggan.
-   **Laragon:** lingkungan server lokal.
-   **Visual Studio Code:** editor kode program.
-   **Bootstrap 5:** membantu membuat tampilan aplikasi.

### 12. Rancangan Tampilan

Tampilan aplikasi direncanakan menggunakan warna pink pastel dan putih
agar sesuai dengan tema salon. Halaman dibuat sederhana, dengan tabel
pelanggan yang mudah dibaca serta tombol aksi yang jelas. Tampilan tetap
dibuat responsif agar nyaman digunakan melalui komputer maupun ponsel.

### 13. Pengujian yang Direncanakan

  -----------------------------------------------------------------------
  No.                     Skenario                Hasil yang Diharapkan
  ----------------------- ----------------------- -----------------------
  1                       Menambahkan data        Data berhasil disimpan
                          pelanggan dengan        dan tampil di tabel.
                          lengkap                 

  2                       Mengosongkan kolom      Sistem menampilkan
                          wajib                   pesan validasi.

  3                       Membuka daftar          Data pelanggan tampil
                          pelanggan               dengan benar.

  4                       Mengubah data pelanggan Perubahan berhasil
                                                  disimpan.

  5                       Menghapus data          Data terhapus setelah
                          pelanggan               konfirmasi.
  -----------------------------------------------------------------------

### 14. Kesimpulan

Sistem Informasi Data Pelanggan Salon merupakan project CRUD sederhana
menggunakan Laravel 12. Aplikasi dirancang untuk membantu admin mencatat
dan mengelola informasi pelanggan melalui fitur tambah, tampil, edit,
dan hapus. Dengan sistem ini, data pelanggan diharapkan tersimpan lebih
rapi, mudah dicari, dan lebih mudah diperbarui.
