<?php
require_once "models/Ventas.php";
require_once "models/products.php";

class VentaController{
    public $modelo;

    public function __construct(){
        $this->modelo = new Ventas();
    }
    public function MostrarTodo(){
        
        $ventas = $this->modelo->TraerTodo();    
        require "views/plantilla/encabezado.php";
        require "views/ventas/listado.php";
        require "views/plantilla/pie.php";

    }

    public function Formulario(){
        $productos = new Products();
        $productos = $productos->TraerProductosVenta();
        require "views/plantilla/encabezado.php";
        require "views/ventas/formulario.php";
        require "views/plantilla/pie.php";    
    }

    public function RegistrarVenta(){
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $productos = $data['productos'] ?? [];
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(400);
            echo json_encode(['ok' => false, 'mensaje' => 'Petición Invalida']);
            exit;
        }
        try {
            $id = (new Ventas())->Registrar($productos);
            echo json_encode(['ok' => true, 'idVenta' => $id]);
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'mensaje' => 'Error al registrar venta']);
        }
    }



}