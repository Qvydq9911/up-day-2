<?php
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} - {$this->price} руб." . "\n";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart
{
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
           $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "--- Чек ---" . "\n";
        foreach ($this->items as $i => $item) {
            echo ($i + 1) . ". {$item->title} - {$item->price} руб." . "\n";
        }
        echo "Количество товаров: " . $this->getCount() . "\n";

        $total = $this->getTotal();
        echo "Сумма: {$total} руб." . "\n";

        if ($total > 10000) {
            $discount = $total * 5 / 100;
            echo "Скидка 5%: -{$discount} руб." . "\n";
            echo "К оплате: " . ($total - $discount) . " руб.". "\n";
        } else {
            echo "К оплате: {$total} руб." . "\n";
        }
    }
}

echo ('Практическая работа №4: задание №2 - Корзина интернет-магазина') . "\n";
$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Учебник по PHP", 900));
$cart->addProduct(new Product("Чехол", 700));
$cart->printReceipt();

echo "\n";

$cart2 = new Cart();
$cart2->addProduct(new Product("Учебник по PHP", 900));
$cart2->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts . "\n";
?>