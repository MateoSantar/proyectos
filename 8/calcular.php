<?php 
$tasas = [
    "USD" => 1,
    "EUR" => 0.86,
    "GBP" => 0.74,
    "JPY" => 147.0,
    "CNY" => 7.3,
    "INR" => 83.5,
    "MXN" => 20.65,
    "ARS" => 1430.0,
    "BRL" => 5.8,
    "COP" => 4400.0
];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST["monto"]);
    $origen = $_POST["moneda_origen"];
    $destino = $_POST["moneda_destino"];

    if ($monto > 0 && isset($tasas[$origen]) && isset($tasas[$destino])) {
        $monto_usd = $monto / $tasas[$origen];
        $monto_convertido = $monto_usd * $tasas[$destino];

        echo "<div class='alert alert-success mt-3'>";
        echo number_format($monto, 2) . " $origen equivalen a <strong>" . number_format($monto_convertido, 2) . " $destino</strong>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Por favor, ingrese valores válidos.</div>";
    }
}
?>