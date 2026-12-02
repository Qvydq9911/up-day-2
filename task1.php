<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = $pages;
    }

    private function validateYear($y) {
        $currentYear = date('Y');
        if ($y < 1450 || $y > $currentYear) {
            return 0;
        }
        return $y;
    }

    public function getInfo() {
        $yearText = $this->year > 0 ? "{$this->year} г." : "год неизвестен";
        return "\"{$this->title}\", {$this->author}, {$yearText}, {$this->pages} стр.";
    }

    public function isThick() {
        return $this->pages > 500;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }
}

echo ('Практическая работа №4: задание №1 - Класс Книга') . "\n";
$books = [
    new Book("Война и мир", "Л.Н.Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М.А.Булгаков", 1967, 480),
    new Book("Слово о полку Игореве", "Неизвестный автор", 1185, 120),
];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " - объёмное издание";
    }
    echo "\n";
}

$books[2]->setYear(2020);
echo "После setYear(2020): " . $books[2]->getYear() . "\n";
$books[2]->setYear(3000);
echo "После setYear(3000): " . $books[2]->getYear() . "\n";
?>