<?php
declare(strict_types=1);

class GameCharacter
{
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private string $name;
    private int $hp;
    private int $level;
    private array $log = [];

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "персонаж создан";
    }

    public function takeDamage(int $dmg): void
    {
        $this->hp = max($this->hp - $dmg, 0);
    }

    public function heal(int $amount): void
    {
        $this->hp = min($this->hp + $amount, self::MAX_HP);
    }

    public function levelUp(): void
    {
        $this->level++;
    }

    public function __toString(): string
    {
        return sprintf("Герой %s: HP %d/%d, уровень %d", $this->name, $this->hp, self::MAX_HP, $this->level);
    }

    public function __call($name, $args): void
    {
        if (str_starts_with($name, "attackWith")) {
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $opp = $args[0][rand(0, count($args[0]) - 1)];
            $this->log[] = sprintf("Атака оружием %s: урон %d, противник: %s", mb_substr($name, 10), $dmg, $opp);
        } else {
            echo "Такой способности нет";
        }
    }

    public function printLog()
    {
        echo "<ol>" . PHP_EOL;
        foreach ($this->log as $log) {
            echo "\t" . "<li>" . $log . "</li>" . PHP_EOL;
        }
        echo "</ol>" . PHP_EOL;
    }
}

$char = new GameCharacter("Chara");

$char->attackWithSword(['враг1', 'враг2', 'yzbek']);
$char->attackWithKnife(['враг1', 'враг2', 'yzbek']);
$char->attackWithBanana(['враг1', 'враг2', 'yzbek']);


$char->takeDamage(20);
$char->heal(10);
$char->levelUp();

echo $char . PHP_EOL;

$char->printLog();