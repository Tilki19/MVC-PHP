<?php
require "models/marcas.php";
class MarcasController{
    private $modelo;
    public function __construct(){
        $this->modelo= new Marcas;
    }


    public function MostrarMarcas(){
        $marcas = $this ->modelo->GetMarcas();
        require "views/plantilla/encabezado.php";
        require "views/Marcas/listadoM.php";
        require "views/plantilla/pie.php";
        
    }

    public function FormularioM(){
        if(isset($_GET['id']) && intval($_GET['id']) > 0){
            $marca = $this ->modelo->TraerProId($_GET['id']);
        }else{
            $marca = null;
        }
        require "views/plantilla/encabezado.php";
        require "views/marcas/formularioM.php";
        require "views/plantilla/pie.php";
    }

    public function Guardar(){
        if(isset($_POST['id']) && intval($_POST['id'])>0){
            $this ->modelo->Actualizar($_POST['id']);

        }else{
            $this ->modelo->Insertar($_POST);
        }
        header("location:?c=marcas&a=mostrarmarcas");




    }
}