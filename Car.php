<?php

require_once "Tire.php";
require_once "ElectricMotor.php";
require_once "ICEngine.php";

class Car {

    public array $propulsionSystems = [];
    private array $tires = [];

    public function __construct(
        public $color,
        public $brand,
        private $releaseYear,
        private $propulsionType
    )
    {
        for ($i = 0; $i < 4; $i++) {
            $this->tires[] = new Tire("R15", 2.2);
        }

        switch ($this->propulsionType) {

            case "ICE":
                $this->propulsionSystems[] = new ICEngine();
                break;

            case "Electric":
                $this->propulsionSystems[] = new ElectricMotor();
                break;

            case "Hybrid":
                $this->propulsionSystems[] = new ICEngine();

                $this->propulsionSystems[] =new ElectricMotor();
                break;
        }
    }

    public function move() {
        foreach ($this->propulsionSystems as $engine) {
            echo $engine->work() . "<br>";
        }
    }

    public function makeNoise() {
        return "Beep, beep!";
    }
}
