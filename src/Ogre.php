<?php

declare(strict_types=1);

namespace MythicalCreatures;

class Ogre{
    private int $swings = 0;

    public function __construct(
        private string $name,
        private string $home = 'Swamp'
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getHome(): string
    {
        return $this->home;
    }

    public function getSwings(): int
    {
        return $this->swings;
    }

    public function encounter(Human $human): void
    {
        $human->incrementEncounters();
        if ($human->noticesOgre()) {
            $this->swingAt($human);
        }
    }

    public function swingAt(Human $human): void
    {
        $this->swings++;
        if ($this->swings % 2 === 0) {
            $human->setKnockedOut(true);
        }
    }

    public function apologize(Human $human): void
    {
        $human->setKnockedOut(false);
    }
}