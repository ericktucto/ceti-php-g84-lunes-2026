<?php declare(strict_types=1);

class Producto
{
    // [visibilidad] [tipo de dato] $[nombre de la propiedad]
    private string $nombre;
    public float $precio;
    public int $stock;

    public function __construct(string $nombre, float $precio, int $stock = 0)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    // [visibilidad] function [nombre de metodo]([argumentos]): [retorno]
    // Getter method
    public function getNombre(): string
    {
        return $this->nombre;
    }

    // Setter method
    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function hayStock(): bool
    {
        return $this->stock > 0;
    }
}

$laptop = new Producto("Thinkpad", 800, 1);

var_dump($laptop->getNombre());

$laptop->setNombre("Thinkpad T480");

var_dump($laptop->getNombre());

var_dump($laptop->hayStock());

$laptop->stock--;

var_dump($laptop->hayStock());

$mochila = new Producto(precio: 120, nombre: "Mochila Tactica 45L");

var_dump($mochila);

class Usuario
{
    //
}

var_dump($mochila instanceof Usuario);
