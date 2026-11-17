<?php

$productos = [
    "leche" => 20,
    "pan" => 15,
    "huevos" => 30
];

session_start();

if(isset($_GET["add"])){
    $producto_a_anadir = $_GET['add']; //Aqui guardamos lo que nos pasan que es el pan

    if(array_key_exists($producto_a_anadir, $productos)){
        if (!isset($_SESSION['carrito'][$producto_a_anadir])){
            $_SESSION['carrito'][$producto_a_anadir] = 1; //Aqui si no existe pues la iniciamos a 1;
        }
        $_SESSION['carrito'][$producto_a_anadir]++;
    }
    
}





?>