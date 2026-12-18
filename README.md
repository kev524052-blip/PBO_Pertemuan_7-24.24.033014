# PBO Pertemuan 7 — Perpustakaan

**Nama:** Ahmad Maulandani Kevin  
**NIM:** 24.24.033014  
**Program Studi:** Informatika

## Materi
Trait, Namespace, Composer, Autoload PSR-4, dan Git.

## Fitur
- Trait `Timestampable` menyediakan properti waktu pembuatan, `getCreatedAt()`, dan `touch()`.
- Model `Buku` dan `Anggota` menggunakan trait `Timestampable`.
- Namespace `App\\` dipetakan ke folder `src/` melalui Composer PSR-4.
- Service `Peminjaman` memproses peminjaman buku oleh anggota.
- `index.php` memuat autoloader Composer tanpa `require` manual untuk setiap class.

## Struktur folder
```text
PBO_Pertemuan_7/
├── src/
│   ├── Models/
│   │   ├── Buku.php
│   │   └── Anggota.php
│   ├── Services/
│   │   └── Peminjaman.php
│   └── Traits/
│       └── Timestampable.php
├── .gitignore
├── composer.json
├── index.php
└── README.md
```

## Cara menjalankan
Jalankan perintah dari folder proyek:

```bash
composer install
composer dump-autoload
php index.php
```

Folder `vendor/` tidak dimasukkan ke Git karena sudah diabaikan oleh `.gitignore`.

## Git
Buat minimal tiga commit dengan pesan yang menjelaskan perubahan, lalu hubungkan repository GitHub dan push.
