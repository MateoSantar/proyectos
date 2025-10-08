¿<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
    <link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
    <script src="recursos/jquery/jquery.min.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center">Calculadora de IMC</h1>
        <form action="" method="post" class="p-4 border rounded">
            <div class="mb-3">
                <label for="altura" class="form-label">Altura (mts)</label>
                <input type="number" step="0.01" class="form-control" name="altura" id="altura" required>
            </div>
            <div class="mb-3">
                <label for="peso" class="form-label">Peso (kg)</label>
                <input type="number" step="0.1" class="form-control" name="peso" id="peso" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular IMC</button>

            <?php include 'calcular.php'; ?>
        </form>
    </div>
</body>
</html>
