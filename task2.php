<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name)
    {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->addToLog("Персонаж '{$this->name}' создан. HP: {$this->hp}, Уровень: {$this->level}");
    }

    private function addToLog($message) {
        $this->log[] = $message;
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->addToLog("Получен урон: {$dmg}. Осталось HP: {$this->hp}");
    }

    public function heal($amount)
    {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->addToLog("Исцеление на {$amount} HP. Текущее HP: {$this->hp}");
    }

    public function levelUp()
    {
        $this->level++;
        $this->addToLog("Уровень повышен! Теперь уровень: {$this->level}");
    }

    public function __toString()
    {
       return "Герой {$this->name}: HP: {$this->hp}/" . self::MAX_HP . " уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $target = $args[0] ?? "неизвестная цель";

            $this->addToLog("Атака оружием {$weapon}: урон {$damage} по цели '{$target}'");
            return "Атака оружием {$weapon}: урон {$damage}";
        }
        return "Такой способности нет";
    }

    public function printLog() {
        echo "\n";
        foreach ($this->log as $entry) {
            echo "{$entry}" . "\n";
        }
        echo "\n";
    }
}

echo "Практическая работа №5: задание №2 - Игровой персонаж с журналом событий" . "\n";

$hero = new GameCharacter("Артур");

$hero->attackWithSword("Гоблин");
$hero->attackWithAxe("Орк");
$hero->attackWithBow("Скелет-лучник");

$hero->takeDamage(35);
$hero->heal(20);
$hero->levelUp();

echo $hero . "\n";

echo "Журнал событий:" . "\n";
$hero->printLog();

echo "Попытка вызвать несуществующий метод: " . $hero->flyToTheMoon() . "\n";
?>