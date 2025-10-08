<?php
    if (isset($_POST["factorialNumber"])) {
        $numero = intval($_POST["factorialNumber"]);
        if (!is_numeric($numero) || $numero < 0) {
            echo '<h1>El numero debe ser un numero positivo</h1>';
            echo '<br><a href="index.php">Volver</a>';
            exit;
        }
        echo 'El factorial es = ' . calcularFactorial($numero);
        echo '<br><a href="index.php">Volver</a>';
        exit;
        
    }
    function calcularFactorial($number) : int {
        if ($number === 0) {
            return 1;
        }
        return $number * calcularFactorial($number - 1);
    }
?>