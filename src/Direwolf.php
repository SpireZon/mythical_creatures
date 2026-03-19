<?php

declare(strict_types=1);

namespace MythicalCreatures;

class Direwolf {
    public function __construct(
        private string $name,
        private string $home = 'Beyond the Wall',
        private string $size = 'Massive',
        private array $starksToProtect = []
    ) {}

    public function getName(): string {
        return $this->name;
    }

    public function getHome(): string {
        return $this->home;
    }

    public function getSize(): string {
        return $this->size;
    }

    public function getStarksToProtect(): array {
        return $this->starksToProtect;
    }

    public function protects(Stark $stark): void {
        if ($this->home === $stark->getLocation() && count($this->starksToProtect) < 2) {
            $this->starksToProtect[] = $stark;
            $stark->setSafe(true);
        }
    }

    public function leaves(Stark $stark): Stark {
        foreach ($this->starksToProtect as $key => $protectedStark) {
            if ($protectedStark === $stark) {
                unset($this->starksToProtect[$key]);
                $this->starksToProtect = array_values($this->starksToProtect);
                $stark->setSafe(false);
            }
        }
        return $stark;
    }

    public function huntsWhiteWalkers(): bool {
        return empty($this->starksToProtect);
    }
}