<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
    <script src="recursos/jquery/jquery.min.js"></script>
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-sm-12 text-center mb-4">
                <h1>Calculadora de propinas</h1>
            </div>
            <div class="col-sm-6 offset-sm-3">
                <form method="post" action="" class="p-4 border rounded" style="background-color: #f8f9fa;">
                    <div class="mb-3">
                        <label for="monto" class="form-label">Monto de la cuenta</label>
                        <input type="number" step="0.01" class="form-control" id="monto" name="monto" required>
                    </div>
                    <div class="mb-3">
                        <label for="porcentaje" class="form-label">Porcentaje de propina</label>
                        <input type="number" step="1" class="form-control" id="porcentaje" name="porcentaje" value="10" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular propina</button>
                </form>
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $monto = floatval($_POST["monto"]);
                    $porcentaje = floatval($_POST["porcentaje"]);
                    if ($monto > 0 && $porcentaje >= 0) {
                        $propina = $monto * $porcentaje / 100;
                        $total = $monto + $propina;
                        echo "<div class='alert alert-success mt-3'>";
                        echo "Propina: $" . number_format($propina, 2) . "<br>";
                        echo "Total a pagar: $" . number_format($total, 2);
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-danger mt-3'>Por favor, ingrese valores válidos.</div>";
                    }
                }
                ?>
            </div>
        </div>

    </div>
</body>
</html>