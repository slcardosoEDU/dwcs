<?php
class ArticlesController{

    public function main(){
        //
    }

    /**
     * Recupera todos los árticulos y los devuelve en una vista.
     */
    public function showAll(){

        //Me voy al modelo y recupero los datos
        $articulos = null;
        View::show("showArticles", $articulos);

    }
}