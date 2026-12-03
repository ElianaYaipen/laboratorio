<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular Factorial en PHP</title>
</head>
<body>
    <h2>Calcular el Factorial de un Número</h2>
    
    <!-- Formulario para ingresar el número -->
    <form method="POST" action="">
        <label for="numero">Ingresa un número entero (0 o mayor):</label>
        <input type="number" id="numero" name="numero" min="0" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    // Procesar el formulario cuando se envía (POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = intval($_POST["numero"]);

        function calcularFactorial($n) {
            $resultado = 1;
            for ($i = 2; $i <= $n; $i++) {
                $resultado *= $i;
            }
            return $resultado;
        }

        if ($numero < 0) {
            echo "<p style='color:red;'>Por favor, ingresa un número no negativo.</p>";
        } else {
            $res = calcularFactorial($numero);
            echo "<h3>Resultado:</h3>";
            echo "<p>El factorial de <strong>$numero</strong> es: <strong>" . number_format($res, 0, '', '') . "</strong></p>";
        }
    }
    ?>
</body>
</html>
