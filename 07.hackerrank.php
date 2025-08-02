<?php
// Detectar si se ejecuta en consola o en navegador
$salto = (php_sapi_name() === 'cli') ? "\n" : "<br>";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz" . $salto;
    } elseif ($i % 3 == 0) {
        echo "Fizz" . $salto;
    } elseif ($i % 5 == 0) {
        echo "Buzz" . $salto;
    } else {
        echo $i . $salto;
    }
}
?>