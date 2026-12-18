<?php
class View{

    public static function show(string $viewName, $data=null){
        include("$viewName.php");
    }
}