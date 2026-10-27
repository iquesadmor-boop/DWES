<?php

use function PHPSTORM_META\type;

class Empleado
{

    protected $nombre;
    protected $salarioBase;

    function __construct(string $nombre, float $salarioBase)
    {
        $this->nombre = $nombre;
        $this->salarioBase = $salarioBase;
    }

    function calcularSalario()
    {
        return $this->salarioBase;
    }

    function __toString()
    {
        return "Nombre: " + $this->nombre + " | " + "SalarioBase: " + $this->salarioBase;
    }
}


class Gerente extends Empleado
{
    private $nPersonaCargo;

    function __construct(string $nombre, float $salarioBase, int $nPersonaCargo)
    {
        parent::__construct($nombre, $salarioBase);
        $this->nPersonaCargo = $nPersonaCargo;
    }

    #[Override]
    function calcularSalario()
    {
        $salario = parent::calcularSalario();
        return $salario + ($this->nPersonaCargo * 120);
    }
}

class Programador extends Empleado
{
    private $horasExtra;

    function __construct(string $nombre, float $salarioBase, int $horasExtra)
    {
        parent::__construct($nombre, $salarioBase);
        $this->horasExtra = $horasExtra;
    }

    function calcularSalario()
    {
        $salario = parent::calcularSalario();
        return $salario + ($this->horasExtra * 22.50);
    }
}

$e1 = new Empleado("Rosa Molina", 1650);
$e2 = new Gerente("Andrés Vidal", 2800, 6);
$e3 = new Programador("Iván Torres", 2100, 0);
$e4 = new Programador("Ana Gómez", 2200, 12);
$e5 = new Gerente("Elena Cano", 2600, 3);

$arra = [$e1, $e2, $e3, $e4, $e5];

$costeTot = 0;
$numGer = 0;
foreach ($arra as $a) {
    echo $a;
    $costeTot += $a->calcularSalario();

    if($a instanceof Gerente){
        $numGer++;
    }
}

echo "Coste total: " . $costeTot;


$arra2 = $arra;


usort($arra2, function ($a, $b) {
    return $b->calcularSalario() <=> $a->calcularSalario();
});

for ($j=0; $j < count($arra) - 1; $j++) { 
   for ($i=0; $i < count($arra) - 1; $i++) { 
    if ($arra[$i]->calcularSalario() < $arra[$i - 1]->calcularSalario()){
        $aux = $arra[$i + 1];
        $arra[$i + 1] = $arra[$i];
        $arra[$i] = $aux;
        }
    } 
}


echo "El mejor pagado es: " . $arra2[0] . " | " . "Hay " . $numGer . " gerentes";

