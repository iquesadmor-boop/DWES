<?php

interface Suspendible
{
    public function estaSuspendido(): bool;
    public function suspender(): void;
    public function reactivar(): void;
}
