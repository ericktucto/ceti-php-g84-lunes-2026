<?php declare(strict_types=1);

$precio = 19.9;
var_dump($precio);
$precio = "$ 19.90";
var_dump($precio);

function saludo(
    string $nombre,
    string $apertura = 'Hola'
) {
    return "$apertura $nombre\n";
}

$mensaje = saludo("Erick", "Buenas noches");

echo $mensaje;

// 2 -> "2" // cuando no se usa declare(strict_types=1)
// echo saludo(2);
echo saludo("Pedro", "Buenos dias");
