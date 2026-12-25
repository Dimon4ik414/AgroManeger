<?php

namespace Tool;

abstract class Tool extends \Physical
{
    public function __construct(
        string $id,
        string $name,
        public readonly string $category = 'general',
        float $wear = 0.0,
    ) {
        parent::__construct($id, $name, $wear);
    }

    abstract public function useTool(\Entity $target): void;
}
