<?php

require_once "PropulsionSystem.php";

class ElectricMotor extends PropulsionSystem {

    public function __construct(
        $power = 100,
        $fuelType = "Electric",
        $efficiency = 0.9
    ) {
        parent::__construct($power, $fuelType, $efficiency);
    }

    public function work(): string {
        return "Zumm, zumm";
    }
}
