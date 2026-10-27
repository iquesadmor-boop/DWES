<?php

    $alumnos = [
    'Ana'   => 9.5,
    'Luis'  => 4.2,
    'Marta' => 7.8,
    'Pedro' => 5.0,
    'Lucía' => 6.4,
    ];

    $nombre = $_POST['nombre'];
    $nota = 0;
    $existe = false;

    foreach ($alumnos as $nom => $not){
        if (trim(strtolower($nombre)) == trim(strtolower($nom))){
            $nota = $not;
            $existe = true;
        }
    }

    if ($existe == true){
        switch ($nota){
            case $nota < 5:
                echo "<p>Suspenso<p>";
                break;

            case $nota > 5 && $nota < 6:
                echo "<p>Suficiente<p>";
                break;
            
            case $nota > 6 && $nota < 7:
                echo "<p>Bien<p>";
                break;

            case $nota > 7 && $nota < 9:
                echo "<p>Notable<p>";
                break;

            case $nota > 9:
                echo "<p>Sobresaliente<p>";
                break;
        }
    } else {
        echo "<p>El alumno no existe<p>";
    }

?>