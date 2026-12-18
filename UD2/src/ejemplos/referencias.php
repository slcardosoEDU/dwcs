<?php

function ejemploSimple()
{
    $var = 5;

    var_dump($var);

    $var2 = &$var;

    var_dump($var2);

    $var += 1;
    echo 'Sumo 1 a $var <br>';
    var_dump($var);
    var_dump($var2);
}

function suma(&$a, &$b){
    if(!is_numeric($a)){
        $a = 0;
    }
    if(!is_numeric($b)){
        $b = 0;
    }
    $suma = $a + $b;
    error_log("La suma $a+$b es $suma");    
}

/**
 * Diferencia entre bindValue y bindParam.
 */
function enPDO(){
    $nic = "FooBla";
    $nombre = "Foo";
    $ap1 = "bla";
    $ap2 = "bla";
    $mail = "bla";
    $pass = "abc123.";
    $sql = "INSERT INTO USUARIO(nic, nombre, apellido1, apellido2, mail, pass) 
    VALUES (:nic, :nombre, :ap1, :ap2, :mail, :pass)";

    $pdo = new PDO("mysql:host=db;dbname=desarrollo","usuario","abc1234");

    $stm = $pdo->prepare($sql);
    $stm->bindParam(":nic", $nic);
    $stm->bindValue(":nombre", $nombre."%");

    // Esto no va. No es una referencia!
    // $stm->bindParam(":nombre", $nombre."%");
    $stm->bindValue(":ap1", "Snow");
    $stm->bindValue(":ap2", $ap2);
    $stm->bindValue(":mail", $mail);
    // Esto tampoco es una referencia.
    // $stm->bindParam(":pass", password_hash($pass, PASSWORD_DEFAULT));
    $stm->bindValue(":pass", password_hash($pass, PASSWORD_DEFAULT));
    //Operaciones con los parametros.
    $nic .= "prueba";

    $stm->execute();
    
}


$inA = "dos";
$inB = 5;
suma($inA, $inB);

//Sigo con mi programa.
echo "Entrada 1: $inA<br>";
echo "Entrada 2: $inB<br>";

enPDO();