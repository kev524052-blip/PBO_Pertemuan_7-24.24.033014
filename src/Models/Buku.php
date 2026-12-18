<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    public function __construct(
        public string $judul,
        public string $penulis
    ) {
        $this->initializeTimestamp();
    }

    public function info(): string
    {
        return "Buku: {$this->judul} | Penulis: {$this->penulis}";
    }
}
