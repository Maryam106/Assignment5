<?php
// Polymorphism
interface Car{
    public function brand();
}

class Volvo implements Car{
    public function brand(){
        echo "Volvo";
    }

}
class Marcides implements Car{
    public function brand(){
        echo "Marcides";
    }
}

class Toyota implements Car{
    public function brand(){
        echo "Toyota";
    }
}