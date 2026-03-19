<?php

declare(strict_types=1);

namespace MythicalCreatures;

class Stark
{
    private string $name;
    private string $location;
    private bool $safe;
    private string $houseWords;

    public function __construct(string $name, string $location = 'Winterfell', bool $safe = false, string $houseWords = 'Winter is Coming') {
        $this->name = $name;
        $this->location = $location;
        $this->safe = $safe;
        $this->houseWords = $houseWords;
    }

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