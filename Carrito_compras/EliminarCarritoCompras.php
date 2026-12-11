<?php
//Recibir el ID del cliente
$id_carrito = $_REQUEST['id_carrito'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM carrito_compras WHERE id_carrito='$id_carrito'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>carrito eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verlistaCarrito_compras" id="Eliminarboton">Lista Carritos de compra</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar el carrito</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>