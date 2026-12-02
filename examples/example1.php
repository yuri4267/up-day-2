<?php

class Shop
{
    const TAX_RATE = 20;            // НДС, %
    const FREE_DELIVERY_FROM = 3000; // бесплатная доставка от, руб.
    const CURRENCY = "руб.";

    public static function priceWithTax($price)
    {
        return $price + $price * self::TAX_RATE / 100;
    }
}

$price = 2500;
echo "Цена с НДС: " . Shop::priceWithTax($price) . " " . Shop::CURRENCY . "<br>";

if ($price >= Shop::FREE_DELIVERY_FROM) {
    echo "Доставка бесплатная!";
} else {
    echo "До бесплатной доставки не хватает "
        . (Shop::FREE_DELIVERY_FROM - $price) . " " . Shop::CURRENCY;
}