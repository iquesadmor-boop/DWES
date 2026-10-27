<?php

class Coche {

    public string $marca;
    public string $modelo;
    public int $velocidad = 0;

    public function __construct(string $marcaR, string $modeloR){
        $this->marca = $marcaR;
        $this->modelo = $modeloR;
    }

    function acelerar ($cantidad) {
        $this->velocidad = $this->velocidad + $cantidad;
        print($velocidad);
    }

    function frenar ($cantidad) {
        $this->velocidad = $this->velocidad- $cantidad;
        print($velocidad);
    }

    function mostrarInfo(): void {
        print($this->marca . " " . $this->modelo . " " . $this->velocidad);
    }

}

    $c1 = new Coche("Mercedes", "Azul");

    $c1->acelerar(12);
    $c1->mostrarInfo();
    $c1->frenar(2);
    $c1->mostrarInfo();
    

?>