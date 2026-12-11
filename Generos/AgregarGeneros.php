<?php

//$_REQUEST es una variable global/supervariable, es un arreglo
 //print_r mostrar datos/arreglos
 //print_r($_REQUEST);

//mostrar datos, pero muestra el tipo de dato y cuantis car
 var_dump($_REQUEST);
 
 //lectura de las variables donde tiene la informacion capturada en el formulario
 $txtNombre=$_REQUEST['txtNombre'];
 $txtEdad_Minima=$_REQUEST['txtEdad_Minima'];
 $txtLetra=$_REQUEST['txtLetra'];
 $txtDescripcion=$_REQUEST['txtDescripcion'];
 
 
   //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  print_r ($conexion);
  
  //sentencia de insertar datos
  // el ID o llave primaria no se escribe en la sentencia
  //sintaxis
  // INSERT INTO nombre tabla (campos) VALUES (datos a insertar/variables)
  // la cantidad de los campos son la misma que la cantidad de datos o variable
  //el orden de los campos es el mismo que el orden de las variables o los datos
  
  $query = "INSERT INTO generos (Nombre, Edad_Minima, Letra, Descripcion)
  VALUES ('$txtNombre', '$txtEdad_Minima', '$txtLetra', '$txtDescripcion')";
  
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Genero registrado correctamente</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaGeneros">Lista de Generos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Hubo un error al registrar al alumno</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>