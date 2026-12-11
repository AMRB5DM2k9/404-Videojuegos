<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_desarrollador=$_GET['id_desarrollador'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_desarrollador,nombre,edad,Juegos_creados,nombre_compania FROM desarrolladores WHERE id_desarrollador = '$id_desarrollador' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $ListaDesarrolladores = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosDesarrolladores = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_desarrollador'=>$renglon['id_desarrollador'],
				'nombre'=>$renglon['nombre'],
				'edad'=>$renglon['edad'],
				'Juegos_creados'=>$renglon['Juegos_creados'],
				'nombre_compania'=>$renglon['nombre_compania'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($ListaDesarrolladores);
?>



<h2>Formulario para MODIFICAR desarrolladores</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)Juegos_creados del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo Juegos_creados
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	Juegos_creados correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormModificarDesarrolladores" id="FormModificarDesarrolladores" action="Desarrolladores/modificarDesarrolladores.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_desarrollador*
			<input type="text" name="txtid_desarrollador" id="txtid_desarrollador" value="<?=$DatosDesarrolladores['id_desarrollador']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>nombre*
			<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosDesarrolladores['nombre']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>edad*
			<input type="text" name="txtedad" id="txtedad" value="<?=$DatosDesarrolladores['edad']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Juegos_creados*
			<input type="text" name="txtJuegos_creados" id="txtJuegos_creados" value="<?=$DatosDesarrolladores['Juegos_creados']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>nombre_compania*
			<input type="text" name="txtnombre_compania" id="txtnombre_compania" value="<?=$DatosDesarrolladores['nombre_compania']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnModificarDesarrollador" id="btnModificarDesarrollador" value="Guardar cambios" />


</form>
</center>
