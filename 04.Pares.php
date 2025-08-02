<?php
function sumarPares($numeros) {
    $suma = 0;
    foreach ($numeros as $num) {
        if ($num % 2 == 0) { 
            $suma += $num;
        }
    }
    return $suma;
}

$numeros = [13, 20, 3, 4, 5, 63, 7, 8, 9, 10];

$resultado = sumarPares($numeros);

echo "La suma de los números pares en el array es: $resultado\n";

?>