# Sistem Manajemen Data Buku Perpustakaan

Aplikasi manajemen data buku perpustakaan berbasis **Laravel**, **MySQL (`db_perpustakaan`)**, dan **AdminLTE 3 + DataTables** dengan tema **Modern Indigo & Teal**, dilengkapi layanan **RESTful API**.

## Fitur Utama
- **Manajemen Data Buku (CRUD Web):** Tampil, tambah, edit, dan hapus data buku dengan relasi kategori (`kategori` dan `buku` menggunakan *primary key* bertipe `string`).
- **Antarmuka Modern Indigo & Teal:** Menggunakan AdminLTE 3, Plus Jakarta Sans, DataTables, serta *badge* kategori.
- **RESTful API:** Endpoint JSON (`GET /api/buku`, `POST /api/buku`, `PUT /api/buku/update/{id}`, dan `DELETE /api/buku/destroy/{id}`).

## Teknologi yang Digunakan
- Laravel & PHP
- MySQL (`db_perpustakaan`)
- AdminLTE 3, Bootstrap 4, jQuery, DataTables

## Cara Menjalankan di Lokal
1. Clone repository:
   ```bash
   git clone [https://github.com/mahesadzia/sistem-manajemen-buku-perpustakaan.git](https://github.com/mahesadzia/sistem-manajemen-buku-perpustakaan.git)
   cd sistem-manajemen-buku-perpustakaan
