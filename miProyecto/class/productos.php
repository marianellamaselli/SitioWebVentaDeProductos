<?php
include '../class/autoload.php';
if (isset ($_POST ["accion"]) && $_POST ["accion"] === "guardar") {
    $miProducto = new productas();
    $miproducto->nombre = $_POST ["nombre"] ?? "";
    $miproducto->descripcion = $_POST ["descripcion"] ?? "";
    $miproducto->precio = $_POST ["precio"] ?? 0;
    $miproducto->categoria = $_POST ["categoria_id"] ?? null;  
// Procesar imagen subida
    if (isset ($_FILES ["imagen"]) && $_FILES ["imagen"] ["error"] === 0) {
        $uploadDir = '../assets/img';
        $filename = basename ($_FILES ["imagen"] ["name"]);
        $targetFilePath = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES ["imagen"]["tmp_name"], $targetFilePath)) {
            $miproducto->imagen = '/assets/img'. $filename;
        } else {
            $miproducto->imagen = "";
        }
    } else {
        $miproducto->imagen = "";
    }
    
    $miproducto->guardar ();
    header ("Location: productos.php");
    exit;
}
// Si viene por GET con ?add, mostramos el formulario
if (isset ($_GET ["add"])) {
    include 'views/productos.html';
    die ();
}
// Si viene ?eliminar=id
if (isset ($_GET["eliminar"])) {
    productos::eliminar($_GET ["eliminar"]);
    header ("Location: productos.php");
    exit;
}

// Mostrar lista
$lista_pro = productos::listar();
include 'views/lista_productos.html';

