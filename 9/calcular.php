<link href="recursos/bootstrap/bootstrap.min.css" rel="stylesheet">
<?php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }
    $long = isset($_POST['longitud']) ? (int)$_POST['longitud'] : 12;
    $mayus = isset($_POST['mayus']);
    $minus = isset($_POST['minus']);
    $numbers = isset($_POST['numbers']);
    $specials = isset($_POST['specials']);
    if ($long < 4 || $long > 128) {
        echo '<div class="alert alert-danger" role="alert">La longitud debe estar entre
4 y 128.</div>';
        return;
    }
        $chars = '';
        if ($mayus) $chars .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if ($minus) $chars .= 'abcdefghijklmnopqrstuvwxyz';
        if ($numbers) $chars .= '0123456789';
        if ($specials) $chars .= '!@#$%^&*()_+-=[]{}|;:,.<>?';
        if (empty($chars)) {
            echo '<div class="alert alert-danger" role="alert">Debe seleccionar al menos un tipo de carácter.</div>';
            return;
        }
        $password = '';
        for ($i = 0; $i < $long; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        echo '<div class="alert alert-success" role="alert">Contraseña generada: <strong>' . htmlspecialchars($password) . '</strong></div>';
?>