<?php

require_once 'Usuario.php';
require_once 'PuedeModerar.php';
require_once 'PuedeSuspender.php';

class Administrador extends Usuario implements PuedeModerar, PuedeSuspender
{
    public function tipo(): string
    {
        return "Administrador";
    }

    public function getLimitePublicaciones(): int
    {
        return 50;
    }

    public function ocultarPublicacion(Publicacion $publicacion): void
    {
        $publicacion->ocultar();
    }

    public function suspenderUsuario(Usuario $usuario): void
    {
        if ($usuario === $this) {
            throw new Exception("Un administrador no puede suspenderse a sí mismo");
        }
        $usuario->suspender();
    }
}
