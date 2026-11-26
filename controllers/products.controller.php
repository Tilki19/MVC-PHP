<?php
require_once "models/products.php";
require_once "models/marcas.php";
class ProductsController{
    private $modelo;

    public function __construct(){

        $this->modelo = new Products();
    }

    public function MostrarTodo()
    {
        $marca = new Marcas();
        $products = $this->modelo->GetProducts();
        require "views/plantilla/encabezado.php";
        require "views/products/listado.php";
        require "views/plantilla/pie.php";

    }

    public function Formulario(){
        if(isset($_GET['id']) && intval($_GET['id'])>0){
            $producto = $this->modelo->TraerProId($_GET['id']);
        }else{
            $producto = null;
        }
        $marca = new Marcas();
        $marca = $marca->GetMarcas();
        require "views/plantilla/encabezado.php";
        require "views/products/formulario.php";
        require "views/plantilla/pie.php";
    }
    // Creacion y Edicion de productos
    public function Guardar(){
        $ubicacion = "./assets/img/productos/";

        if(isset($_FILES['imagen'])){
            $archivo = $ubicacion.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], $archivo);
        }

        if(isset($_POST['id']) && intval($_POST['id'])> 0){
            $archivo = isset($archivo) ? $archivo : $_POST['imagen'] ?? "N/A";
            $this->modelo->Actualizar($_POST, $archivo);
        } else{
            isset($archivo) ?? header("location:?c=products&a=formulario&error"); 
            $this->modelo->Insertar($_POST, $archivo);
        }
        header("location:?c=products&a=mostrartodo");
    }
    //Borrado de productos
    Public function Borrar(){
        $id = $_GET['id'];
        $this->modelo->Eliminar($id);
        header("location:?c=products&a=mostrartodo");
    }




}