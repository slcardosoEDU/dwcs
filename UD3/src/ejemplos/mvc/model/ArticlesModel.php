<?php
include "db.php";
class Articles
{
    public function getAll()
    {
        $db = new Db();
        $db->createConnection('mi-host', 'mi-usuario', 'mi-clave', 'mi-BD');
        $articles = $db->dataQuery('SELECT fecha, titulo FROM articulo');
        $db->closeConnection();
        return $articles;
    }
}
