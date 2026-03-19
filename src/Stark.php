<?php

declare(strict_types=1);

namespace MythicalCreatures;

class Stark{
    public function __construct(
        private string $name,
        private string $location = 'Winterfell',
        private bool $safe = false,
        private string $houseWords = 'Winter is Coming'
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function isSafe(): bool
    {
        return $this->safe;
    }

    public function setSafe(bool $status): void
    {
        $this->safe = $status;
    }

    public function getHouseWords(): string
    {
        return $this->houseWords;
    }
}