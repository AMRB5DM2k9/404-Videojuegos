<?php
//Recibir el ID del Biblotecas
$id_factura = $_REQUEST['id_factura'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar Biblotecas
$query = "DELETE FROM facturas WHERE id_factura='$id_factura'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Factura eliminada con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaFacturas" id="Eliminarboton">Lista facturas</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar FACTURA</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>