<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama,
        public string $email
    ) {
        $this->initializeTimestamp();
    }

    public function info(): string
    {
        return "Anggota: {$this->nama} | Email: {$this->email}";
    }
}
