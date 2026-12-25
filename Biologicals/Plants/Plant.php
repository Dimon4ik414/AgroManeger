<?php 

namespace Plants;

use Entity;

class Plant extends Entity{
    public private(set) float $water{
        set(float $value_water){
            if($value_water<0.0){
                throw new \InvalidArgumentException('Уровень воды не может быть отрицательным.');
            }
           $this->water = $value_water;
           
        }
    }
}