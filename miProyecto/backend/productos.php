<?php
/*@autor Maselli Marianella*/

class productos {
    public $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $categoria;
    public $imagen;
    public $exist = false;
    
    private $db;
    
// Constructor:busca el producto por ID si se pasa uno 
    function __construct($id = null) {
        $this->db = new dataBase("mysql", "miproyecto", "127.0.0.1", "root", "");
        
        if ($id !== null) {
            $resp = $this->db->select("productos", "id = ?", array($id));
            if (isset ($resp [0]["id"])) {
                $this->id = $resp [0]["id"];
                $this->nombre = $resp [0]["nombre_producto"];
                $this->descripcion = $resp [0]["descripcion"];
                $this->precio = $resp [0]["precio"];
                $this->imagen = $resp [0]["imagen"];
                $this->categoria = $resp [0]["categoria_id"];
                $this->exist = true;
                        
            }  
    }
}

// Mostrar el objeto para depuracion
public function mostrar () {
    echo "<pre>";
    print_r($this);
    echo "<pre>";
}

// Guardar: insetar o actualizar segun corresponde
    public function guardar () {
        if ($this->exist) {
            return $this->actualizar ();
        } else {
            return $this->insertar();
        }
     
    }
    
 // Eliminar producto por ID 
 public function eliminar() {
     return $this->db->delete("productos", "id= ?", array (this->id));
 } 
 
 
 // Insertar un nuevo producto
 private function insertar() {
     $resp = $this->db->insert (
        "productos",
        "nombre_producto, descripcion, precio, imagen, categoria_id",
        "?, ?, ?, ?, ?",
        array ($this->nombre, $this->descripcion, $this->precio, $this->imagen, $this->categoria)
     );
         
         if ($resp) {
             $this->id = $resp;
             $this->exist = true;
             return true;
         } else {
             return false;
         }
 }
  
 
 // Actualizar un producto existente
 private function actualizar () {
     return $this->db->update (
        "productos",
        "nombre_producto = ?, descripcion = ?, precio = ?, imagen = ?, categoria_id = ?",
        "id = ?",
        array ($this->nombre, $this->descripcion, $this->precio, $this->imagen, $this->categoria, $this->id)
     );
 }
 
 // Listar todos los productos 
 static public function listar() {
  $db = new dataBase("mysql", "mi proyecto", "127.0.0.1", "root", "");
  return $db->select("productos");
 }
}
?>

  