<?php
if(isset($_GET['DO'])){
	header("Content-Type: application/xls");    
	header("Content-Disposition: attachment; filename=documento_exportado_" . date('Y:m:d:m:s').".xls");
	header("Pragma: no-cache"); 
	header("Expires: 0");


include ('operaciones.php');
	$html='';

	$html .=  '<table>'; 
			 $html .=  pedidos_nacionalizados($_GET['DO'],$_GET['ano'],$_GET['mes'],$_GET['importador'],true);	
	$html .= '</table>';

		echo $html;
}	
?>