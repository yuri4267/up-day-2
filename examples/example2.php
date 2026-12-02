<?php

class Person
{
    public $name;
    public $age;

    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
        echo "[Создан объект Person: $name]<br>";
    }

    // Позволяет выводить объект через echo
    public function __toString()
    {
        return "{$this->name}, {$this->age} лет";
    }

    public function __destruct()
    {
        echo "[Объект {$this->name} удалён]<br>";
    }
}

$p = new Person("Иван", 20);
echo $p . "<br>";   // сработал __toString: "Иван, 20 лет"
// в конце скрипта сработает __destruct