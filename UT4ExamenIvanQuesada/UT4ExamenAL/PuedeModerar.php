<?php

interface PuedeModerar
{
    public function ocultarPublicacion(Publicacion $publicacion): void;
}
