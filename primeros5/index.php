<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 1</title>
</head>

<body>
    <h2>Consigna 1</h2>
    <form action="sumaDePares.php" method="POST">
        <label for="limiteDePar">Ingrese el limite</label>
        <input type="number" name="limiteDePar" id="limiteDePar">
        <input type="submit" value="Calcular">
    </form>
    
    <h2>Consigna 2</h2>
    <form action="calculadorDeFactorial.php" method="POST">
        <label for="factorialNumber">Ingrese numero a calcular factorial</label>
        <input type="number" name="factorialNumber" id="factorialNumber">
        <input type="submit" value="Calcular">
    </form>

    <h2>Consigna 3</h2>
    <form action="detectorDeNumeroPrimo.php" method="POST">
        <label for="numeroPrimo">Ingrese numero a verificar si es primo</label>
        <input type="number" name="numeroPrimo" id="numeroPrimo">
        <input type="submit" value="Verificar">
    </form>

    <h2>Consigna 4</h2>
    <form action="conversorDeMts.php" method="POST">
        <input type="number" name="orgValue">
        <label for="convertionSelection">Convertir a</label>
        <select name="convertionUnit" id="">
            <option value="pulgada">Pulgada</option>
            <option value="pie">Pie</option>
            <option value="centimetro">Centimetro</option>
        </select>
        <input type="submit" value="Convertir">
    </form>

    <h2>Consigna 5</h2>
    <form action="buscadorEnArray.php" method="POST">
        <label for="numeroBuscado">Ingrese numero a buscar</label>
        <input type="number" name="numeroBuscado" >
        <input type="submit" value="Buscar">
    </form>

    <h3>Consigna 6</h3>
    <form action="generadorDeSecuencia.php" method="POST">
        <label for="">Tipo de secuancia </label>
        <select name="tipoDeSecuencia">
            <option value="alfa">Alfabética</option>
            <option value="num">Numérica</option>
            <option value="primos">Números Primos</option>
        </select>
        <input type="submit" value="Generar Secuencia">
    </form>
</body>

</html>