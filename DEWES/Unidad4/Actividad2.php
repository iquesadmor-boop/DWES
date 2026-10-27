<?php

declare(strict_types = 1);

class BankAccount{

    public string $owner;
    private int $balance;
    private static $ivi = 0.2;

    public function __construct($titular){
        $this->owner = $titular;
        $this->balance = 0;
    }

    public function getBalance(): int{
        return $this->balance;
    }

    public static function aumentarIvi(){
        self::$ivi++;
    }

    function deposit(int $cantidad){
        if ($cantidad < 0){
            throw new InvalidArgumentException("La cantidad es menor que 0");
        } else {
            $this->balance = $this->balance + $cantidad;
        } 
    }

    function withdraw(int $cantidad){
        if ($cantidad > $this->balance){
            print("Error");
        } else {
            $this->balance = $this->balance - $cantidad;
        }  
    }

    public function __toString(): string{
        return $this->owner. " " . $this->balance. "€". "\n";
    }

    public function transfer(BankAccount $cuenta2, int $cantidad){
        $saldoC1 = $this->balance;
        $saldoC2 = $cuenta2->getBalance();

        $saldoC1 = $saldoC1 - $cantidad;
        $saldoC2 = $saldoC2 + $cantidad;
    }
    
}

    $c1 = new BankAccount("Ivan");

    echo $c1;
    $c1->deposit(2300);
    echo $c1;
    $c1->withdraw(284);
    echo $c1;


?>