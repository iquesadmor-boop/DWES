<?php

require_once 'Usuario.php';
require_once 'Estandar.php';
require_once 'Moderador.php';
require_once 'Administrador.php';
require_once 'Publicacion.php';
require_once 'PuedeSuspender.php';

class RedSocial
{
    private string $nombre;
    private array $usuarios = [];          // clave: id del usuario
    private array $publicaciones = [];     // clave: id de la publicación
    private int $siguienteIdUsuario = 1;
    private int $siguienteIdPublicacion = 1;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    private function incluirUsuario(Usuario $usuario): void
    {
        $this->usuarios[$usuario->getId()] = $usuario;
        $this->siguienteIdUsuario++;
    }

    public function incluirEstandar(string $nombre, bool $verificado = false): void
    {
        $this->incluirUsuario(new Estandar($nombre, $this->siguienteIdUsuario, $verificado));
    }

    public function incluirModerador(string $nombre, string $seccion): void
    {
        $this->incluirUsuario(new Moderador($nombre, $this->siguienteIdUsuario, $seccion));
    }

    public function incluirAdministrador(string $nombre): void
    {
        $this->incluirUsuario(new Administrador($nombre, $this->siguienteIdUsuario));
    }

    public function getUsuario(int $id): Usuario
    {
        if (!isset($this->usuarios[$id])) {
            throw new Exception("No existe el usuario con id $id");
        }
        return $this->usuarios[$id];
    }

    public function getPublicacion(int $id): Publicacion
    {
        if (!isset($this->publicaciones[$id])) {
            throw new Exception("No existe la publicación con id $id");
        }
        return $this->publicaciones[$id];
    }

    public function getUsuarios(): array
    {
        return $this->usuarios;
    }

    public function getPublicaciones(): array
    {
        return $this->publicaciones;
    }

    // ---------- PREGUNTA 3: Polimorfismo ----------

    public function totalPublicacionesPermitidas(): int
    {   
        // TODO (Pregunta 3)
        $s = 0;
        foreach ($this->usuarios as $usuario) {
            $s += $usuario->numPublicaciones();
        }
        return $s;
        
    }

    public function informePermisos(): string{
        // TODO (Pregunta 3)
        $s = "";
        foreach ($this->usuarios as $usuario) {
           $s .= $usuario->tipo() . " " . $usuario . "hasta " . $usuario->getLimitePublicaciones() . " publicaciones";
        }
        return $s;
    }

    public function suspenderUsuario(int $idAdministrador, int $idUsuario): void
    {
        // TODO (Pregunta 3)
        $usuarioAdmin = $this->usuarios[$idAdministrador];
        $usuarioASuspender = $this->usuarios[$idUsuario];
        if($usuarioAdmin instanceof PuedeSuspender){
            $usuarioAdmin->suspenderUsuario($usuarioASuspender);
        } else{
            throw new Exception($usuarioAdmin . " no tiene permiso para suspender usuarios");
        }
        foreach ($this->usuarios as $usuario) {
            
        }
    }

    // ---------- PREGUNTA 4: Arrays de objetos (publicaciones) ----------

    public function publicar(int $idUsuario, string $texto): void
    {
        // TODO (Pregunta 4)
        $usuario = $this->getUsuario($idUsuario);
        
        if(!$usuario->esTextoValido($texto)){
            throw new Exception("El texto debe tener entre 1 y " . $usuario->MAX_CARACTERES);
        } else{
            $publicacion = new Publicacion($this->siguienteIdPublicacion, $usuario, $texto);
            if($usuario->publicar($publicacion)){
                $this->publicaciones = [$this->siguienteIdPublicacion , $publicacion];
            }
        }

    }

    public function eliminarPublicacion(int $idUsuario, int $idPublicacion): void{
        $this->getUsuario($idUsuario)->eliminarPublicacion($idPublicacion);
        unset($this->publicaciones[$idPublicacion]);
    }

    // ---------- PREGUNTA 5: Arrays de objetos (listados y filtros) ----------

    private function listar(string $cabecera, array $elementos): string
    {
        // TODO (Pregunta 5)
        $s = "";
        $s .= "=== " . $cabecera . " ===" . "\n ";
        foreach($elementos as $e){
            $s .= "- " . $e->muestraResumen() . "\n ";
        }
        return $s;   
    }

    public function listarUsuarios(): string
    {
        // TODO (Pregunta 5)
        $s = "";
        $s = "Usuarios de < " . $this->nombre . " > ";
        foreach($this->usuarios as $u){
            $s .= $u->listar();
        }
        return $s;
    }

    public function listarPublicaciones(): string
    {
        // TODO (Pregunta 5)
        $s = "";
        $s = "Publicaciones de de < " . $this->nombre . " > ";
        foreach($this->publicaciones as $u){
            $s .= $u->listar();
        }
        return $s;
       
    }

    public function usuariosActivos(): array
    {
        // TODO (Pregunta 5)
        $nuevoArray = [];
        $c = 0;

        foreach ($this->usuarios as $usua) {
            if(!$usua->estaSuspendido()){
                $nuevoArray = [$c , $usua];
                $c++;
            }
        }

        return $nuevoArray;
    }

    public function publicacionesVisibles(): array
    {
        // TODO (Pregunta 5)
        $nuevoArray = [];
        $c = 0;

        foreach ($this->publicaciones as $p) {
            if(!$p->estaOculta()){
                $nuevoArray = [$c , $p];
                $c++;
            }
        }

        return $nuevoArray;
    }

    // ---------- PREGUNTA 6: Ordenamiento ----------

    public function ordenarUsuariosPorNombre(): array
    {
        // TODO (Pregunta 6)
        $arra = $this->usuarios;
        usort($arra, function($a, $b){
            return $a->nombre <=> $b->nombre;
        });
        return $arra;
    }

    public function ordenarPublicacionesPorLikes(): array
    {
        // TODO (Pregunta 6)
        $arra = $this->publicaciones;
        usort($arra, function($a, $b){
            return $a->getLikes() <=> $b->getLikes();
        });
        return $arra;
    }

    public function ordenarUsuariosPorPublicaciones(): array
    {
        // TODO (Pregunta 6)
        $arra = $this->usuarios;
        usort($arra, function($a, $b){
            return $a->numPublicaciones <=> $b->numPublicaciones;
        });
        return $arra;
    }
}
