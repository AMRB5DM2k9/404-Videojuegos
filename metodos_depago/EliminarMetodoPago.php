<?php
//Recibir el ID del cliente
$id_metodo_pago = $_REQUEST['id_metodo_pago'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM metodos_depago WHERE id_metodo_pago='$id_metodo_pago'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Metodo de pago eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verlistaMetodosPago" id="Eliminarboton">Lista M&eacutetodos de pago</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar el metodo de pago</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>