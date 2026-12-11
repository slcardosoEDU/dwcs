<?php
include_once "Producto.php";
function getConnection()
{
    try {
        $dsn = getenv('EJ5_DB_DSN');
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASSWORD');
        $con = new PDO($dsn, $user, $pass);
        return $con;
    } catch (PDOException $th) {
        error_log("Error al conectarse a la base de datos.");
    }
}


function getProductos(): array
{
    $productos = [];
    try {
        $sql = "SELECT id_producto, nombre, descripcion, precio FROM PRODUCTO";
        $pdo = getConnection();
        $statement = $pdo->query($sql);
        //Preparo los datos para devolverlos
        foreach ($statement as $fila) {
            $producto = Producto::fromArray($fila);
            $productos[] = $producto;
        }
    } catch (PDOException $th) {
        error_log("Se ha producido un error al recuperar productos de la BD: " . $th->getMessage());
    } finally {
        $statement = null;
        $pdo = null;
    }

    return $productos;
}

function getProductosCarrito(?int $idCarrito = null)
{
    $productos = [];
    $pdo = getConnection();
    if (isset($idCarrito)) {
        //Obtengo de la BD todos los productos del carrito $idCarrito
        $sql = "SELECT p.nombre, p.id_producto, p.precio, p.descripcion
                FROM CARRITO_PRODUCTO cp
                INNER JOIN PRODUCTO p ON cp.id_producto = p.id_producto
                WHERE cp.id_carrito = :id_producto";

        try {
            $statement = $pdo->prepare($sql);
            $statement->bindValue("id_producto", $idCarrito, PDO::PARAM_INT);
            $statement->execute();
            foreach($statement as $fila){
                $productos[] = Producto::fromArray($fila);
            }
        } catch (PDOException $th) {
            error_log("Se ha producido un error al recuperar los productos del carrito $idCarrito de la BD. " . $th->getMessage());

        }finally{
            $pdo = null;
        }


        //Creamos objetos producto y los agregamos a la BD
    } else {
        session_start();
        if (!isset($_SESSION['carrito'])) {
            return [];
        }
        foreach ($_SESSION['carrito'] as $idProd) {
            $sql = "SELECT id_producto, nombre, descripcion, precio FROM PRODUCTO WHERE id_producto = ?";
            try {
                $statement = $pdo->prepare($sql);
                $statement->bindValue(1, $idProd, PDO::PARAM_INT);
                $statement->execute();
                $fila = $statement->fetch();
                if ($fila) {
                    $productos[] = Producto::fromArray($fila);
                } else {
                    error_log("El producto con id $idProd no se encuentra en la BD");
                }
            } catch (PDOException $th) {
                error_log("Se ha producido un error al recuperar el producto $idProd de la BD. " . $th->getMessage());
            }
            //Lo recupero de la BD
            //Lo meto en el array $productos
        }
        $pdo = null;
    }


    return $productos;
}

function addProductoCarrito(int $idProducto)
{
    session_start();
    $_SESSION['carrito'][$idProducto] = $idProducto;
}

function deleteProductoCarrito(int $idProducto)
{
    session_start();
    unset($_SESSION['carrito'][$idProducto]);
}

function addCarrito()
{

    $idCarrito = null;
    //Crear carrito en la BD con un ID único
    $sql = "INSERT INTO CARRITO() VALUES ()";
    try {
        $pdo = getConnection();
        $rows = $pdo->exec($sql);
        if ($rows != 1) {
            throw new PDOException("Error");
        }
        $idCarrito = $pdo->lastInsertId();
    } catch (PDOException $th) {
        error_log("Se ha producido un error al crear el carrito en la BD. " . $th->getMessage());
    } finally {
        $pdo = null;
    }
    //Guardar el ID en una cookie que caduque en 48h
    if (isset($idCarrito)) {
        setcookie("carrito", $idCarrito, time() + 172800);
    }

    return $idCarrito;
}

function getCarrito(): int|null
{
    //Recuperar el id de la cookie (si existe)
    if (isset($_COOKIE['carrito'])) {
        return intval($_COOKIE['carrito']);
    }
    return null;
}
