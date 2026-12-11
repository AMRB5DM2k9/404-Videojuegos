<?php
//Recibir el ID del Biblotecas
$id_biblioteca = $_REQUEST['id_biblioteca'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar Biblotecas
$query = "DELETE FROM bibliotecaspersonales WHERE id_biblioteca='$id_biblioteca'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Biblotecas eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaBibliotecas" id="Eliminarboton">Lista bibliotecas</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar Biblotecas</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>