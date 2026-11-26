 <?php 

 class Marcas{
    private $pdo;

    public function __CONSTRUCT() {
        $this->pdo = DataBase::Conectar();
    }

    // Crear
    public function Insertar($datosMarcas){
        $datos=array(
            $datosMarcas['nombre'],
            $datosMarcas['descripcion'],//por aqui 
        );
        try {
            $sql = "INSERT INTO marcas(nombre, descripcion) VALUES (?, ?)";
            return $this->pdo->prepare($sql)->execute($datos);

        }catch(Exception $e){
            die("No puedo insertar".$e->getMessage());
        }    


    }
    public function TraerProId($id){
        try {
            $sql = "SELECT * FROM marcas WHERE id=?";
            $consulta = $this -> pdo -> prepare($sql);
            $consulta -> execute(array($id));
            return $consulta -> fetch(PDO::FETCH_OBJ);

        } catch (Exception $e) {
            die($e -> getMessage());
        }

    }
 
    //Consultar
    public function GetMarcas(){
        try{
            $sql = "SELECT * FROM marcas";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch(Exception $e){
            die($e->getMessage());
        }
    }
    // Actualizar********

    public function Actualizar($datosMarcas){
        $datos=array(
            $datosMarcas['nombre'],
            $datosMarcas['descripcion'],
            
        );

        try {
            $sql = "UPDATE marcas SEt 
                nombre = ?,
                descripcion = ?,
                WHERE id = ?";
            return $this -> pdo -> prepare($sql) -> execute($datos);

        } catch (Exception $e) {
            die("No puedo insertar ".$e -> getMessage());
        }
    }

 }