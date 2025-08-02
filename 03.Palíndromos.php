<?php

function esPalindromo($cadena) {    
    $limpia = strtolower(preg_replace("/[^a-zA-Z0-9]/", "", $cadena));
    $invertida = strrev($limpia);    
    return $limpia === $invertida;
}


$pruebas = [
    "Anita lava la tina",
    "Hola Mundo",
    "Dábale arroz a la zorra el abad",
    "No es palíndromo",
    "12321",
    "A man, a plan, a canal: Panama"
];

foreach ($pruebas as $texto) {
    if (esPalindromo($texto)) {
        echo "\"$texto\" Es palíndromo\n";
    } else {
        echo "\"$texto\" No es palíndromo\n";
    }
}