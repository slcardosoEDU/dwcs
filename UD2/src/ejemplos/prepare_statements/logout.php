<?php

//Si está autenticado
session_start();
if(isset($_SESSION['nic'])){
    //Elimino todas las variables de sesión.
    session_destroy();
    //Elimino la cookie de sesión
    $cookie_params = session_get_cookie_params();
    setcookie(session_name(),'',1000, $cookie_params['path'],$cookie_params['domain']);
}

//Redirijo a login.
header("Location:login.php");
exit;