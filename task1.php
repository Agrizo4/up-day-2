<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    private function validateYear($y)
    {
        if($y < 1450 || $y > date('Y')) {
            return 0;
        } else{
            return $y;
        }
    }
    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = $pages;
    }

    public function getInfo() {
        $info =  "'$this->title', $this->author, $this->year г., $this->pages стр.";
        if($this->isThick()){
            $info .= ' — объёмное издание';
            return $info;
        }
        return $info;
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($y)
    {
        $this->year = $this->validateYear($y);
    }

}

$book1 = new Book('Название1', "Автор1", 2000, 501);
$book2 = new Book('Название2', "Автор2", 1449, 200);
$book3 = new Book('Название3', "Автор3", 2026, 250);

echo $book1->getInfo() . PHP_EOL;
echo $book2->getInfo() . PHP_EOL;
echo $book3->getInfo() . PHP_EOL;