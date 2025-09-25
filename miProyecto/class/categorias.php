<?php
include '../class/autoload.php';

if (isset ($_POST ["accion"]) && $_POST ["accion"] === "guardar") {
    $miCtaegoria = new categorias();
    $miCtaegoria->nombre = $_POST  ["categoria"] ?? "";
    $miCtaegoria->guardar();
    
    header("Location: categorias.php");
    exit;
}

// Si viene por GET con ?add, mostramos el formulario
if (isset ($_GET["add"])) {
    categorias::eliminar($_GET["eliminar"]);
    header("Location: categorias.php");
    exit;
}

// Mostrar lista
$lista_ctg = categorias::listar();
include "views/lista_categorias.html";
