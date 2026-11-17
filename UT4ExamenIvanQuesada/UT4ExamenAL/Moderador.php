<?php

require_once 'Usuario.php';
require_once 'PuedeModerar.php';

/*
 * PREGUNTA 2 (1,5 puntos) - 
 */

// TODO: escribe aquí la clase Moderador

class Moderador extends Usuario implements PuedeModerar{

    private string $seccion;
    private int $publicacionesOcultas = 0;

    #[Override]
    function __construct(string $nombre, int $id, string $seccion){
        parent::__construct($nombre, $id);
        $this->seccion = $seccion;
    }

    #[Override]
    public function tipo(): string{
        return __CLASS__;
    }

    #[Override]
    public function getLimitePublicaciones(): int{
        return 10;
    }

    #[Override]
    public function ocultarPublicacion(Publicacion $publicacion): void{
        $publicacion->ocultar();
        $this->publicacionesOcultas++;
    }

    public function getPublicacionesOcultas(){
        return $this->publicacionesOcultas;
    }

    public function getSeccion(){
        return $this->seccion;
    }

    #[Override]
    public function muestraResumen(): string{
        return parent::muestraResumen() . " - Seccion: " . $this->getSeccion();
    }

}
