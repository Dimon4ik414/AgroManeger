<?php

namespace Equipment;

use Plants\Plant;

abstract class Transport extends \Physical
{
    public private(set) float $fuel = 0.0 {
        set(float $value_fuel) {
            if ($value_fuel < 0.0) {
                throw new \InvalidArgumentException('Объём топлива не может быть отрицательным.');
            }

            $this->fuel = max(0.0, min(100.0, $value_fuel));
        }
    }

    public function getPercentage(): float
    {
        return $this->fuel;
    }

    public function refuel(float $amount): static
    {
        if ($amount < 0.0) {
            throw new \InvalidArgumentException('Количество топлива для заправки не может быть отрицательным.');
        }

        $this->fuel = $this->fuel + $amount;

        return $this;
    }

    abstract public function processLand(\Field $field): void;

    abstract public function plant(Plant $crop, \Field $field): void;
}
