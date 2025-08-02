<?php

function generarFibonacci($n) {
    $a = 0;
    $b = 1;
    $fibonacci = [];

    for ($i = 0; $i < $n; $i++) {
        if ($i == 0) {
            $fibonacci[] = $a;
        } elseif ($i == 1) {
            $fibonacci[] = $b;
        } else {
            $c = $a + $b;
            $fibonacci[] = $c;
            $a = $b;
            $b = $c;
        }
    }

    return $fibonacci;
}

// Valor estático: por ejemplo, generar los primeros 10 términos
$n = 10;
$serie = generarFibonacci($n);

echo "Primeros $n términos de la serie Fibonacci:\n";
echo implode(' ', $serie);
echo "\n";

?>