<?php
function esPrimo($numero): bool{
    if ($numero <= 1) {
        return false;
    }

    for ($i=2; $i <= sqrt($numero) ; $i++) { 
        if ($numero % $i == 0) {
            return false;
        }
    }
    return true;
}
if (isset($_POST["numeroPrimo"])) {
    $numero = intval($_POST["numeroPrimo"]);
    if (!is_numeric($numero) || $numero < 0) {
        echo '<h1>El numero debe ser un numero positivo</h1>';
        echo '<br><a href="index.php">Volver</a>';
        exit;
    }
    if ($numero > 100) {
        echo '<h1>El numero debe ser menor o igual a 100</h1>';
        echo '<br><a href="index.php">Volver</a>';
        exit;
    }
    if (esPrimo($numero)) {
        echo '<h1>El numero es primo</h1>';
    } else {
        echo '<h1>El numero no es primo</h1>';
    }
    echo '<br><a href="index.php">Volver</a>';
    exit;
}
?>