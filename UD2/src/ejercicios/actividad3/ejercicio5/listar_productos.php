<?php
include_once "acceso_datos.php";
if(isset($_GET['id'])){
    $idCarrito = getCarrito();
    if(!isset($idCarrito)){
        $idCarrito = addCarrito();
    }
    addProductoCarrito(intval($_GET['id']));
    echo "<script>alert('Producto agregado.');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>

<body>
    <h1>Productos</h1>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Carrito</th>
            </tr>
        <?php
        $productos = getProductos();
        foreach($productos as $p){
            echo "<tr>";
            echo "<td>".$p->getNombre()."</td>";
            echo "<td>".$p->getDescripcion()."</td>";
            echo "<td>".$p->getPrecio()."</td>";
            echo "<td><a href='?id=".$p->getId()."'>+</a></td>";
            echo "</tr>";
        }
        
        ?>
    </table>

    <a href="carrito.php">Ver carrito</a>
</body>

</html>