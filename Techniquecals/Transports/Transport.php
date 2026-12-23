<?php

namespace Transport;
use Entity;

abstract class Transport extends Entity{
    public private(set) float $fuel{
        set(float $value_fuel){
            if($value_fuel<0.0){
                throw new \InvalidArgumentException('Объём толиво не может быть отрицательным.');
            }
           $this->fuel = $value_fuel;
        }
    }
}