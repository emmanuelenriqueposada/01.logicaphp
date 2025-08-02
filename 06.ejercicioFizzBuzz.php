<?php
function fizzBuzz($n) {
    // Inicializar un array vacío para almacenar los resultados
    $answer = [];

    // Iterar desde 1 
    for ($i = 1; $i <= $n; $i++) {
        if ($i % 3 === 0 && $i % 5 === 0) {
            // Si es divisible por 3 y 5
            $answer[] = "FizzBuzz";
        } elseif ($i % 3 === 0) {
            // Si es divisible por 3
            $answer[] = "Fizz";
        } elseif ($i % 5 === 0) {
            // Si es divisible por 5
            $answer[] = "Buzz";
        } else {
            // Si no cumple con ninguna condición anterior
            $answer[] = strval($i); // Convertir el número a cadena
        }
    }

    // Devolver el resultado
    return $answer;
}

// Ejemplo de uso
$n = 15;
$resultado = fizzBuzz($n);
print_r($resultado);
?>