<?php
/*@autor Marianella Maselli*/
class autocarga {
    static public function cargar_clase ($clase) {
        $base = __DIR__ . DIRECTORY_SEPARATOR;
        
        // Mapa manual de clases importantes
        $arrayClase = [ 
            "base_datos" => $base . "dataBase.php",
            "categorias" => $base . "categorias.php",
            "productos" => $base . "productos.php",
           
            ];
       // Buscar en el mapa manual
        if (isset ($arrayClase [$clase])) {
            if (file_exists($arrayClase [$clase])) {
                require_once $arrayClase [$clase];
                return;
            } else {
                throw new Exception("Archivo de clase no encontrado [" . $arrayClase [$clase] . "]");
            }
        } 
        // Carga automatica por convencion (NombreClase.php)
        $auto = $base . ".php";
        if (file_exists($auto)) {
            require_once $auto;
            return;
        }        
        // Carga automatica tipo PSR-4 (si usas namespace)
        $psr = $base . str_replace("\\", DIRECTORY_SEPARATOR, $clase) . "php";
        if (file_exists($auto)) {
            require $auto;
            return;
        }
        // Si no se encontro
        throw new Exception("No se pudo cargar la clase: $clase");
        }
}

// Registrar el autoload 
spl_autoload_register(["Autocraga", "cargar_clase"]);

