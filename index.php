<?php

require_once "Car.php";

$car = new Car("Red", "Audi", 1980, "Hybrid");

echo $car->makeNoise() . "<br><br>";

$car->move();

echo $car->propulsionSystems[1]->work();
