<?php

function esPrimo($numero) {
    if ($numero <= 1) {
        return false; 
    }if ($numero == 2) {
        return true; 
    }if ($numero % 2 == 0) {
        return false; 
    }    
    for ($i = 3; $i <= sqrt($numero); $i += 2) {
        if ($numero % $i == 0) {
            return false; 
        }
    }
    return true; 
}

$prueba = [2, 3, 4, 5, 9, 13, 17, 20, 23, 25, 29];

foreach ($prueba as $n) {
    if (esPrimo($n)) {
        echo "$n es primo.\n";
    } else {
        echo "$n NO es primo.\n";
    }
}