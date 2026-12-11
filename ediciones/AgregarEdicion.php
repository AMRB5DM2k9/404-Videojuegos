<?php

//$_REQUEST es una variable global/supervariable, es un arreglo
 //print_r mostrar datos/arreglos
 //print_r($_REQUEST);

//mostrar datos, pero muestra el tipo de dato y cuantis car
 var_dump($_REQUEST);
 
 //lectura de las variables donde tiene la informacion capturada en el formulario
 $txtjuego=$_REQUEST['txtjuego'];
 $txtedicion=$_REQUEST['txtedicion'];
 $txtversion_juego=$_REQUEST['txtversion_juego'];
 $txtnum_lanzamiento=$_REQUEST['txtnum_lanzamiento'];
 $nombreImagen = 'default.jpg';

// Procesar la imagen subida
if (isset($_FILES['txtimagen']) && $_FILES['txtimagen']['error'] === UPLOAD_ERR_OK) {
    $carpetaDestino = "../images/ediciones/";
    
    // Crear la carpeta si no existe
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    // Evitar nombres repetidos agregando la fecha/hora al inicio
    $nombreOriginal = basename($_FILES['txtimagen']['name']);
    $nombreImagen = time() . "_" . str_replace(" ", "_", $nombreOriginal);
    $rutaFinal = $carpetaDestino . $nombreImagen;

    // Mover la imagen de la carpeta temporal a images/ediciones/
    if (!move_uploaded_file($_FILES['txtimagen']['tmp_name'], $rutaFinal)) {
        echo "<h2>Error al guardar la imagen en el servidor.</h2>";
        $nombreImagen = 'default.jpg';
    }
}

   //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  print_r ($conexion);
  
  //sentencia de insertar datos
  // el ID o llave primaria no se escribe en la sentencia
  //sintaxis
  // INSERT INTO costo tabla (campos) VALUES (datos a insertar/variables)
  // la cantidad de los campos son la misma que la cantidad de datos o variable
  //el orden de los campos es el mismo que el orden de las variables o los datos
  
// Sentencia SQL incluyendo el campo imagen
$query = "INSERT INTO ediciones_juego (juego, edicion, version_juego, num_lanzamiento, imagen) 
          VALUES ('$txtjuego', '$txtedicion', '$txtversion_juego', '$txtnum_lanzamiento', '$nombreImagen')";
  
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Edicion agregada con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaEdiciones">Lista Ediciones de juegos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al registrar el alumno :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>