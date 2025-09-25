<?php 

$bd = "aaglobal";

$mysqli = new mysqli("localhost", "root", "Tr@d1ng", $bd);	

if(isset($_GET['eliminar_parcial'])){
	$do_procesar = $_GET['do_procesar'];
	$parcial = $_GET['parcial'];
	
	$sql = $mysqli->query("delete from porcentajes where do = '".$do_procesar."' and parcial = '".$parcial."' ");
	echo "delete from porcentajes where do = '".$do_procesar."' and parcial = '".$parcial."' ";		
	
}

 if(isset($_GET['eliminar_parcial'])) { ?><META HTTP-EQUIV="Refresh" CONTENT="0; URL=do_procesar.php?do_procesar=<?php echo $do_procesar; ?>"><?php } 

?>