<?php
interface Pet {
    public function play();
}

abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "\n";
    }
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} играет: приносит палку — апорт!\n";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} играет: гоняется за клубком!\n";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

echo "Практическая работа №6: задание №1 - Зоопарк: наследование и абстракция\n";

$zoo = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
];

foreach ($zoo as $animal) {
    $animal->introduce();
}

echo "\n";

foreach ($zoo as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    } else {
        echo "{$animal->name} - не домашний питомец, играть не будет.\n";
    }
}