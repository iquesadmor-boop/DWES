<?php
$clientes = [
    1 => ['nombre' => 'Tecnosur S.L.',        'ciudad' => 'Sevilla'],
    2 => ['nombre' => 'Librería Atlas',       'ciudad' => 'Madrid'],
    3 => ['nombre' => 'Panadería La Espiga',  'ciudad' => 'Valencia'],
    4 => ['nombre' => 'Clínica Dental Sol',   'ciudad' => 'Málaga'],
];

$pedidos = [

['id' => 1001, 'id_cliente' => 1, 'producto' => 'Portátil',  'importe' => 899.90, 'fecha' => '2026-09-03'],
    ['id' => 1002, 'id_cliente' => 2, 'producto' => 'Estanterías',         'importe' => 340.00, 'fecha' => '2026-09-05'],
    ['id' => 1003, 'id_cliente' => 3, 'producto' => 'Horno industrial',    'importe' => 1250.00, 'fecha' => '2026-09-12'],
    ['id' => 1004, 'id_cliente' => 1, 'producto' => 'Monitores (x4)',      'importe' => 520.00, 'fecha' => '2026-09-18'],
    ['id' => 1005, 'id_cliente' => 4, 'producto' => 'Sillón dental',       'importe' => 2100.00, 'fecha' => '2026-09-22'],
    ['id' => 1006, 'id_cliente' => 2, 'producto' => 'Lector de códigos',   'importe' => 89.50, 'fecha' => '2026-09-30'],
    ['id' => 1007, 'id_cliente' => 1, 'producto' => 'Router profesional',  'importe' => 210.00, 'fecha' => '2026-10-01'],
    ['id' => 1008, 'id_cliente' => 3, 'producto' => 'Amasadora',           'importe' => 780.00, 'fecha' => '2026-10-02'],
    ['id' => 1009, 'id_cliente' => 4, 'producto' => 'Esterilizador',       'importe' => 950.00, 'fecha' => '2026-10-03'],
    ['id' => 1010, 'id_cliente' => 2, 'producto' => 'Caja registradora',   'importe' => 430.00, 'fecha' => '2026-10-04'],

];

$id_cliente = $_POST["cliente"];
$fecha1 = $_POST["desde"];
$fecha2 = $_POST["hasta"];


function clienteValido($id_cli, $clientes): bool {
    $id_cli = (int)$id_cli;
    foreach($clientes as $n => $cli){
        if($n == $id_cli){
            return true;
        }
        if ($id_cli < 1 || $id_cli > count($clientes)){
            return false;
        }
    }
}

if (clienteValido($id_cliente, $clientes)){

    function buscarPorFecha($fecha1, $fecha2, $id_cli, $pedidos): array{
        $pedidosFiltados = [];
        foreach ($pedidos as $pedido){
            if($pedido["id_cliente"] === $id_cli && $pedido["fecha"] >= $fecha1 && $pedido["fecha"] <= $fecha2){
                array_push($pedidosFiltados, $pedido); //mete algo en un array
                echo ('id' . $pedido["id"] . 'id_cliente' . $pedido["id_cliente"]. 'producto' . $pedido["producto"] . 'importe' . $pedido["importe"] . 'fecha' . $pedido["fecha"]);
            }
        }
        return $pedidosFiltados;
    }

    $pedidosFiltrados = buscarPorFecha($fecha1, $fecha2, $id_cliente, $pedidos);

    function generarResumen($pedidosFiltados){
        $importeFinal = 0;
        foreach ($pedidosFiltados as $pedido){
            $importeFinal += $pedido["importe"];
        }
        echo "El importe final es de " . $importeFinal;
        return $importeFinal;
    }

}

?>