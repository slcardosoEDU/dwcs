<?php
include_once "model/ArticlesModel.php";
include_once "view/View.php";
class ArticlesController{

    public function main(){
        $arts = json_encode(
            [
                ['titulo'=>'Ratón', 'fecha'=> '2024-07-09'],
                ['titulo'=>'Teclado', 'fecha'=> '2024-07-09'],
            ]
        );
        setcookie('articulos', $arts);
        View::show("main");
    }

    /**
     * Recupera todos los árticulos y los devuelve en una vista.
     */
    public function showAll(){
        if(isset($_COOKIE['articulos'])){
            $articulos = json_decode($_COOKIE['articulos'],true);
        }else{
            $modelo = new ArticlesModel();
            $articulos = $modelo->getAll();

        }
        //Me voy al modelo y recupero los datos
        View::show("showArticles", $articulos);

    }
}