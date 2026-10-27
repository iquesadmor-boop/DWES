<?php

    $palabras = ["ana", "adriana", "oro", "plata", "oso", "gato", "radar","coche", "reconocer", "ruta"];
    $palabrasFin = array();

    foreach($palabras as $palabra){
        if($palabra === strrev($palabra)){
            $palabrasFin[] = ($palabra);  //Añade las palaras de 1 en una y poco a poco
        }
    }

    print_r($palabrasFin);
?>