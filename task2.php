<?php
class GameCharacter{
    const MAX_HP = 100, MIN_DAMAGE = 5, MAX_DAMAGE = 25;
    private $name, $hp, $level, $log = [];

    public function __construct($name){
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = 'Создание персонажа';
    }

    public function takeDamage($dmg)
    {
        if($dmg > $this->hp){
            $this->hp = 0;
            $this->log[] = 'Персонаж умер';
        } else{
            $this->hp -= $dmg;
            $this->log[] = 'Персонаж получает урон: '.$dmg;
        }


    }

    public function heal($amount)
    {
        if($amount + $this->hp > self::MAX_HP){
            $this->hp = self::MAX_HP;
            $this->log[] = 'ХП было повышено до максимума';
        } else{
            $this->hp += $amount;
            $this->log[] = 'Персонаж полечился на: '.$amount;
        }

    }

    public function levelUp()
    {
        $this->level++;
        $this->log[] = 'Повышение уровня';
    }

    public function __toString()
    {
        return "Герой {$this->name}: HP {$this->hp}/ ".self::MAX_HP.", уровень {$this->level}";
    }

    public function __call($name, $args)
    {
        if(str_starts_with($name, 'attackWith')){
            $opponents = $args[0];
            if (!empty($opponents)) {
                $opp = $opponents[array_rand(array_keys($opponents))];
            } else {
                $opp = null;
            }
            $randSlash = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $weapon = substr($name, 10);
            $this->log[] = "Атака оружием $weapon: урон $randSlash".PHP_EOL;
        }

        return 'Такой способности нет'.PHP_EOL;
    }

    public function getLog()
    {
        return $this->log;
    }
}

$opponents = ['opp1', 'opp2', 'opp3'];
$pers = new GameCharacter('Артур');
$pers->attackWithSword($opponents);
$pers->attackWithGun($opponents);
$pers->attackWithRock($opponents);
$pers->takeDamage(10);
$pers->levelUp();
echo $pers->__toString().PHP_EOL;
print_r($pers->getLog());
