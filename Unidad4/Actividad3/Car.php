<?php

class Car extends Vehicle {
    private int $doors;

    public function __construct(int $cv, string $brand, int $doors) {
        parent::__construct($brand, 4, $cv);
        $this->doors = $doors;
    }

    public function mostrarInfo(): string {
        return "Coche -> Marca: {$this->brand}, Ruedas: {$this->num_wheels}, CV: " . $this->getCv() . ", Puertas: {$this->doors}";
    }
}
    

?>