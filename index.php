<?php
require_once ("Animal.php");
require_once ("Cat.php");
require_once ("People.php");
require_once ("Car.php");

$animal=new Animal("Dog", "bark");
echo "Encapsulation: <br>animal name {$animal->getName()}, animal sound {$animal->getSound()}<br><br>";

$cat=new Cat("cat", "meow");
echo "Inheritance : <br>animal name {$cat->getName()}, animal sound {$cat->getSound()}, ";
echo "{$cat->legs()}<br><br>";

$woman=new Woman("Maryam");
echo "Abstraction : <br>";
echo $woman->feeling()."<br><br>";

echo "Polymorphism : <br>";
$volvo= new Volvo();
echo $volvo->brand()."<br>";
$marcides= new Marcides();
echo $marcides->brand()."<br>";
$toyota= new Toyota();
echo $toyota->brand()."<br>";
