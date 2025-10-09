<?php 
    $numeros = [3, 5, 7, 9, 11, 13, 15, 17, 19, 21];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroBuscado = $_POST['numeroBuscado'];
        $posicion = array_search($numeroBuscado, $numeros);
        if ($posicion !== false) {
            echo "<h2>El número " . $numeroBuscado . " fue encontrado en el array en la posición " . $posicion . ".</h2>";
        } else {
            echo "<h2>El número " . $numeroBuscado . " no fue encontrado en el array.</h2>";
        }
        echo "<a href='index.php'>Volver</a>";
    } else {
        echo "<h2>No se ha enviado ningún dato.</h2>";
        echo "<a href='index.php'>Volver</a>";
    }
?>