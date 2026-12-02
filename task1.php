<?php
abstract class Animal
{
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce()
    {
        echo "Меня зовут $this->name, и я говорю: {$this->makeSound()}".PHP_EOL;
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function makeSound(){
        return 'Гав';
    }

    public function play()
    {
        return 'Собака играет'.PHP_EOL;
    }

}

Class Cat extends Animal implements Pet {
    public function makeSound(){
        return 'Мяу!';
    }

    public function play()
    {
        return 'Кошка играет'.PHP_EOL;
    }
}

Class Cow extends Animal{
    public function makeSound(){
        return 'Му-у!';
    }
}

$dog = new Dog('Бобик');
$cat = new Cat('Муська');
$cow = new Cow('Пятнышко');


foreach ([$dog, $cat, $cow] as $animal) {
    echo $animal->introduce();
}

foreach ([$dog, $cat, $cow] as $animal) {
    if($animal instanceof Pet){
        echo $animal->play();
    }
}