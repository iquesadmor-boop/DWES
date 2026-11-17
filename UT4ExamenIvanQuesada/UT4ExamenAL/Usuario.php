<?php

require_once 'Suspendible.php';
require_once 'Resumible.php';
require_once 'Publicacion.php';

/*
 * PREGUNTA 1 (1,5 puntos) 
 */
abstract class Usuario implements Suspendible, Resumible
{
    // TODO (b): declara aquí la constante MAX_CARACTERES
    public static int $MAX_CARACTERES = 280;
    public string $nombre;
    protected int $id;
    private bool $suspendido = false;
    private array $publicaciones = [];   // clave: id de la publicación

    public function __construct(string $nombre, int $id)
    {
        $this->nombre = $nombre;
        $this->id = $id;
    }

    // TODO (c): declara aquí los métodos abstractos tipo() y getLimitePublicaciones()
    abstract function tipo(): String;

    abstract function getLimitePublicaciones(): int;
    // TODO (d): implementa aquí esTextoValido()

    public function esTextoValido(string $texto): bool{
        if(mb_strlen(trim($texto), self::$MAX_CARACTERES)){
            return true;
        } 
            return false;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function estaSuspendido(): bool
    {
        return $this->suspendido;
    }

    public function suspender(): void
    {
        $this->suspendido = true;
    }

    public function reactivar(): void
    {
        $this->suspendido = false;
    }

    public function numPublicaciones(): int
    {
        return count($this->publicaciones);
    }

    public function tienePublicacion(int $idPublicacion): bool
    {
        return isset($this->publicaciones[$idPublicacion]);
    }

    public function publicar(Publicacion $publicacion): void
    {
        // TODO (Pregunta 4)
        if($this->estaSuspendido()){
            throw new Exception($this->__toString() . " tiene la cuenta suspendida");
        } else if($this->getLimitePublicaciones() >= $this->numPublicaciones()){
            throw new Exception($this . " ha alcanzado su limite de " . $this->getLimitePublicaciones() . " publicaciones");
        } else{
            $this->publicaciones = [$this->getId() , $publicacion];
        }
    }

    public function eliminarPublicacion(int $idPublicacion): void
    {
        // TODO (Pregunta 4)
        $publicacion = $this->publicaciones[$idPublicacion];
        if($publicacion == null){
            throw new Exception($this->__toString() . "No tiene la publicacion con el id: ", $idPublicacion);
        } else {
            unset($this->publicaciones[$idPublicacion]);
        }
    }

    public function listaPublicaciones(): string
    {
        // TODO (Pregunta 5)
        $s = "";
        if(count($this->publicaciones) > 0){
            foreach ($this->publicaciones as $p) {
            $s .= "  * " . $p->muestraResumen() . " \n";
            }
            return $s;
        } 
        return "    (sin publicaciones) \n";
        
    }

    public function muestraResumen(): string
    {
        return sprintf("[%d] @%s (%s) - %d/%d publicaciones%s", $this->id, $this->nombre, $this->tipo(),
            $this->numPublicaciones(), $this->getLimitePublicaciones(),
            $this->suspendido ? " - SUSPENDIDO" : "");
    }

    public function __toString(): string
    {
        return "@" . $this->nombre;
    }
}
