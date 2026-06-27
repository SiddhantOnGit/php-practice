<?php

abstract class Spiderman {//abstract classes cannot be instantiated. 
    public $name = "Spiderman";
    public function swing(){
        return "$this->name Swings!";
    }
    abstract function powers();
}

class UltimateSpiderman extends Spiderman{
    private $p_name;
    public function __construct($p_name="Peter Parker"){
        $this->p_name = $p_name;
    }
    public function powers(){
            echo "$this->p_name, has Super-Strength, Stickiness, Agility & Healing";
    }
}
class AmazingSpiderman extends Spiderman{
    private $p_name;
     public function __construct($p_name="Peter Parker"){
        $this->p_name = $p_name;
    }    
    public function powers(){
            echo "$this->p_name, has Hyper-Intelligence, Super-Strength, Stickiness & Agility ";
    }
}

$manthan = new AmazingSpiderman("Manthan");
echo $manthan->name."<br>". $manthan->swing()."<br>";
echo $manthan->powers();

