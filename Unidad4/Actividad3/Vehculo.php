<?php

class Vehicle {

    protected string $brand;
    protected int $num_wheels;
    private int $cv;

    public function __construct(string $brand = "Genérico", int $num_wheels = 4, int $cv = 100) {
        $this->brand = $brand;
        $this->num_wheels = $num_wheels;
        $this->cv = $cv;
    }

    public function getBrand(): string { 
        return $this->brand; 
    }
    public function setBrand(string $brand): void { 
        $this->brand = $brand; 
    }

    public function getNumWheels(): int { 
        return $this->num_wheels; 
    }
    public function setNumWheels(int $num_wheels): void {
         $this->num_wheels = $num_wheels; 
        }

    public function getCv(): int {
         return $this->cv; 
        }
    public function setCv(int $cv): void {
         $this->cv = $cv; 
        }

    public function mostrarInfo(): string {
        return "Marca: {$this->brand}, Ruedas: {$this->num_wheels}, CV: {$this->cv}";
    }
}


class Car extends Vehicle {
    private int $doors;

    public function __construct(int $cv, string $brand, int $doors) {
        parent::__construct($brand, 4 , $cv);
        $this->doors = $doors;
    }

    public function mostrarInfo(): string {
        return "Coche -> Marca: {$this->brand}, Ruedas: {$this->num_wheels}, CV: " . $this->getCv() . ", Puertas: {$this->doors}";
    }
}

class Motorbike extends Vehicle {
    public function __construct(int $cv, string $brand) {
        parent::__construct($brand, 2, $cv);
    }
}


$coche = new Car(150, "Seat", 5);
$moto = new Motorbike(95, "Yamaha");

$concesionario = [$coche, $moto];

foreach ($concesionario as $vehiculo) {
    echo $vehiculo->mostrarInfo() . "\n";
}

?>