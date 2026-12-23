<?php

use Animals\Animal;

class Sheep extends Animal
{

    public float $woolLength = 0.0 {
        set(float $value_wool) {
             // Хук set: срабатывает автоматически при попытке записать новое значение в $woolLength
            if ($value_wool < 0) {
                throw new InvalidArgumentException("Длина шерсти не может быть отрицательной.");
            }
            // Если всё отлично, сохраняем новое значение в свойство 
            $this->woolLength = $value_wool;
        }
    }

    public float $milkVolume = 0.0 {
        set(float $value_milk) {
            // Хук set: срабатывает автоматически при попытке записать новое значение в $milkVolume
            if ($value_milk < 0) {
                throw new InvalidArgumentException("Объём молока не может быть отрицательным.");
            }
            // Если всё отлично, сохраняем новое значение в свойство 
            $this->milkVolume = $value_milk;
        }
    }

    public function __construct(string $name = 'Sheep',float $weight = 50 , int $age = 10, float $woolLength = 2.0)
    {
        parent::__construct($name, $weight, $age);
        $this->woolLength = $woolLength;
    }
    public function move():string {return "{$this->name} walks slowly.";}
    public function sound():string {return "{$this->name} bleats.";}
    public function purpose():string {return "{$this->name} gives wool and milk.";}
}