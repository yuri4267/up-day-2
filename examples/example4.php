<?php

class Finder
{
    private $items = [
        "apple" => "яблоко",
        "house" => "дом",
        "cat" => "кот",
    ];

    public function __call($name, $args)
    {
        // вызов вида $f->findApple() → ищем ключ "apple"
        if (str_starts_with($name, "find")) {
            $key = strtolower(substr($name, 4));
            return $this->items[$key] ?? "перевод не найден";
        }
        return "Метод $name не поддерживается";
    }
}

$f = new Finder();
echo $f->findApple() . "<br>";  // "яблоко"
echo $f->findCat() . "<br>";    // "кот"
echo $f->findDog() . "<br>";    // "перевод не найден"
echo $f->deleteAll() . "<br>";  // "Метод deleteAll не поддерживается"