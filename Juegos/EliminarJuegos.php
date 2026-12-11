<?php
$id_juego = $_REQUEST['id_juego'];
$conexion = new mysqli('localhost','root','','basededatos_404');
$query = "DELETE FROM juegos WHERE id_juego='$id_juego'";

if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Juego eliminado con &eacute;xito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaJuegos" id="Eliminarboton">Lista juegos</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar juego</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>
