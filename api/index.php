<?php
function factorialIterativo($n) {
    if ($n < 0) {
        return "El factorial no está definido para números negativos.";
    }
    
    $resultado = 1;
    for ($i = 2; $i <= $n; $i++) {
        $resultado *= $i;
    }
    return $resultado;
}


$numero = 5;
echo "El factorial de $numero es: " . factorialIterativo($numero);
// Salida: 120
?>
