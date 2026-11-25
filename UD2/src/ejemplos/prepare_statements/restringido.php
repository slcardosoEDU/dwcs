<?php
/*
Utilizo una variable de sesión $nic con el nombre del usuario autenticado.
*/
//Si NO está logueado entonces redirijo a login.
session_start();
if(!isset($_SESSION['nic'])){
    header("Location:login.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sección restringida</title>
</head>
<body>
    <h1>Sección restringida</h1>
    Estás logueado con el usuario <?= $_SESSION['nic'] ?>. Pulsa aquí para salir: <a href="logout.php">Logout</a>
    <p>
        Esta sección esta restringida solo para los usuarios que están registrados.
    </p>
</body>
</html>