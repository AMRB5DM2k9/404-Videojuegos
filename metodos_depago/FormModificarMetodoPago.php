<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_metodo_pago = $_GET['id_metodo_pago'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 // print_r ($conexion);
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_metodo_pago,nombre,tipo,descripcion,estado FROM metodos_depago WHERE id_metodo_pago = '$id_metodo_pago' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $ListaMetodosPago = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosMetodoPago = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_metodo_pago'=>$renglon['id_metodo_pago'],
				'nombre'=>$renglon['nombre'],
				'tipo'=>$renglon['tipo'],
				'descripcion'=>$renglon['descripcion'],
				'estado'=>$renglon['estado'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($ListaMetodosPago);
?>



<h2>Formulario para MODIFICAR Metodos pago</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)descripcion del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo descripcion
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	descripcion correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormModificarMetodoPago" id="FormModificarMetodoPago" action="metodos_depago/modificarMetodosPago.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_metodo_pago*
			<input type="text" name="txtid_metodo_pago" id="txtid_metodo_pago" value="<?=$DatosMetodoPago['id_metodo_pago']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>nombre*
			<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosMetodoPago['nombre']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>tipo*
			<input type="text" name="txttipo" id="txttipo" value="<?=$DatosMetodoPago['tipo']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>descripcion*
			<input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$DatosMetodoPago['descripcion']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>estado*
			<input type="text" name="txtestado" id="txtestado" value="<?=$DatosMetodoPago['estado']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnmodificarMetodoPago" id="btnmodificarMetodoPago" value="Guardar cambios" />


</form>
</center>
