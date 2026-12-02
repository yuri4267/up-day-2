<?php

class BankAccount
{
    private $balance = 0;   // снаружи менять НЕЛЬЗЯ
    public $owner;

    public function __construct($owner)
    {
        $this->owner = $owner;
    }

    // «сеттер»: изменяет баланс с проверкой
    public function deposit($amount)
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw($amount)
    {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;  // недостаточно средств
    }

    // «геттер»: только чтение
    public function getBalance()
    {
        return $this->balance;
    }
}

$acc = new BankAccount("Иван");
$acc->deposit(1000);
$acc->withdraw(300);
// $acc->balance = -99999;  // ОШИБКА! свойство private
echo "Баланс: " . $acc->getBalance() . " руб.";   // 700