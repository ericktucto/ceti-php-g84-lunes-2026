<?php

// si el numero es divible en 3 imprimes Fizz
// si el numero es divible en 5 imprimes Buzz
// si el numero es divible en 3 y 5 imprimes FizzBuzz

function opcion1(int $i) {
    if ($i % 15 == 0) {
        echo "FizzBuzz\n";
    } elseif ($i % 3 == 0) {
        echo "Fizz\n";
    } elseif ($i % 5 == 0) {
        echo "Buzz\n";
    } else {
        echo "{$i}\n";
    }
}

function opcion2(int $i) {
    $mensaje = match(true) {
        $i % 15 == 0 => "FizzBuzz",
        $i % 3 == 0 => "Fizz",
        $i % 5 == 0 => "Buzz",
        default => $i,
    };

    echo $mensaje . "\n";
}

for ($i=1; $i < 101; $i++) { 
    opcion2($i);
}