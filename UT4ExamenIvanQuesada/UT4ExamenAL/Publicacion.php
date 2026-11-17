<?php

require_once 'Resumible.php';

class Publicacion implements Resumible
{
    private int $id;
    private Usuario $autor;
    private string $texto;
    private int $likes = 0;
    private bool $oculta = false;

    public function __construct(int $id, Usuario $autor, string $texto)
    {
        $this->id = $id;
        $this->autor = $autor;
        $this->texto = $texto;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAutor(): Usuario
    {
        return $this->autor;
    }

    public function getTexto(): string
    {
        return $this->texto;
    }

    public function getLikes(): int
    {
        return $this->likes;
    }

    public function darLike(): void
    {
        $this->likes++;
    }

    public function estaOculta(): bool
    {
        return $this->oculta;
    }

    public function ocultar(): void
    {
        $this->oculta = true;
    }

    public function muestraResumen(): string
    {
        return sprintf("[%d] @%s: %s (%d likes)%s", $this->id, $this->autor->nombre, $this->texto,
            $this->likes, $this->oculta ? " [OCULTA]" : "");
    }
}
