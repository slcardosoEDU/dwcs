<?php
include "db.php";
class ArticlesModel extends Db
{
    public function getAll()
    {

        $articles = [];
        try {
            $pdo = $this->getConnection();
            $sql = "SELECT cod_articulo, titulo, fecha FROM articulo";
            $stm = $pdo->query($sql);
            $articles = $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $th) {
           error_log("Error recuperando todos los artículos.");
        }finally{
            $stm = null;
            $pdo = null;
        }
        return $articles;
    }
}
