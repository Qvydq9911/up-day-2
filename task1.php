<?php
class Fraction{

    private $numerator;
    private $denominator;

    const DEFAULT_NUMERATOR = 1;
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;

        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть 0. Установленно значение по умолчанию: " . self::DEFAULT_DENOMINATOR . "\n";
            $this->denominator = self::DEFAULT_NUMERATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name){
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

echo "Практическая работа №5: задание №1 - Класс Дробь" . "\n";

$f1 = new Fraction(3, 4);
echo "Дробь f1 (через echo): " . $f1 . "\n";
echo "Десятичное значение f1 (через -> decimal): " . $f1->decimal . "\n";

$f2 = new Fraction(10, 0);
echo "Дробь f2 (через echo): " . $f2 . "\n";
echo "Десятичное значение f2 (через -> decimal): " . $f2->decimal . "\n";
?>