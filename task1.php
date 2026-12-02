<?php
declare(strict_types=1);

class Fraction
{
    private int|float $numerator;
    private int|float $denominator;

    const DEFAULT_DENOMINATOR = 1;

    public function __construct(int $numerator, int $denominator)
    {
        $this->numerator = $numerator;
        if ($denominator === 0) {
            $this->denominator = self::DEFAULT_DENOMINATOR;
            echo "ПРЕДУПРЕЖДЕНИЕ: знаменатель не может быть равен нулю, поэтому был изменен на " . self::DEFAULT_DENOMINATOR . PHP_EOL;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString(): string
    {
        return sprintf("%d/%d", $this->numerator, $this->denominator);
    }

    public function toDecimal(): float
    {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name)
    {
        if ($name === "decimal") {
            return $this->toDecimal();
        }
        return $this->$name ?? "нет такого свойства";
    }
}

$frac1 = new Fraction(3, 4);
$frac2 = new Fraction(10, 0);

foreach ([$frac1, $frac2] as $frac) {
    echo $frac . PHP_EOL;
    echo $frac->decimal . PHP_EOL;
}