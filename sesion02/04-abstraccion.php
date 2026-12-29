<?php declare(strict_types=1);

// Interfaz es un contrato. Obliga a la clase para cumplir con unos requisitos
interface MetodoPago
{
    public function pagar(int $monto);
}

class PagoYape implements MetodoPago
{
    #[Override]
    public function pagar(int $monto)
    {
        echo "Pagando {$monto} con yape\n";
    }
}

class PagarTarjetaCredito implements MetodoPago
{
    #[Override]
    public function pagar(int $monto)
    {
        echo "Pagando {$monto} con tarjeta de credito\n";
    }
}

class PagoPlin implements MetodoPago
{
    #[Override]
    public function pagar(int $monto)
    {
        echo "Pagando {$monto} con Plin\n";
    }
}

$py = new PagoYape();

// tienda virtual: Flujo
// 1. Cliente llena su carrito
// 2. Hace el checkout (pago)


function checkout(MetodoPago $mp, int $monto)
{
    $mp->pagar($monto);
}


checkout(monto: 1500, mp: new PagoYape());


abstract class Notificable
{
    protected string $canal = 'no-canal';

    public function __construct(
        protected string $mensaje,
    ) {
    }

    public function getMensaje(): string
    {
        return $this->mensaje;
    }

    abstract public function run(): void;
}


class Notificador
{
    public function lanzar(Notificable $notificacion): void
    {
        $notificacion->run();
    }
}

class EmailNotificacion extends Notificable
{

    public function __construct(string $mensaje)
    {
        $this->canal = 'email';
        return parent::__construct($mensaje);
    }

    public function run(): void
    {
        echo "[{$this->canal}] {$this->mensaje}\n";
    }
}

class SMSNotificacion extends Notificable
{
    public function __construct(string $mensaje)
    {
        $this->canal = 'sms';
        return parent::__construct($mensaje);
    }

    #[Override]
    public function run(): void
    {
        echo "{$this->canal} => {$this->mensaje}\n";
    }
}

$n1 = new Notificador();

$n1->lanzar(
    new EmailNotificacion("Hola mundo")
);

$n1->lanzar(
    new SMSNotificacion("Como estas ?")
);
