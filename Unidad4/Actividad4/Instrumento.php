<?php

abstract class Instrumento{

    protected string $nombre;

    public function __construct(String $nombre) {
        $this->nombre = $nombre;
    }

    abstract public function tocar():string;

    public function presentar(){
        $msg = $this->nombre . " " . $this->tocar();
    }

}


?>