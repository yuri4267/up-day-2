<?php

class Vehicle
{
    public $brand;
    public $speed;

    public function __construct($brand, $speed)
    {
        $this->brand = $brand;
        $this->speed = $speed;
    }

    public function move()
    {
        echo "{$this->brand} движется со скоростью {$this->speed} км/ч<br>";
    }
}

// Car наследует всё от Vehicle
class Car extends Vehicle
{
    public $doors;

    public function __construct($brand, $speed, $doors)
    {
        parent::__construct($brand, $speed);  // вызов конструктора родителя
        $this->doors = $doors;
    }

    // переопределение метода родителя
    public function move()
    {
        echo "Автомобиль {$this->brand} ({$this->doors} дв.) едет по дороге<br>";
    }
}

class Bike extends Vehicle
{
    public function move()
    {
        echo "Велосипед {$this->brand} катит по велодорожке<br>";
    }
}

$car = new Car("Lada", 120, 4);
$bike = new Bike("Stels", 25);
$car->move();    // версия Car
$bike->move();   // версия Bike