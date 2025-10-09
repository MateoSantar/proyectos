<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipoDeSecuencia = $_POST['tipoDeSecuencia'];
    if ($tipoDeSecuencia == 'alfa') {
        $secuencia = range('A', 'Z');
    } elseif ($tipoDeSecuencia == 'num') {
        $secuencia = range(1, 25);
    } elseif ($tipoDeSecuencia == 'primos') {

        $secuencia = [];
        for ($i = 2; $i <= 100; $i++) {
            if (esPrimo($i)) {
                $secuencia[] = $i;
            }
        }
    } else {
        $secuencia = [];
    }
    echo "<h2>Secuencia Generada:</h2>";
    echo "<p>" . implode(", ", $secuencia) . "</p>";
    echo "<a href='index.php'>Volver</a>";
} else {
    echo "<h2>No se ha enviado ningún dato.</h2>";
    echo "<a href='index.php'>Volver</a>";
}
function esPrimo($num)
{
    if ($num < 2)
        return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0)
            return false;
    }
    return true;
}
?>