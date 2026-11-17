<?php

require_once 'Usuario.php';

class Estandar extends Usuario
{
    private bool $verificado;

    public function __construct(string $nombre, int $id, bool $verificado = false)
    {
        parent::__construct($nombre, $id);
        $this->verificado = $verificado;
    }

    public function tipo(): string
    {
        return "Estándar";
    }

    public function getLimitePublicaciones(): int
    {
        return $this->verificado ? 5 : 3;
    }

    public function esVerificado(): bool
    {
        return $this->verificado;
    }

    public function muestraResumen(): string
    {
        return parent::muestraResumen() . ($this->verificado ? " - Verificado" : "");
    }
}
