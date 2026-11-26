<?php 
require "models/dataBase.php";
 

if (!isset($_GET['c'])) {
    require_once "controllers/inicio.controller.php";
    $controller = new InicioController();
    call_user_func(array($controller,"Inicio"));

}else{
    $controller = $_GET['c'];
    if(!file_exists('controllers/'.$controller.'.controller.php')){
        require "views/error404.php";
    }else{
        require_once "controllers/$controller.controller.php";
        $controller = ucwords($controller)."Controller";
        $controller = new $controller;
        $accion = isset($_GET['a']) ? $_GET['a'] : "Inicio";
        call_user_func(array($controller, $accion));
    }
}


?>