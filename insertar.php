<?php 

$bd = "aaglobal";

$mysqli = new mysqli("localhost", "root", "Tr@d1ng", $bd);	

if(isset($_POST['salvarporcentaje'])){

	$porcentaje = $_POST['porcentaje'];
	date_default_timezone_set('America/Bogota');
	$fecha = date('Y-m-d H:i:s');
	$do = $_POST['do'];
	$factura = $_POST['factura'];
	$contenedor = $_POST['contenedor'];
	$referencia = $_POST['referencia'];
	$usuario = 'prueba';

	$sql = "select max(parcial) as MAX_PARCIAL from porcentajes where do = '$do' ";
	if ($resultado = $mysqli->query($sql)) 
	{
		$fila_parcial = $resultado->fetch_array();
		$max_parcial  = $fila_parcial["MAX_PARCIAL"];
	}
	$max_parcial = $max_parcial+1;
	
	$sql = $mysqli->query("insert into porcentajes (parcial,do,factura,contenedor,referencia,porcentaje,fecha,usuario) values ($max_parcial,'$do','$factura','$contenedor','$referencia',$porcentaje,'$fecha', '$usuario')");
	echo "insert into porcentajes (parcial,do,factura,contenedor,referencia,porcentaje,fecha,usuario) values ($max_parcial,'$do','$factura','$contenedor','$referencia',$porcentaje,'$fecha', '$usuario')";			 	

}


?>




<?php if(isset($_POST['salvarporcentaje'])) { ?><META HTTP-EQUIV="Refresh" CONTENT="0; URL=do_procesar.php?do_procesar=<?php echo $do; ?>"><?php } ?>