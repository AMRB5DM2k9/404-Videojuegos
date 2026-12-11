<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_usuarios = $_GET['id_usuarios'] ?? '';

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_usuarios,nombre,edad,genero,username FROM usuarios WHERE id_usuarios = '$id_usuarios' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $ListaUsuarios = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosUsuario = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_usuarios'=>$renglon['id_usuarios'],
				'nombre'=>$renglon['nombre'],
				'edad'=>$renglon['edad'],
				'genero'=>$renglon['genero'],
				'username'=>$renglon['username'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($DatosAlumno);
?>



<h2>Formulario para MODIFICAR Usuarios</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)genero del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo genero
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	genero correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormModificarUsuario" id="FormModificarUsuario" action="usuarios/modificarUsuarios.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_usuarios*
			<input type="text" name="txtID_usuarios" id="txtID_usuarios" value="<?=$DatosUsuario['id_usuarios']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>nombre*
			<input type="text" name="txtNombre" id="txtNombre" value="<?=$DatosUsuario['nombre']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>edad*
			<input type="text" name="txtEdad" id="txtEdad" value="<?=$DatosUsuario['edad']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>genero*
			<input type="text" name="txtGenero" id="txtGenero" value="<?=$DatosUsuario['genero']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>username*
			<input type="text" name="txtUsername" id="txtUsername" value="<?=$DatosUsuario['username']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnModificarUsuario" id="btnModificarUsuario" value="Guardar cambios" />


</form>
</center>
