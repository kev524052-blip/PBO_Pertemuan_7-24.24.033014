<?php
declare(strict_types=1);

// LAB 7 — Trait, Namespace, Composer, dan Git

require __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

echo "========================================\n";
echo "       PROGRAM PBO PERTEMUAN 7\n";
echo " TRAIT, NAMESPACE, COMPOSER, DAN GIT\n";
echo "========================================\n";
echo "Nama : Ahmad Maulandani Kevin\n";
echo "NIM  : 24.24.033014\n";
echo "Prodi: Informatika\n\n";

$buku = new Buku("Pemrograman PHP", "Doddy Teguh Yuwono");
$anggota = new Anggota("Ahmad Maulandani Kevin", "kevin@email.com");

echo "=== DATA BUKU ===\n";
echo $buku->info() . "\n";
echo "Dibuat pada: " . $buku->getCreatedAt()->format('d-m-Y H:i:s') . "\n\n";

echo "=== DATA ANGGOTA ===\n";
echo $anggota->info() . "\n";
echo "Dibuat pada: " . $anggota->getCreatedAt()->format('d-m-Y H:i:s') . "\n\n";

echo "=== PROSES PEMINJAMAN ===\n";
$peminjaman = new Peminjaman($buku, $anggota);
echo $peminjaman->proses() . "\n\n";

// Demonstrasi method touch() dari trait
$buku->touch();
echo "Waktu pembaruan buku: " . $buku->getCreatedAt()->format('d-m-Y H:i:s') . "\n";

echo "\n========================================\n";
echo "       PROGRAM SELESAI\n";
echo "========================================\n";
