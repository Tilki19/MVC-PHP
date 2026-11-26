<?php
require "models/products.php";
class InicioController{
    public function Inicio(){
        $products = new Products();
        $resultado = $products->Cantidad();
        $precio = $products->Precio()->total;
        require "views/plantilla/encabezado.php"; 
        require "views/inicio.php";
        require "views/plantilla/pie.php";

    }
}