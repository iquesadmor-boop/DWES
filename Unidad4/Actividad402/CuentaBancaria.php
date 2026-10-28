<?php

use BcMath\Number;

class CuentaBancaria{

    public $titular;
    public $iban;
    private $saldo;
    public static $cuentas;

    public function __construct($titular, $iban, $saldo){
        $this->titular = $titular;
        $this->iban = $iban;
        $this->saldo = 0;
        self::$cuentas ++;
    }

    public function ingresar($cantidad){
        if ($cantidad <= 0){
            throw new InvalidArgumentException("No puedes meter dinero negativo");
        } else {
            $this->saldo += $cantidad;
        }
    }

    public function retirar($cantidad){
        if ($cantidad > $this->saldo){
            throw new RuntimeException("No puedes meter dinero negativo");
        } else {
            $this->saldo -= $cantidad;
        }
    }

    public static function getTotalCuentas(): int{
        return self::$cuentas;
    }


}


$cuenta1 = new CuentaBancaria("Lucia Perez", "145247E",1400);
$cuenta2 = new CuentaBancaria("Marcos Ruiz", "145247X", 0);

$cuenta1->ingresar(250.50);
$cuenta1->retirar(300);

try {
    $cuenta2->retirar(50);
} catch (RuntimeException $th) {
    echo $th->getMessage();
}

try {
    $cuenta2->ingresar(-20);
} catch (InvalidArgumentException $th) {
    echo $th->getMessage();
}

try {
    //$cuenta1->saldo = 1000000; //Pues que no puedes porque es privado 
} catch (InvalidArgumentException $th) {
    echo $th->getMessage();
}

?>