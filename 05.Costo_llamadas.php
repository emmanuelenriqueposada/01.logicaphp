<?php
$tabla_precios = [
    12 => ["zona" => "América del Norte", "precio" => 2.00],
    15 => ["zona" => "América Central", "precio" => 2.20],
    18 => ["zona" => "América del Sur", "precio" => 4.50],
    19 => ["zona" => "Europa", "precio" => 3.50],
    23 => ["zona" => "Asia", "precio" => 6.00],
    25 => ["zona" => "África", "precio" => 6.00],
    29 => ["zona" => "Oceanía", "precio" => 5.00]
];

$clave = 18; 
$minutos = 25; 

if (!array_key_exists($clave, $tabla_precios)) {
    echo "Error: Clave de zona no válida.";
} else {
    $zona = $tabla_precios[$clave]["zona"];
    $precio_por_minuto = $tabla_precios[$clave]["precio"];  
    
    $costo_total = $minutos * $precio_por_minuto;    
    
    if ($minutos < 30) {
        $descuento = $costo_total * 0.10;
        $costo_total -= $descuento;
        $mensaje_descuento = " (con descuento del 10%)";
    } else {
        $mensaje_descuento = " (sin descuento)";
    }   
    
    echo "<h2>Detalles de la llamada</h2>";
    echo "Zona: $zona<br>";
    echo "Clave: $clave<br>";
    echo "Minutos: $minutos<br>";
    echo "Precio por minuto: \$$precio_por_minuto<br>";
    echo "Costo total: \$$costo_total$mensaje_descuento<br>";
}
?>