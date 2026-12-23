<?php 

namespace Plants;

use Entity;

class Plant extends Entity{
    public private(set) float $water{
        set(float $value_water){
            // Хук set: срабатывает автоматически при попытке записать новое значение в $water
            if($value_water<0.0){
                throw new \InvalidArgumentException('');
            }
            // Если всё отлично, сохраняем новое значение в свойство 
           $this->water = $value_water;
           
        }
    }
}