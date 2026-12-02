<?php

trait Logger
{
    public function log($message)
    {
        $time = date("H:i:s");
        echo "[$time] $message<br>";
    }
}

trait HasTimestamps
{
    public $createdAt;

    public function markCreated()
    {
        $this->createdAt = date("d.m.Y H:i");
    }
}

class Order
{
    use Logger, HasTimestamps;

    // подключили сразу два трейта

    public function __construct()
    {
        $this->markCreated();
        $this->log("Заказ создан");
    }
}

class Article
{
    use Logger;

    // а здесь нужен только логгер

    public function publish()
    {
        $this->log("Статья опубликована");
    }
}

$order = new Order();
(new Article())->publish();