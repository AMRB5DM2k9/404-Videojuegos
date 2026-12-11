<?php
$txtTipo_Plataforma = $_POST['txtTipo_Plataforma'];
$txtNombre_Plataforma = $_POST['txtNombre_Plataforma'];
$txtEncargado_Plataforma = $_POST['txtEncargado_Plataforma'];

// Guardar imagen en Proyecto_404/Plataformas/imagenesplataformas/
$nombreImagen = $_FILES['txtImagen_Plataforma']['name'];
$rutaTemporal = $_FILES['txtImagen_Plataforma']['tmp_name'];
$rutaDestino = "imagenesplataformas/" . $nombreImagen;

move_uploaded_file($rutaTemporal, $rutaDestino);

$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

$query = "INSERT INTO plataformas (tipo_plataforma, nombre_plataforma, encargado_plataforma, imagen)
          VALUES ('$txtTipo_Plataforma', '$txtNombre_Plataforma', '$txtEncargado_Plataforma', '$nombreImagen')";

if ($resultado = mysqli_query($conexion, $query)) {
?>
    <h2>Plataforma registrada con exito :D</h2>
    <li><a href="http://localhost/Proyecto_404/?accion=verListaPlataformas">Lista Plataformas</a></li>
<?php
} else {
?>
    <h2>Error al registrar la plataforma :c</h2>
    <h2><?= mysqli_error($conexion) ?></h2>
<?php
}
?>