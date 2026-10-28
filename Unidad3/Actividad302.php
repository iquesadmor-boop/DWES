<?php

    $accion = "editar_perfil";

    switch ($accion){

        case "inicio":
            echo "Cargar portada";
            break;

        case "login":
            echo "Cargar formulario de acceso.";
            break;

        case "registro":
            echo "Cargar formulario de acceso.";
            break;

        case "editar_perfil":
            echo "Módulo de gestión de usuario.";
            break;

        case "guardar:perfil":
            echo "Módulo de gestión de usuario.";
            break;
    }

?>