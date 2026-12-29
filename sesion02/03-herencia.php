<?php

class Usuario
{
    public function __construct(
        public string $nombre,
        public string $email,
    ) {
        //
    }

    public function presentarse(): string
    {
        return "Hola, soy {$this->nombre}";
    }
}

class Cliente extends Usuario
{
    public float $saldo;

    public function __construct(
        public string $nombre,
        public string $email,
        float $saldo
    ) {
        parent::__construct($nombre, $email);
        $this->saldo = $saldo;

    }

    #[Override]
    public function presentarse(): string
    {
        return "Mi nombres es {$this->nombre}, soy cliente";
    }
}

class Vendedor extends Usuario
{
    #[Override]
    public function presentarse(): string
    {
        return "Mi nombres es {$this->nombre}, soy vendedor";
    }
}

$u1 = new Usuario("Administrador", "admin@mail.com");
$c1 = new Cliente("Ana", "ana@mail.com", 5000);
$v1 = new Vendedor("Pedro", "pedro@mail.com");

var_dump($c1);

var_dump($u1->presentarse());
var_dump($c1->presentarse());
var_dump($v1->presentarse());


class Producto
{
    public function __construct(
        public string $nombre,
        public int $precio,
    ) {
    }

    public function describir(): string
    {
        return "{$this->nombre} - S/ {$this->precio}";
    }
}

class ProductoOnline extends Producto
{
    #[Override]
    public function describir(): string
    {
        return parent::describir() . " (online)";
    }
}

$p1 = new ProductoOnline("Licencia Office 360", 1500);

var_dump($p1->describir());
