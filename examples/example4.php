<?php

class User
{
    public $name;
    public static $count = 0;   // общий для всех объектов

    public function __construct($name)
    {
        $this->name = $name;
        self::$count++;           // увеличиваем счётчик класса
    }

    public static function getCount()
    {
        return self::$count;
    }
}

new User("Анна");
new User("Борис");
new User("Вера");

echo "Создано пользователей: " . User::getCount();   // 3