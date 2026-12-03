<?php

class Products{
    private $pdo; // php data objetc 
    
    public function __CONSTRUCT(){
        $this -> pdo = DataBase::Conectar();    
    }

    public function Cantidad(){
        try {
            $sql = "SELECT SUM(cantidad) as cantidad from productos";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute();
            return $consulta -> fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e -> getMessage());
        }
    }
    
    public function Precio(){
        try {
            $sql = "SELECT SUM(cantidad * precio) as total from productos";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute();
            return $consulta -> fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e -> getMessage());
        }
    }
    public function GetProducts(){
        try {
            $sql = "SELECT * FROM productos";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute();
            return $consulta -> fetchAll(PDO::FETCH_OBJ);

        } catch (Exception $e) {
            die($e -> getMessage());
        }

    }

    public function Insertar($datosProductos, $imagen){
        $datos=array(
            $datosProductos['nombre'],
            $datosProductos['marca'],
            $datosProductos['precio'],
            $datosProductos['costo'],
            $datosProductos['cantidad'],
            $imagen,
        );

        try {
            $sql = "INSERT INTO productos(nombre, marca, precio, costo, cantidad, imagen) VALUES (?, ?, ?, ?, ?, ?)";
            return $this -> pdo -> prepare($sql) -> execute($datos);

        } catch (Exception $e) {
            die("No puedo insertar ".$e -> getMessage());
        }
    }

    public function Eliminar($id){
        try {
            $sql = "DELETE FROM productos WHERE id = ?";
            $this -> pdo -> prepare($sql)->execute(array($id));
        } catch (Exception $e) {
            die("No se puedo eliminar".$e -> getMessage());
        }
    }

     public function Actualizar($datosProductos, $archivo){
        $datos=array(
            $datosProductos['nombre'],
            $datosProductos['marca'],
            $datosProductos['precio'],
            $datosProductos['costo'],
            $datosProductos['cantidad'],
            $archivo,
            $datosProductos['id'],
        );

        try {
            $sql = "UPDATE productos SEt 
                nombre = ?,
                marca = ?,
                precio = ?,
                costo = ?,
                cantidad = ?,
                imagen = ?
                WHERE id = ?";
            return $this -> pdo -> prepare($sql) -> execute($datos);

        } catch (Exception $e) {
            die("No puedo insertar ".$e -> getMessage());
        }
    }

    public function TraerProId($id){
        try {
            $sql = "SELECT * FROM productos WHERE id=?";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute(array($id));
            return $consulta -> fetch(PDO::FETCH_OBJ);

        } catch (Exception $e) {
            die($e -> getMessage());
        }

    }
    // Traer productos Venta
    public function TraerProductosVenta(){
        try {
            $sql = "SELECT p.id, p.nombre, m.nombre as marca, p.precio, p.cantidad FROM productos p JOIN marcas m ON p.marca = m.id";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute();
            return $consulta -> fetchAll(PDO::FETCH_OBJ);

        } catch (Exception $e) {
            die($e -> getMessage());
        }

    }

    
}



