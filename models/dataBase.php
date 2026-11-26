<?php 
class DataBase {
    const server = "localhost";
    const userBD = "root";
    const clave = "";
    const nameBD = "proyectomvc_php";

    public static function Conectar(){
        try{
            $conexion = new PDO("mysql:host=".self::server.";dbname=".self::nameBD.";charset=utf8",self::userBD,self::clave);
            return $conexion;

        } catch (PDOException $e) {
            return "Esta fallando". $e->getMessage();
    }
    }
}
