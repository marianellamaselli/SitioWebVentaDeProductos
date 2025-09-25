//$(document).ready(function(){
//    alert("Funciona Correctamente")
//})

$("#form_categorias").submit(function(){
    var nombre = $("#categorias").val();
    
    if($.trim(nombre)===''){
        alert ("Debe completar el nombre de la Categoria \nMarianella Maselli ");
        return false;
    }
    return true
    
})

$("#form_productos").submit(function(){
    var producto = $("#nombre").val();
    var description = $("#description").val();
    var imagen = $("#imagen").val();
    var categoria = $("#categoria").val();
    
    var errores = [];
    
    if ($.trim(producto)==='') {
        errores.push("Debe ingresar el nombre del Producto");
    }
    if ($.trim(description)==='') {
        errores.push("Debe ingresar una descripcion del Producto");
    }
    if ($.trim(imagen)==='') {
        errores.push("Debe ingresar una imagen del Producto");
    }
    if ($.trim(categoria)==='') {
        errores.push("Debe ingresar la categoria del Producto");
    }
    
    if (errores.length > 0) {
        errores.unshift("Por favor, corrija los siguientes errores:");
    alert(errores.join("\n"));
    return false;
    }
    return true;
    
}); 