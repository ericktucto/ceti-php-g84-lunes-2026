<?php

echo "OPERADORES ARITMETICOS\n";

$numero1 = 30;
$numero2 = 4;

// + - * / %

var_dump($numero1 + $numero2);
var_dump($numero1 - $numero2);
var_dump($numero1 * $numero2);
var_dump($numero1 / $numero2);
var_dump($numero1 % $numero2);

echo "OPERADORES COMPARACION\n";

var_dump($numero1 > $numero2);
var_dump($numero1 < $numero2);
var_dump($numero1 >= $numero2);
var_dump($numero1 <= $numero2);

// == vs ===
echo "== vs ===\n";
var_dump(5 == "5");
var_dump(5 === "5");

echo "OPERADORES LOGICOS\n";

echo "el &&\n";
var_dump(true && true);
var_dump(true && false);
var_dump(false && true);
var_dump(false && false);

echo "el ||\n";
var_dump(true || true);
var_dump(true || false);
var_dump(false || true);
var_dump(false || false);

echo "negacion !\n";

var_dump(!true);
var_dump(!false);

echo "-----\n";

$edad = 18;
$es_adulto = $edad >= 18;
$correo_verificado = false;

var_dump($es_adulto && $correo_verificado);

echo "OPERADOR DE CONCATENCION\n";

$nombre = "Erick";
$apellido = 'Tucto';

// .

echo $nombre . " " . $apellido . "\n";

echo "INTERPOLACION\n";

echo "{$nombre} {$apellido}\n";
echo "$nombre $apellido\n";
echo '$nombre $apellido\n';
echo "\n";

