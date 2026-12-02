<?php

class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.\n";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }

    public function getPrice()
    {
        return $this->price;
    }
}

$phone = new Product("Смартфон", 25000);
$book = new Product("Учебник по PHP", 900);

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct()
    {
        $this->items = [];
        self::$totalCarts++;
    }

    public function addProduct(Product $p)
    {

        $this->items[] = $p;
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getPrice();
        }
        return "Общая сумма: $total";
    }

    public function getCount()
    {
        $count = count($this->items);
        return  "Текущее кол-во товаров: $count";
    }

    public static function getTotalCarts() {
        return self::$totalCarts;
    }

    public function printReceipt()
    {
        echo 'Текущий чек'.PHP_EOL;
        $totalSum = 0;
        $discount = 0;
        foreach ($this->items as $item) {
            $item->printInfo();
            $totalSum += $item->getPrice();
        }

        if($totalSum > 10000) {
            $discount = $totalSum * 0.05;
            $totalSum -= $discount;
        }
        echo $this->getCount().PHP_EOL;
        echo "Cкидка: $discount".PHP_EOL;
        echo "К оплате: $totalSum".PHP_EOL;

    }

}

$cart = new Cart();
$cart2 = new Cart();
$cart->addProduct($phone);
$cart2->addProduct($phone);
$cart->addProduct($phone);
$cart2->addProduct($phone);
$cart->addProduct($book);
$cart2->addProduct($book);
$cart->printReceipt();
echo "Кол-во созданных корзин:  {$cart->getTotalCarts()}";
