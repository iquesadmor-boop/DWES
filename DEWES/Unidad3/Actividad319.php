<?php

    $valores = array();

    for ($i = 0; $i < 100 ; $i++) { 
        $int = random_int(1,2);

        print ($int);

        if($int == 1){
            $valores[] = 'M';
        }

        if($int == 2){
            $valores[] = 'F';
        }
    }

    $conteo =  ['M' => 0, 'F' => 0];

    foreach($valores as $valor){
        if($valor === 'M'){
            $conteo['M'] ++;
        }

        if($valor === 'F'){
            $conteo['F'] ++;
        }
    };

    print_r($conteo);
?>