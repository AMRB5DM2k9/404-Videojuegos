<?php
// Lectura de los datos de texto del formulario
$txtNombre  = $_REQUEST['txtNombre'];
$txtedad    = $_REQUEST['txtedad'];
$txtPuesto  = $_REQUEST['txtPuesto'];
$txtHorario = $_REQUEST['txtHorario'];

// Procesar la imagen subida
$nombreFoto = ""; // Queda vacío si no se seleccionó ninguna imagen

if (isset($_FILES['archivoFoto']) && $_FILES['archivoFoto']['error'] === UPLOAD_ERR_OK) {
    // Obtener nombre original del archivo (ej. "jose.jpg")
    $nombreOriginal = basename($_FILES['archivoFoto']['name']);
    
    // Le agregamos la hora/fecha delante para evitar que dos fotos con el mismo nombre se sobrescriban
    $nombreFoto = time() . "_" . $nombreOriginal;
    
    // Ruta destino (como AgregarEmpleado.php está dentro de Empleados/, solo entra a ImagenesEmpleados/)
    $rutaDestino = "ImagenesEmpleados/" . $nombreFoto;
    
    // Mover el archivo temporal a la carpeta final
    move_uploaded_file($_FILES['archivoFoto']['tmp_name'], $rutaDestino);
}

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

// Sentencia INSERT incluyendo la columna 'foto'
$query = "INSERT INTO empleados (nombre, edad, puesto, horario, foto)
          VALUES ('$txtNombre', '$txtedad', '$txtPuesto', '$txtHorario', '$nombreFoto')";

if ($resultado = mysqli_query($conexion, $query)) {
?>
    <h2>Empleado registrado con éxito :D</h2>
    <li><a href="http://localhost/Proyecto_404/?accion=verListaEmpleados">Lista empleados</a></li>
<?php
} else {
    echo "<h2>Error al registrar el empleado :c</h2>";
    echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
}
?>