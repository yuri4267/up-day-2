<?php

interface PaymentMethod
{
    public function pay($amount);

    public function getName();
}

class CardPayment implements PaymentMethod
{
    public function pay($amount)
    {
        echo "Оплата картой: $amount руб. Комиссия 0%.<br>";
    }

    public function getName()
    {
        return "Банковская карта";
    }
}

class SbpPayment implements PaymentMethod
{
    public function pay($amount)
    {
        echo "Оплата по СБП: $amount руб. Переведите по QR-коду.<br>";
    }

    public function getName()
    {
        return "СБП";
    }
}

// функция принимает ЛЮБОЙ объект, реализующий интерфейс
function checkout(PaymentMethod $method, $amount)
{
    echo "Способ: " . $method->getName() . "<br>";
    $method->pay($amount);
}

checkout(new CardPayment(), 1500);
checkout(new SbpPayment(), 800);