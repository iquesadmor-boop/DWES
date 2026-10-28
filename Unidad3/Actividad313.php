<?php

    $inicio = $_POST["inicio"];
    $fin = $_POST["fin"];
    $acumuladora = 0;

    for ($i = $inicio; $i <= $fin; $i++){
        $acumuladora += $i;
        
    };

    echo $acumuladora;

?>