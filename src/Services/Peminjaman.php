<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    public function __construct(
        private Buku $buku,
        private Anggota $anggota
    ) {
    }

    public function proses(): string
    {
        return "{$this->anggota->nama} meminjam buku \"{$this->buku->judul}\".";
    }

    public function detail(): array
    {
        return [
            'buku' => $this->buku->judul,
            'anggota' => $this->anggota->nama,
        ];
    }
}
