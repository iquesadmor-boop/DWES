<?php

class Planta{

    private int $id;
    private string $nombre;
    private string $pais;
    private string $familia;
    private string $color_flor;
    private bool $peligro;
    private string $descubridor;

    public function getId(): int{
        return $this->id;
    }

    public function getNombre(): string{
        return $this->nombre;
    }

    public function getPais(): string{
        return $this->pais;
    }

    public function getPeligro(): bool{
        return $this->peligro;
    }

    public function setPeligro(bool $peligroU): void{
        $this->peligro = $peligroU;
    }

    
}

?>