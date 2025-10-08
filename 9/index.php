<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de contraseñas</title>
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
    <script src="recursos/jquery/jquery.min.js"></script>
    <style>
        label{
            user-select: none;
        }
        h1{
            user-select: none;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-sm-12">
                <h1 class="text-center mt-4"> Generador de Contraseñas</h1>
            </div>
            <div class="col-md-12">
                <form action="" class="p-4 border rounded" method="post">
                    <div class="mb-4 form-control">
                        <label for="longitud" class="form-label pb-1">Longitud de la contraseña:</label>
                        <input type="number" class="form-control" id="longitud" name="longitud" min="4" max="128"
                            value="12" required>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="mayus" name="mayus">
                        <label for="mayus" class="form-check-label ms-2">Incluir mayúsculas</label>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="minus" id="minus">
                        <label for="minus" class="form-check-label ms-2">Incluir minúsculas</label>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="numbers" id="numbers">
                        <label for="numbers" class="form-check-label ms-2">Incluir números</label>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="specials" id="specials">
                        <label for="specials" class="form-check-label ms-2">Incluir caracteres especiales</label>
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="btn btn-primary">Generar Contraseña</button>
                    </div>
                    <?php include 'calcular.php';
                
                    ?>
                </form>
            </div>
        </div>
    </div>
</body>

</html>