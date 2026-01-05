<?php

// main class
class Vehicle {

    public $make;
    public $model;

    protected $speed; // Encapsulation: protected 

    // Constructor using $this keyword
    public function __construct($make, $model) {
        $this->make = $make;
        $this->model = $model;
        $this->speed = 0;
    }

    // Getter method for speed/ encapsulation
    public function getSpeed() {
        return $this->speed;
    }

    // Setter method for speed
    public function setSpeed($speed) {
        $this->speed = $speed;
    }

    // Method  override
    public function move() {
        return "Vehicle is moving at " . $this->speed . " km/h.";
    }
}

// Child class used inheritance(extends)
class Car extends Vehicle {

    //  overriding (parent method replace)
    public function move() {
        return "Car is moving at " . $this->getSpeed() . " km/h.";
    }

    // Overriding with parent:: (parent method extended/add extra behavior)
    public function moveWithParent() {
        return parent::move() . " This method extends parent method.";
    }
}

// whwn i create object automatically call contructed value
$car = new Car("Toyota", "Corolla");
$car->setSpeed(100);

//  overriding
echo $car->move() . "<br>";

// Overriding with parent::
echo $car->moveWithParent();

?>
