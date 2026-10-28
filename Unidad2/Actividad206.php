<?php

function enmascararTarjeta($numeroTarjeta){

    $tarjetaText = (string)$numeroTarjeta; //Lo parseo para asegurarme que es un string

    if (strlen($tarjetaText) == 16) {
        
        $numeros = substr($tarjetaText, -4);
        $trajetaEnmascarada = str_repeat("*", 12) . $numeros; //Este funciona como en java el .repeat que repite el n de veces que pone

        return $trajetaEnmascarada;


    } else {
        echo "Numero no valido";
        return;
    }

}

$ejemploTarjeta = "1234567891234567";

echo enmascararTarjeta($ejemploTarjeta);

?>