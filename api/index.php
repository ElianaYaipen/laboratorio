<?php
// index.php

echo "<h3>Años bisiestos entre el 200 y el 2100:</h3>";
echo "<ul>";

for ($year = 200; $year <= 2100; $year++) {
    // Regla de los años bisiestos:
    // 1. Divisible por 4.
    // 2. Si es divisible por 100, también debe ser divisible por 400.
    if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
        echo "<li>" . $year . "</li>";
    }
}

echo "</ul>";
?>
