<?php

use Animals\Animal;


class Dog extends Animal
{
    public function __construct(string $name = 'Dog',float $weight = 45 , int $age = 4)
    {
        parent::__construct($name,$weight,$age);
    }//Конструктор
    public function move():string {return "{$this->name} runs fast.";}
    public function sound():string {return "{$this->name} bark.";}
    public function purpose():string {return "{$this->name} to herd sheep.";}
}
