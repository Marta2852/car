<?php

require_once "PropulsionSystem.php";

class ICEngine extends PropulsionSystem {

    public function __construct(
    $power = 150,
    $fuelType = "Gasoline",
    $efficiency = 0.3,
    public $volume = 2.0,
    private $cylinderCount = 4
    ) {
        parent::__construct($power, $fuelType, $efficiency);
    }

    public function work(): string {
        return "Brumm brumm";
    }
}
