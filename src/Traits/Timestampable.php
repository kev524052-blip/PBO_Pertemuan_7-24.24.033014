<?php
declare(strict_types=1);

namespace App\Traits;

trait Timestampable
{
    protected \DateTimeImmutable $createdAt;

    public function initializeTimestamp(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function touch(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
