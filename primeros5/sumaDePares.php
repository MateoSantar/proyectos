<?php
    if (isset($_POST['limiteDePar'])) {
        $limite = intval($_POST['limiteDePar']);
        if (!is_numeric($limite) || $limite <= 0) {
            echo '<h1>El limite debe ser un numero positivo</h1>';
            echo '<br><a href="index.php">Volver</a>';
            exit;
        }
        echo 'La suma de los pares es = ' . calcularSumaDePares($limite);
        echo '<br><a href="index.php">Volver</a>';
        exit;
    }
    
    function calcularSumaDePares($limite) : int {
        $suma = 0;
        for ($i=0; $i < $limite; $i++) { 
            if ($i %2== 0) {
                $suma += $i;
            }
        }
        return $suma;
    }
    
    
    
?>