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

class Cart
{
    private array $products = [];

    public static int $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    public function addProduct(Product $product): void
    {
        $this->products[] = $product;
    }

    public function getTotal(): float|int
    {
        $sum = 0;
        foreach ($this->products as $product) {
            $sum += $product->price;
        }
        return $sum;
    }

    public function getCount(): int
    {
        return count($this->products);
    }

    public function printReceipt()
    {
        $total = $this->getTotal();
        echo "------чек------" . PHP_EOL;
        foreach ($this->products as $product) {
            echo sprintf("%s: %d руб.", $product->title, $product->price) . PHP_EOL;
        }
        echo "Количество: " . $this->getCount() . PHP_EOL;
        echo "Итоговая сумма: " . $total . " руб." . PHP_EOL;
        if ($total > 5000) {
            echo PHP_EOL . "Сумма чека более 5000 руб., применена скидка 5%" . PHP_EOL;
            echo "Итоговая сумма со скидкой: " . round($total * 0.95, 2) . " руб." . PHP_EOL;
        }
    }
}

$phone = new Product("Смартфон", 25000);
$book = new Product("Учебник по PHP", 900);

$cart = new Cart();
foreach ([$phone, $book, $book, $phone] as $product) {
    $cart->addProduct($product);
}

$cart->printReceipt();


for ($i = 0; $i < 7; $i++) {
    new Cart();
}
echo PHP_EOL . "Всего корзин: " . Cart::$totalCarts;