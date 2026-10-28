<?php

    $nombres = $_POST["nombre"] ?? [];
    $cantidades = $_POST["cantidad"] ?? [];
    $precios = $_POST["precio"] ?? [];

    

    if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($nombres) && !empty($cantidades) && !empty($precios)){

        function imprimeTicketCompra(){

            $subtotal = 0;
            
            $html = "";
            $html .= "<table>";

            for($i = 0; $i < count($nombres); $i++){

                $html .= "<tr>";
                    $html .= "<th>" . $nombres[$i] . "</th>";
                    $html .= "<th>" . $cantidades[$i] . "</th>";
                    $html .= "<th>" . $precios[$i] . "</th>";
                $html .= "</tr>";

                $subtotal += $cantidades[$i] * $precios[$i];
            }

            $html .= "<tr>";
                $html .= "<td>" . $subtotal ."<td>";
            $html .= "</tr>";
            $html .= "</table>";

            return $html;
        
        }

        echo imprimeTicketCompra();

    }
    

?>