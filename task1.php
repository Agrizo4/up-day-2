<?php
class Fraction {
    private $numerator;
    private $denominator;
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;

        if($denominator === 0) {
            $denominator = self::DEFAULT_DENOMINATOR;
            echo 'На 0 делить нельзя'.PHP_EOL;
        }

        $this->denominator = $denominator;

    }

    public function __toString()
    {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal()
    {
        return round($this->numerator/$this->denominator, 2);
    }

    public function __get($name)
    {
        if($name === 'decimal'){
            return $this->toDecimal();
        } else{
            return 'Нет такого свойсва';
        }
    }
}

$num1 = new Fraction(3, 4);
$num2 = new Fraction(10, 0);

echo $num1->decimal.PHP_EOL;
echo $num2->decimal;