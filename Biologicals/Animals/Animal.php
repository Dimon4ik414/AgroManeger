<?php 

namespace Animals;

use Entity;

class Animal extends Entity{
    public private(set) float $weight{
        set(float $value_weight){
            if($value_weight<0.0){
                throw new \InvalidArgumentException('Значение должно быть отлично от нуля.');
            }
           $this->weight = $value_weight  ;
        }
    }
    public private(set) float $age {
        set(float $value_age){
            if($value_age<0.0){
                throw new \InvalidArgumentException('Значение должно быть больше нуля.');
            }
            $this->age = $value_age; 
        }
    }
        public private(set) float $rise{
        set(float $value_rise){
            if($value_rise<=0.5){
                throw new \InvalidArgumentException('Значение должно быть больше или равен 0.5 метра.');
            }
            $this->rise = $value_rise;
        }
    }
    public function __counstruct(float $weight, float $age, float $rise){
        $this->$weight = $weight;
        $this->$age = $age;
        $this->$rise = $rise;
    }
    public function describe(): string 
    {
        return sprintf(
            '%s "%s":%. 1f kg, %d y.o',
            static::class,
            $this->weight,
            $this->rise,
            $this->age,
            
        );
    }
 }