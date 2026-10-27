<?php

class Motorbike extends Vehicle {
    public function __construct(int $cv, string $brand) {
        parent::__construct($brand, 2, $cv);
    }
}

?>