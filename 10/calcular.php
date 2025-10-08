<?php
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    return;
}

$peso = isset($_POST['peso']) ? floatval($_POST['peso']) : 0;
$altura = isset($_POST['altura']) ? floatval($_POST['altura']) : 0;

if ($peso <= 0 || $altura <= 0) {
    echo "<div class='alert alert-danger mt-3'>Por favor, ingrese valores válidos mayores a cero.</div>";
    return;
}

if ($altura > 3) {
    $altura = $altura / 100;
}

$IMC = $peso / ($altura * $altura);
echo "<div class='alert alert-success mt-3'>";
echo "Su IMC es igual a " . number_format($IMC, 2);
echo "</div>";
?>
