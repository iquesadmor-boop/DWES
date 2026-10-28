<?php

    function censurarTexto(string $texto, array $palabrasCensura){

        foreach($palabrasCensura as $palabra){
            $texto = str_ireplace($palabra, "[CENSURADO]", $texto); //Esta funcion busca palabras para remplazarlas por otra diferente.
        }

        return $texto;
    }


    $textoEjemplo = "Llevamos años engañándonos con el botón de snooze del despertador. Nos prometemos que esos diez minutos extra nos darán la energía que nos falta";
    $censuraEjemplo = ["años", "botón", "extra"];
    
    echo censurarTexto($textoEjemplo, $censuraEjemplo);
?>