<?php
//Recibir el ID del cliente
$id_compra = $_REQUEST['id_compra'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM compras WHERE id_compra='$id_compra'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Compra eliminada con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaCompras" id="Eliminarboton">Lista compras</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar compra</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>