<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial Simple</title>
</head>
<body>
    <h2>Calcular el Factorial de un Número</h2>
    
    <form method="POST" action="">
        <label for="numero">Ingresa un número entero:</label>
        <input type="number" id="numero" name="numero" min="0" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = intval($_POST["numero"]);

        if ($numero < 0) {
            echo "<p>NO DEFINIDO.</p>";
        } else {
            // Cálculo directo sin funciones adicionales
            $res = 1;
            for ($i = 2; $i <= $numero; $i++) {
                $res *= $i;
            }
            
            echo "<h3>Resultado:</h3>";
            echo "<p>El factorial de <strong>$numero</strong> es: <strong>$res</strong></p>";
        }
    }
    ?>
</body>
</html>
