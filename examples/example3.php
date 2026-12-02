<?php

class Config
{
    private $data = [];   // все настройки хранятся здесь

    // срабатывает при ЧТЕНИИ недоступного свойства
    public function __get($key)
    {
        return $this->data[$key] ?? "(не задано)";
    }

    // срабатывает при ЗАПИСИ в недоступное свойство
    public function __set($key, $value)
    {
        echo "[Сохраняю настройку: $key]<br>";
        $this->data[$key] = $value;
    }

    // срабатывает при isset($obj->key)
    public function __isset($key)
    {
        return isset($this->data[$key]);
    }
}

$cfg = new Config();
$cfg->siteName = "Мой сайт";    // сработал __set
$cfg->theme = "тёмная";      // сработал __set

echo $cfg->siteName . "<br>";   // сработал __get
echo $cfg->language . "<br>";  // "(не задано)" — ошибки нет!

var_dump(isset($cfg->theme));    // true — сработал __isset