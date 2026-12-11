<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_plataforma = $_GET['id_plataforma'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  

  
  //Crear la consulta/sentencia 
  $query = "SELECT id_plataforma,tipo_plataforma,nombre_plataforma,encargado_plataforma FROM plataformas WHERE id_plataforma = '$id_plataforma' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaPlataformas = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosPlataforma = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_plataforma'=>$renglon['id_plataforma'],
				'tipo_plataforma'=>$renglon['tipo_plataforma'],
				'nombre_plataforma'=>$renglon['nombre_plataforma'],
				'encargado_plataforma'=>$renglon['encargado_plataforma']
				 //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  

?>



<h2>Formulario para MODIFICAR Plataformas</h2>

<!--Formulario para modificar un empleado-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)Nombre del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo Nombre
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	Nombre correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar empleado es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormmodificarPlataforma" id="FormmodificarPlataforma" action="Plataformas/modificarPlataforma.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_empleado*
			<input type="text" name="txtId_Plataforma" id="txtId_Plataforma" value="<?=$DatosPlataforma['id_plataforma']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>tipo_plataforma*
			<input type="text" name="txtTipo_Plataforma" id="txtTipo_Plataforma" value="<?=$DatosPlataforma['tipo_plataforma']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>nombre_plataforma*
			<input type="text" name="txtNombre_Plataforma" id="txtNombre_Plataforma" value="<?=$DatosPlataforma['nombre_plataforma']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>encargado_plataforma*
			<input type="text" name="txtEncargado_Plataforma" id="txtEncargado_Plataforma" value="<?=$DatosPlataforma['encargado_plataforma']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
		
	

	
		<input type="submit" name="btnModificarPlataforma" id="btnModificarPlataforma" value="Guardar cambios" />


</form>
</center>
