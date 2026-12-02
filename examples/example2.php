<?php

class Product
{
    public $title;
    public $price;

    public function __construct($title, $price)
    {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo()
    {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent)
    {
        return $this->price - $this->price * $percent / 100;
    }
}

$phone = new Product("Смартфон", 25000);
$phone->printInfo();
echo "Со скидкой 10%: " . $phone->priceWithDiscount(10) . " руб.<br>";

$book = new Product("Учебник по PHP", 900);
$book->printInfo();