<?php

class Ventas{
    private $pdo;

    public function __construct(){
        $this->pdo = DataBase::Conectar();
    }

    public function TraerTodo(){
        try{
            $sql = "SELECT * FROM ventas";
            $consulta = $this->pdo->query($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        }catch(Exception $e){
            die($e->getMessage());
        }
    }
}