<?php

class Student
{
    public $name;    // свойство: имя
    public $group;   // свойство: группа

    // метод: действие объекта
    public function introduce()
    {
        echo "Привет! Я {$this->name} из группы {$this->group}.<br>";
    }
}

// Создаём объекты (экземпляры класса)
$ivan = new Student();
$ivan->name = "Иван";
$ivan->group = "ИС-21";
$ivan->introduce();

$maria = new Student();
$maria->name = "Мария";
$maria->group = "ИС-22";
$maria->introduce();

$nikita = new Student();
$nikita->name = "Никита";
$nikita->group = "ИС-472";
$nikita->introduce();