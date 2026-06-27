<?php
    class MotorCycle{
        public $name;
        public $engine = 2000;
        public $color;
        
        public function Ride()
        {
            echo "Riding ".$this->name;
        }
    }
    
    $mybike = new MotorCycle();
    echo $mybike->engine;
    $mybike->name = "Honda CB350";
    $mybike->Ride();

    $global = "hi";
    
    function something(){
        global $global;
        echo "<br> this is a global variable - ".$global;
    }
    something();
?>