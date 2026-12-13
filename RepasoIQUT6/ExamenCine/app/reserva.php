
<?php

class Reserva {

    private int $id;
    private string $nombre_cliente;
    private int $pelicula_id;
    private int $numero_entradas;
    private string $fecha;
    private float $precio_total;

    public function __construct() {
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNombreCliente(): string {
        return $this->nombre_cliente;
    }

    public function getPeliculaId(): int {
        return $this->pelicula_id;
    }

    public function getNumeroEntradas(): int {
        return $this->numero_entradas;
    }

    public function getFecha(): string {
        return $this->fecha;
    }

    public function getPrecioTotal(): float {
        return $this->precio_total;
    }

}
?>
