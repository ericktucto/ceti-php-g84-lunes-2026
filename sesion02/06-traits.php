<?php declare(strict_types=1);

trait PagaYape
{
    public function yapeo(int $monto): void
    {
        echo "yapeando .... {$monto}\n";
    }
}

trait PagaPlin
{
    public function plin(int $monto): void
    {
        echo "Haciendo plin ... {$monto}\n";
    }
}



class Cliente
{
    use PagaYape, PagaPlin;
}

$c1 = new Cliente();

$c1->yapeo(500);
$c1->plin(200);
