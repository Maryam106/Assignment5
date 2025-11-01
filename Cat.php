<?php

//inheritance 
class Cat extends Animal{
   public function legs(){
    echo "{$this->getName()} has 4 legs";
   }
}