<?php

use Animals\Animal;

class Sheep extends Animal
{
    public function __construct(string $name = 'Sheep',float $weight = 50 , int $age = 10)
    {
        parent::__construct($name,$weight,$age);
    }
    public function move():string {return "{$this->name} walks slowly.";}
    public function sound():string {return "{$this->name} bleats.";}
    public function purpose():string {return "{$this->name} gives wool.";}
}