<?php

namespace Transport;
use Entity;

abstract class Transport extends Entity{
    public private(set) float $fuel{
        set(float $value_fuel){
            if($value_fuel<0.0){
                throw new \InvalidArgumentException('Объём толиво не может быть отрицательным.');
            }
           $this->fuel = max(0.0,min(100.0));
        }
    }


    public function getPercentage(): float {
        return $this->fuel; 
    }
    // public function refuel(float $amount): static {
    //     $this -> fuel;
    // }
}