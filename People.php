<?php
// abstraction
abstract class People {
  public $name;
  public function __construct($name) {
    $this->name = $name;
  }
  abstract public function feeling();
}

class Woman extends People {
  public function feeling(){
    echo "{$this->name} is a happy woman";
  }
}