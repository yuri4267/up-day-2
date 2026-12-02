<?php
declare(strict_types=1);

abstract class Animal
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    abstract public function makeSound(): string;

    public function introduce(): string
    {
        return "Меня зовут {$this->name}, и я говорю {$this->makeSound()}";
    }
}

interface Pet
{
    public function play(): string;
}

class Dog extends Animal implements Pet
{
    public function makeSound(): string
    {
        return "Гав!";
    }

    public function play(): string
    {
        return "dog play";
    }
}

class Cat extends Animal implements Pet
{
    public function makeSound(): string
    {
        return "Мяу!";
    }

    public function play(): string
    {
        return "cat play";
    }
}

class Cow extends Animal
{
    public function makeSound(): string
    {
        return "Му-у!";
    }
}

$animals = [new Dog("пэс"), new Cat("кiт"), new Cow("yzbek")];
foreach ($animals as $animal) {
    echo $animal->introduce() . PHP_EOL;
}

foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        echo $animal->play() . PHP_EOL;
    }
}