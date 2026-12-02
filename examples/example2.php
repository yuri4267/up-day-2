<?php

abstract class Shape
{
    public $name;

    // абстрактный метод: тела нет, потомки ОБЯЗАНЫ его написать
    abstract public function getArea();

    // обычный метод: общий для всех потомков
    public function describe()
    {
        echo "{$this->name}: площадь = " . $this->getArea() . "<br>";
    }
}

class Rectangle extends Shape
{
    public $w, $h;

    public function __construct($w, $h)
    {
        $this->name = "Прямоугольник";
        $this->w = $w;
        $this->h = $h;
    }

    public function getArea()
    {
        return $this->w * $this->h;
    }
}

class Circle extends Shape
{
    public $r;

    public function __construct($r)
    {
        $this->name = "Круг";
        $this->r = $r;
    }

    public function getArea()
    {
        return round(3.14159 * $this->r ** 2, 2);
    }
}

// new Shape();  // ОШИБКА: абстрактный класс нельзя создать!
(new Rectangle(5, 4))->describe();   // Прямоугольник: площадь = 20
(new Circle(3))->describe();        // Круг: площадь = 28.27