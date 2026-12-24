<?php 
namespace AgroManager\Contracts;
interface PoweredInterface
{
    public function getPercentage(): float;
    public function refule(float $amount): static; 
}