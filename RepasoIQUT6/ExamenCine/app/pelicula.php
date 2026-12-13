
<?php

class Pelicula {

    private int $id;
    private string $titulo;
    private string $director;
    private string $genero;
    private int $duracion;
    private int $edad_minima;
    private bool $activa;

    public function __construct() {
    }

    public function getId(): int {
        return $this->id;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDirector(): string {
        return $this->director;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function getDuracion(): int {
        return $this->duracion;
    }

    public function getEdadMinima(): int {
        return $this->edad_minima;
    }

    public function getActiva(): bool {
        return $this->activa;
    }

    public function setActiva(bool $activa): void {
        $this->activa = $activa;
    }

}
?>
