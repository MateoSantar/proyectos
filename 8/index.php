<!DOCTYPE html>
<html lang="es">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Conversor de Monedas</title>
        <link rel="icon" type="image/png" href="img/favicon.png">
        <link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
        <script src="recursos/jquery/jquery.min.js"></script>
    </head>
    <body class="container mt-4">
        <div class="row">
            <div class="col-sm-12 col-md-8 offset-md-2">
                <h1 class="text-center mb-4">Conversor de monedas</h1>
            </div>
            <div class="col-sm-12 col-md-8 offset-md-2">
                <form action="" method="post" class="p-4 border rounded" style="background-color: #f8f9fa;">
                    <div class="mb-4">
                        <input type="text" class="form-control" id="monto" name="monto" placeholder="Ingrese el valor del dinero" required>
                    </div>
                    <div class="mb-4">
                        <label for="moneda_origen" class="form-label pb-1">Moneda de origen</label>
                        <select name="moneda_origen" id="" class="form-select" required>
                            <option value="USD">Dólares</option>
                            <option value="EUR">Euros</option>
                            <option value="GBP">Libras Esterlinas</option>
                            <option value="JPY">Yenes Japoneses</option>
                            <option value="CNY">Yuanes Chinos</option>
                            <option value="INR">Rupias Indias</option>
                            <option value="MXN">Pesos Mexicanos</option>
                            <option value="ARS">Pesos Argentinos</option>
                            <option value="BRL">Reales Brasileños</option>
                            <option value="COP">Pesos Colombianos</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="moneda_destino" class="form-label pb-1">Moneda de destino</label>
                        <select name="moneda_destino" id="" class="form-select" required>
                            <option value="USD">Dólares</option>
                            <option value="EUR">Euros</option>
                            <option value="GBP">Libras Esterlinas</option>
                            <option value="JPY">Yenes Japoneses</option>
                            <option value="CNY">Yuanes Chinos</option>
                            <option value="INR">Rupias Indias</option>
                            <option value="MXN">Pesos Mexicanos</option>
                            <option value="ARS">Pesos Argentinos</option>
                            <option value="BRL">Reales Brasileños</option>
                            <option value="COP">Pesos Colombianos</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="btn btn-primary">Calcular</button>
                    </div>
                </form>
                <?php include 'calcular.php';?>
            </div>
        </div>
    </body>
</html>
