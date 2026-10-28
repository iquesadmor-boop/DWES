<?php

function esPar(int $num): bool{

    if ($num % 2 === 0){
        return true;
    } else{
        return false;
    }
};


function arrayAleatorio(int $tam, int $min, int $max) : array{

    $array = [];

    for ($i = 0; $i < $tam; $i++){
        $array[$i] = random_int($min, $max);
    }

    return $array;
}

function arrayPares(array &$array) : int {

    $c = 0;

    for ($i=0; $i < count($array) ; $i++ ) { 
         if ($array[$i] % 2 === 0){
            $c++;
         }
    }

    return $c;

}


?>