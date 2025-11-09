<!DOCTYPE html>
<html>
<head>
    <title>Resultado del Cálculo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .result-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #28a745;
            margin-top: 0;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="result-box">
        <?php

            if (isset($_REQUEST['operar'])) {

                $operacion = $_REQUEST['radiol'];
                $valor1 = (float)$_REQUEST['valor1'];
                $valor2 = (float)$_REQUEST['valor2'];

                echo "<h2>Resultado</h2>";

                if ($operacion == "suma") {
                    $resultado = $valor1 + $valor2;
                    echo "La **suma** de $valor1 y $valor2 es: **$resultado**";
                } elseif ($operacion == "resta") {
                    $resultado = $valor1 - $valor2;
                    echo "La **resta** de $valor1 y $valor2 es: **$resultado**";
                } elseif ($operacion == "multiplicacion") {
                    $resultado = $valor1 * $valor2;
                    echo "La **multiplicación** de $valor1 y $valor2 es: **$resultado**";
                } elseif ($operacion == "division") {

                    if ($valor2 != 0) {
                        $resultado = $valor1 / $valor2;
                        echo "La **división** de $valor1 entre $valor2 es: **$resultado**";
                    } else {
                        echo "<p class='error'>Error: No se puede dividir por cero.</p>";
                    }
                } else {
                    echo "<p class='error'>Error: Operación no válida. (Seleccione una operación)</p>";
                }
            } else {

                echo "<h2>Error de Acceso</h2>";
                echo "<p class='error'>Por favor, acceda a la calculadora desde la página de inicio.</p>";
            }
        ?>
        <br>
        <a href="index.html">Regresar a Inicio</a>
    </div>
</body>
</html>