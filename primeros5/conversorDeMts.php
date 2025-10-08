<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orgValue = $_POST['orgValue'];
    $convertionUnit = $_POST['convertionUnit'];
    $result = 0;

    switch ($convertionUnit) {
        case "pulgada":
            // 1 metro = 39.3701 pulgadas
            $result = $orgValue * 39.3701;
            echo "<h2>" . $orgValue . " metro/s son " . round($result, 2) . " pulgadas</h2>";
            break;
        case "pie":
            // 1 metro = 3.28084 pies
            $result = $orgValue * 3.28084;
            echo "<h2>" . $orgValue . " metro/s son " . round($result, 2) . " pies</h2>";
            break;
        case "centimetro":
            // 1 metro = 100 centímetros
            $result = $orgValue * 100;
            echo "<h2>" . $orgValue . " metro/s son " . round($result, 2) . " centímetros</h2>";
            break;
        default:
            echo "<h2>Unidad de conversión no válida</h2>";
            break;
    }
    echo "<a href='index.php'>Volver</a>";
} else {
    echo "<h2>No se ha enviado ningún dato.</h2>";
    echo "<a href='index.php'>Volver</a>";
}

?>