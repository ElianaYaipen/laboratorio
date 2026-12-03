<?php
// index.php

echo "<h3>Años bisiestos entre el 2000 y el 2100:</h3>";
echo "<ul>";

for ($year = 2000; $year <= 2100; $year++) {

    if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
        echo "<li>" . $year . "</li>";
    }
}

echo "</ul>";
?>
