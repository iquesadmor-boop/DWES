<?php

    function mayor(): int{

        $numeros = func_get_args();
        $max = 0;

        if (count($numeros) > 0 ){
            for ($i=0; $i < count($numeros); $i++){ 
                if($numeros[$i] > $max){
                    $max = $numeros[$i];
                }
            }
        }

        return $max;
    }
    
    echo mayor(2,4,50,20);


    function concatenar(...$palabras): string{

        $palabrasJuntas = " ";

        for ($i=0; $i < count($palabras); $i++) { 
            $palabrasJuntas .= $palabras[$i] . " ";
        }

        return $palabrasJuntas;
    }


    echo concatenar("Jola","Alberto","Manoli","Miguel")

?>