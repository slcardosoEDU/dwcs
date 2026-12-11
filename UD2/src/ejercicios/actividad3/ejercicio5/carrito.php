<?php
include_once "acceso_datos.php";
if(isset($_GET['id'])){
    deleteProductoCarrito(intval($_GET['id']));
    echo "<script>alert('Producto eliminado.');</script>";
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
    <h1>Carrito</h1>
    <h2>Productos</h2>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th></th>
            </tr>
        <?php
        $productos = getProductosCarrito(getCarrito());
        foreach($productos as $p){
            echo "<tr>";
            echo "<td>".$p->getNombre()."</td>";
            echo "<td>".$p->getDescripcion()."</td>";
            echo "<td>".$p->getPrecio()."</td>";
            echo "<td><a href='?id=".$p->getId()."'>Borrar</a></td>";
            echo "</tr>";
        }
        
        ?>
    </table>
    <a href="listar_productos.php">Seguir comprando</a>
</body>

</html>