<?php

class Entities
{
    private $entities = [];
    
    public function getEntities()
    {
        return $this->entities;
    }

    public function addEntity($entity)
    {
        $this->entities[] = $entity;
    }

    public function clearEntities()
    {
        $this->entities = [];
    }
}
