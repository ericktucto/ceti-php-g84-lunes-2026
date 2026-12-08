<?php

$nota = 10;

if ($nota >= 11) {
    echo "Aprobó el examen\n";
} elseif ($nota <= 10 && $nota >= 6) {
    echo "Necesitas tomar un examen de recuperación\n";
} else {
    echo "Desaprobaste el examen\n";
}

if ($nota < 13) {
    echo "es menor a 13\n";
}

$mensaje = match(true) {
    $nota >= 11 => 'Aprobó el examen',
    $nota <= 10 && $nota >= 6 => 'Necesitas tomar un examen de recuperacion',
    default => "Desaprobaste el examen",
};

echo "{$mensaje}\n";

$numero = 9;

var_dump(
    match ($numero) {
        8, 9 => 'Prioridad Alta',
        5, 6, 7 => 'Prioridad Media',
        default => 'Prioridad invalida',
    }
);
