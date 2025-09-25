<?php
/*@autor Maselli Marianella*/
class dataBase {
    private $host = "127.0.0.1";
    private $dbname = "miproyecto";
    private  $username = "root";
    private $password = "";
    private $pdo;
    
    public function __construct() {
        try {
        $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       
    } catch (PDOException $e) {
        die ("Error de conexion: " . $e->getMessage());
    }           
}
// SELECT con filtros, orden y limite opcionales
public function select ($tabla, $filtros = null, $arr_prepare = null, $orden = null, $limit = null) {
    $sql = "SELECT * FROM $tabla";
    
    if ($filtros != null) {
        $sql .= " WHERE $filtros";
    }
    if ($orden != null) {
        $sql .= " ORDER BY $orden";   
    } 
    if ($limit != null) {
        $sql .= " LIMIT $limit";
    }
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($arr_prepare);
    if ($stmt) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        throw new Exception("No se pudo realizar la consulta SELECT.");
    }
}
// DELETE con filtros obligatorios
    public function delete ($tabla, $filtros, $arr_prepare = null) {
        $sql = "DELETE FROM $tabla WHERE $filtros";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($arr_prepare);
        if ($stmt) {
            return true;   
        } else {
        throw new Exception("No se pudo realizar la consulta DELETE.");
        }   
    }
    // INSERT con campos y valores como string + array opcional para bind
    public function insert ($tabla, $campos, $valores, $arr_prepare = null) {
        $sql = " INSERT INTO $tabla ($campos) VALUES ($valores)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($arr_prepare);
        if ($stmt) {
            return $this->pdo->lastInsertId(); 
        } else {
        throw new Exception("No se pudo realizar la consulta INSERT.");
        }   
    }
    // UPDATE con campos SET, filtros WHERE y array de valores
    public function update ($tabla, $campos, $filtros, $arr_prepare = null) {
        $sql = " UPDATE $tabla SET $campos WHERE $filtros";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($arr_prepare);
        if ($stmt) {
            return  true; 
        } else {
            echo "<pre>";
            print_r($stmt->errorInfo() );
            echo "<pre>";
            throw new Exception("No se pudo realizar la consulta UPDATE.");    
        }
        }   
    }
?>    
    
    