<?php

class Guitarra extends Instrumento{

    private $cuerdas;

    #[Override]
    function __construct(int $cuerdas){
        parent::__construct(Guitarra::class); //Esto saca el nombre de la clase y lo pasa al padre para ponerle ese nombre
        $this->cuerdas = $cuerdas;
    }

    #[Override]
    public function tocar():string{
        return "Suuu";
    }

}

?>