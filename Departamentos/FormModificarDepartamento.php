<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$codigo_departamento = $_GET['codigo_departamento'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  

  
  //Crear la consulta/sentencia 
  $query = "SELECT codigo_departamento,nombre_departamento,encargado_departamento,estado FROM departamentos WHERE codigo_departamento = '$codigo_departamento' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaDepartamentos = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosDepartamentos = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'codigo_departamento'=>$renglon['codigo_departamento'],
				'nombre_departamento'=>$renglon['nombre_departamento'],
				'encargado_departamento'=>$renglon['encargado_departamento'],
				'estado'=>$renglon['estado']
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



<h2>Formulario para MODIFICAR departamento</h2>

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
	<form name = "FormmodificarDepartamento" id="FormmodificarDepartamento" action="Departamentos/modificarDepartamento.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>Codigo Departamento*
			<input type="text" name="txtCodigo_departamento" id="txtCodigo_departamento" value="<?=$DatosDepartamentos['codigo_departamento']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Nombre Departamento*
			<input type="text" name="txtNombre_departamento" id="txtNombre_departamento" value="<?=$DatosDepartamentos['nombre_departamento']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Encargado departamento*
			<input type="text" name="txtEncargado_departamento" id="txtEncargado_departamento" value="<?=$DatosDepartamentos['encargado_departamento']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Estado*
			<input type="text" name="txtEstado" id="txtEstado" value="<?=$DatosDepartamentos['estado']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
		
	

  		<div>
		<input type="submit" name="btnModificarDepartamento" id="btnModificarDepartamento" value="Guardar cambios" />
</div>

</form>
</center>
