<?php

    $baseImponible = 28500.00;


    $retencion = match (true) {
        $baseImponible >= 0 && $baseImponible <= 12450 => 0.19,
        $baseImponible >= 12450.01 && $baseImponible <= 20200 => 0.24,
        $baseImponible >= 20200.01 && $baseImponible <= 35200 => 0.30,
        $baseImponible >= 35200.01 => 0.37
    };

    $retencionFinal = $baseImponible + ($baseImponible * $retencion);

    echo "La retencion es de " . $retencionFinal ."€"


?>