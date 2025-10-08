<link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST["monto"]);
    $porcentaje = floatval($_POST["porcentaje"]);
    if ($monto > 0 && $porcentaje >= 0) {
        $propina = $monto * $porcentaje / 100;
        $total = $monto + $propina;
        echo "<div class='alert alert-success mt-3' role='alert'>";
        echo "Propina: $" . number_format($propina, 2) . "<br>";
        echo "Total a pagar: $" . number_format($total, 2);
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Por favor, ingrese valores válidos.</div>";
    }
}
?>