<?php
/*
Utilizo una variable de sesión $nic con el nombre del usuario autenticado.
*/
//Si está logueado entonces redirijo a restringido.
include_once("funciones.php");
session_start();
if (isset($_SESSION['nic'])) {
    header("Location:restringido.php");
    exit;
}

//Compruebo login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errores = [];
    $nic = $_POST['nic'] ?? '';
    $pass = $_POST['pass'] ?? '';

    $nic = trim($nic);

    if (empty($nic)) {
        $errores[] = "El nic es obligatorio.";
    }

    if (empty($pass)) {
        $errores[] = "La contraseña es obligatoria";
    }

    //Compruebo login
    if (count($errores) == 0) {
        if (comprobar_usuario($nic, $pass)) {
            $_SESSION['nic'] = $nic;
            header("Location:restringido.php");
            exit;
        } else {
            $errores[] = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <fieldset>
        <form action="" method="post">
            <label for="nic">Nombre de usuario (nic)</label><br>
            <input type="text" name="nic"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <?php
    if(isset($errores) && count($errores)>0){
        echo "<div style='color:red;'><ul>";
        foreach($errores as $error){
            echo "<li>".$error."</li>";
        }
        echo "</ul></div>";
    }
    ?>
    <a href="registro.php">Registrar usuario</a>

</body>

</html>