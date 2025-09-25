<?php
/*@autor Marianella Maselli*/
class categorias {
    public $id;
    public $nombre;
    
    private $db;
    private $tabla = "categoria";
    
    public function __construct() {
        $this->db = new dataBase();
    }
    
    public function guardar() {
    $datos = ["nombre_categoria" => $this->nombre];
    
    if (!empty ($this->id)) {
        return $this->db->update($this->tabla, $datos, [ "id" => $this->id]);
    } else {
        return $this->db->insert($this->tabla, $datos);
    }
    }
    
    public static function eliminar ($id) {
        $db = new dataBase();
        return $db->delete ("categoria", [ "id" => $id]);
    }
    
    public static function listar() {
        $db = new dataBase();
        return $db->select("categoria");
    }
    
    public static function obtnerPorId($id) {
        $db = new dataBase();
        $res = $db->select("categoria", [ "id" => $id]);
        return $res ? $res [0] : null;
    }
           
}
