<?php

// $i++ => $i = $i + 1
for ($i = 1; $i <= 30; $i++) {
    if ($i % 2 == 0) {
        echo "es par\n";
        continue;
    }
    if ($i == 17) {
        break;
    }
    var_dump($i);
}

echo "Sali de bucle for\n";


// foreach


$a = 1;
while ($a <= 30) {
    if ($a % 2 == 0) {
        echo "es par\n";
        $a++;
        continue;
    }
    if ($a == 17) {
        break;
    }
    var_dump($a);
    $a++;
}
