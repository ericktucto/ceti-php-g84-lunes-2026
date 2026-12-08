<?php

$x = 12;
$y = null;

if ($x > 6) {
    $y = 15;
}

function area(int $a, int $b) {
    global $x;

    echo $a * $b;
    echo "\n";
    echo "x -> $x\n";
}

area($x, $y);

var_dump($a, $b);

echo "me ejecuto\n";
