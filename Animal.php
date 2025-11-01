<?php

//encapsulation
class Animal{
    private $name;
    private $sound;
    
    public function __construct($name, $sound){
        $this->name=$name;
        $this->sound=$sound;
    }
    public function getName(){
        return $this->name;
    }
    public function setName($name){
        $this->name=$name;
    }
    public function getSound(){
        return $this->sound;
    }
    public function setSound($sound){
        $this->sound=$sound;
    }
    public function behavior(){
        echo "{$this->name} is a good animal";
    }
}