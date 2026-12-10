<?php

    //$texto = $_GET['q'] ?? "";
    $texto = "monitor";

    if(trim($texto) !== ""){

        $smtp = $pdo->prepare("SELECT * FROM productos WHERE LOWER(nombre) LIKE LOWER(:texto)");
        $smtp->execute([':texto' => $texto]);

        echo "Busqueda <<" . $texto . ">> " . $smtp->rowCount() . " resultados(s)"; 

    }
?>