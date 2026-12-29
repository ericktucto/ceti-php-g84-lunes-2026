<?php declare(strict_types=1);

class Cliente
{
    public function __construct(
        public string $nombre,
        private float $saldo,
    ) {
        //
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function setSaldo(float $saldo): void
    {
        if ($saldo < 0) {
            return;
        }
        $this->saldo = $saldo;
    }

    public function reducirSaldo(float $monto): void
    {
        if ($monto > $this->saldo) {
            return;
        }

        $this->saldo -= $monto;
    }
}

$c1 = new Cliente("Erick", 5000);

function pagar(Cliente $cliente, float $monto): void
{
    $cliente->reducirSaldo($monto);
}

var_dump($c1);

pagar($c1, 4000);

var_dump($c1);


