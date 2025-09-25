<?php
include('conexion.php');
header("Content-Type: text/html;charset=utf-8");


if(isset($_POST["do_procesar"])){
	$do_procesar = $_POST["do_procesar"];
}
if(isset($_GET["do_procesar"])){
	$do_procesar = $_GET["do_procesar"];
}

?>

<!doctype html>
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<title>Informe de DO Parciales</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/estilos.css">	
<script src="js/bootstrap-select.min.js"></script>
<script src="js/metodos.js"></script>	
</head>

<body>
	<h4 align="center"><a href="index.php">Regresar</a></h4>
	<h1 align="center">INFORME DE Do PARCIALES POR %</h1>

	<br><br>
	
	<table class="table table-hover">
	
 	<thead style="font-size: 11px">
    <tr>
      <th>DO</th>
      <th>NO FACTURA</th>
      <th>NO CONTENEDOR</th>
      <th>REFERENCIA</th>
      <th>DESCRIPCION</th>
      <!--<th>PESO</th>-->
 	  <th>UNIDADES</th>
      <th>BULTOS</th>
	  <th>VALOR UNITARIO</th>
	  <th>PESO BRUTO</th>
	  <th>PESO NETO</th>	
      <th>%</th>
	  <th bgcolor="#C9EC49">PARCIAL #</th>	
	  <!--<th bgcolor="#C9EC49">PARCIAL PESO</th>-->
 	  <th bgcolor="#C9EC49">PARCIAL UNIDADES</th>
      <th bgcolor="#C9EC49">PARCIAL BULTOS</th>	
	  <th bgcolor="#C9EC49">PARCIAL FOB</th>
	  <th bgcolor="#C9EC49">PESO BRUTO PARCIAL</th>
	  <th bgcolor="#C9EC49">PESO NETO PARCIAL</th>	
	  <!--<th>SALDO PESO</th>	-->
      <th>SALDO UNIDADES</th>
      <th>SALDO BULTOS</th>
      <!--<th>TOTAL FOB</th>-->
      <th>SALDO PESO BRUTO</th>
      <th>SALDO PESO NETO</th>
      <th bgcolor="#C9EC49">FLETE</th>
	  <th bgcolor="#C9EC49">PARCIAL FLETE</th>
	  <th bgcolor="#C9EC49">SALDO FLETE</th>
	  <th>SALDO FOB</th>	
      <th>TOTAL FOB</th>
      <th>LEVANTE</th>
      <th>&nbsp;</th>
    </tr>
	</thead>	
	<tbody style="font-size: 10px"> 
 
<?php 

$sql = "SELECT distinct T4.PESO_BRUTO AS CANTIDAD, T4.BASE_ARANCEL as BASE_ARANCEL, T4.TOTAL_IVA as TOTAL_IVA , T4.TOTAL_ARANCEL as TOTAL_ARANCEL, T4.NUMERO_ACEPTACION as NUMERO_ACEPTACION,  T1.NUMERO_DO as NUMERO_DO, T3.NOMBRE_IMPORTADOR as NOMBRE_IMPORTADOR, T2.DESCRIPCION as DESCRIPCION, T2.USUARIO_CREACION as USUARIO_CREACION, T2.NUMERO_PEDIDO as NUMERO_PEDIDO, T2.TOTAL_FOB as TOTAL_FOB, T1.FECHA_ACEPTACION as FECHA_ACEPTACION, T1.FECHA_PAGO as FECHA_PAGO, T4.FECHA_LEVANTE as FECHA_LEVANTE, T1.FECHA_DOCS_OK as FECHA_DOCS_OK, T1.FECHA_DOCS_TRANSPORTADOR as FECHA_DOCS_TRANSPORTADOR, T1.FECHA_ENVIADO_FACTURAR as FECHA_ENVIADO_FACTURAR, T5.NOMBRE_TIPO_DECLARACION as NOMBRE_TIPO_DECLARACION, T1.FECHA_MANIFIESTO as FECHA_MANIFIESTO, T6.NOMBRE_PERSONA  AS FUNCIONARIO_DIGITADOR, T7.CODIGO_MEDIO_TRANS AS CODIGO_MEDIO_TRANS, T8.NOMBRE_MEDIO_TRANS AS NOMBRE_MEDIO_TRANS, T1.CODIGO_DEPOSITO as CODIGO_DEPOSITO, T3.CODIGO_ACT_ECONOMICA, T9.NOMBRE_ACT_ECONOMICA  AS ACT_ECO, T1.CODIGO_LUGAR_INGRESO AS SUCURSAL, T7.NUMERO_BULTOS, T7.FLETE,T10.NUMERO_FACTURA,T11.REFERENCIA,T11.PESO_NETO,T11.CANTIDAD,T11.NOMBRE_COMERCIAL,T11.PESO_NETO,T11.BULTOS,T11.VALOR_UNITARIO_DTO,T11.TOTAL_ITEM,T11.PESO_BRUTO,T11.PESO_NETO
FROM IMPORTACIONES T1
INNER JOIN ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
INNER JOIN IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
INNER JOIN FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO
INNER JOIN TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
INNER JOIN EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA  = T6.ID_EMPLEADO
INNER JOIN DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
INNER JOIN MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
INNER JOIN ACTIVIDADES_ECONOMICAS T9 ON  T3.CODIGO_ACT_ECONOMICA = T9.CODIGO_ACT_ECONOMICA
INNER JOIN CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO
INNER JOIN DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA
WHERE T1.NUMERO_DO  = '".$do_procesar."' group by referencia   "; //order by referencia
	  

if ($resultado = $mysqli->query($sql)) 
{
	while ($fila = $resultado->fetch_array()) 
	{
		$SUMA_TOTAL = $SUMA_TOTAL + $fila['TOTAL_ITEM'];
	}
}
	  
if ($resultado = $mysqli->query($sql)) 
{  
	while ($fila = $resultado->fetch_array()) 
	{

		
		$sql_cont = "SELECT distinct NUMERO_ID_CONTENEDOR,T1.FECHA_CREACION,T3.NUMERO_PEDIDO,NUMERO_COMODATO FROM UNIDADES_CARGA T1
		INNER JOIN DOCUMENTOS_TRASPORTE T2 ON T1.NUMERO_DO = T2.NUMERO_DO
		INNER JOIN ESTADOS_DO T3 ON T1.NUMERO_DO = T3.NUMERO_DO
		INNER JOIN EMPLEADOS T4 ON T3.ID_EMPLEADO_DIGITA  = T4.ID_EMPLEADO
		WHERE T1.NUMERO_DO = '".$fila["NUMERO_DO"]."' ";
		//echo $sql_cont;
		if ($resultado_cont = $mysqli->query($sql_cont)) 
		{  
			while ($fila_cont = $resultado_cont->fetch_array()) 
			{
			$NUMERO_CONTENEDOR = $fila_cont["NUMERO_ID_CONTENEDOR"];	
			/*	
			$NUMERO_CONTENEDOR = $NUMERO_CONTENEDOR." - ".$fila_cont["NUMERO_ID_CONTENEDOR"];
			$FECHA_CREACION = $fila_cont["FECHA_CREACION"];
			$NUMERO_PEDIDO = $fila_cont["NUMERO_PEDIDO"];
			$NUMERO_COMODATO = $NUMERO_COMODATO." - ".$fila_cont["NUMERO_COMODATO"];
			*/	
			}
		}
		$ii=$ii+1;
		$fecha_levante[] = $fila["FECHA_LEVANTE"];
	  
?>	  
	   
    <tr>
      <td><?php echo $fila["NUMERO_DO"]; $NUMERO_DO[]=$fila["NUMERO_DO"];  ?></td>
      <td><?php echo $fila["NUMERO_FACTURA"]; $NUMERO_FACTURA[] = $fila["NUMERO_FACTURA"];  ?></td>
      <td><?php echo $NUMERO_CONTENEDOR; $NUMERO_CONTENEDOR_[] = $NUMERO_CONTENEDOR; ?></td>
      <td><?php echo $fila["REFERENCIA"]; $REFERENCIA[] = $fila["REFERENCIA"];; ?></td>
      <td><?php echo $fila["NOMBRE_COMERCIAL"]; ?></td>
	  <!--<td><?php echo $fila["PESO_NETO"]; ?></td>-->
      <td><?php echo number_format($fila["CANTIDAD"],0); ?></td>
      <td><?php echo $fila["BULTOS"]; ?></td>
	  <td><?php echo number_format($fila["VALOR_UNITARIO_DTO"],2); ?></td>
	  <td><?php echo number_format($fila["PESO_BRUTO"],2); ?></td>
	  <td><?php echo number_format($fila["PESO_NETO"],2); ?></td>	
      <td>
		  <?php
		    $bd_local = "zonasegura";
		    $mysqli_local = new mysqli("190.26.12.113:9961", "zonasegura", "ZonaSegura2013", $bd_local);	
			if ($mysqli_local->connect_errno) {
			    echo "Fallo al conectar a MySQL: (" . $mysqli_local->connect_errno . ") " . $mysqli_local->connect_error;
			    exit();
			}
		    $porcentaje_local ="";
			$consulta_local = "SELECT * FROM porcentajes where do = '".$do_procesar."' and parcial=1 ";
			//echo $consulta_local;
			if ($resultado_local = $mysqli_local->query($consulta_local)) 
			{
				while ($fila_local = $resultado_local->fetch_array()) 
				{
					//echo  $fila_local['porcentaje'];
					$porcentaje_local = $fila_local['porcentaje'];
					$parcial_no = $fila_local['parcial'];
				}
				$resultado_local->close();
			}
			$mysqli_local->close();
		    echo $porcentaje_local;
		  
		  if($porcentaje_local == ""){
			  
		  echo "<a data-toggle='modal' data-target='#creaeditPorcentaje' data-do='" .$fila["NUMERO_DO"] ."' data-factura='" .$fila["NUMERO_FACTURA"] ."' data-contenedor='" .$NUMERO_CONTENEDOR ."' data-referencia='" .$fila["REFERENCIA"] ."' class='btn btn-success btn-sm'>%</a> ";	
		  }
		  ?>	  
		
		  <!--<a class="btn btn-success btn-sm" data-toggle="modal" data-target="#nuevoPorcentaje">%</a><br><br>-->
	  </td>
	  <td  bgcolor="#C9EC49"><?php echo $parcial_no; ?></td>	
	  <!--<td  bgcolor="#C9EC49">
		<?php 
			if($porcentaje_local){
				echo ($fila["PESO_NETO"]*($porcentaje_local/100));
			}
		?>	
	  </td>-->
      <td  bgcolor="#C9EC49">
		<?php 
			if($porcentaje_local){
				echo number_format(($fila["CANTIDAD"]*($porcentaje_local/100)),0);
				$CANTIDAD[]=$fila["CANTIDAD"];
				
				$PARCIAL_UNIDADES_ANT[]= (($fila["CANTIDAD"]*($porcentaje_local/100)));
				
				
				$suma_unidades = $suma_unidades + (($fila["CANTIDAD"]*($porcentaje_local/100)));
				//echo"<br>";
				//echo $fila["CANTIDAD"]."*(".$porcentaje_local."/100)";
			}
		?>	
		</td>
      <td  bgcolor="#C9EC49">
		<?php 
			if($porcentaje_local){
				echo number_format(($fila["BULTOS"]*($porcentaje_local/100)),0);
				
				$BULTOS[]=$fila["BULTOS"];
				
				$PARCIAL_BULTOS_ANT[] = (($fila["BULTOS"]*($porcentaje_local/100)));
				
				$suma_bultos = $suma_bultos + (($fila["BULTOS"]*($porcentaje_local/100)));
			}
		?>
		
		</td>
		<td bgcolor="#C9EC49"><?php 
									 echo number_format(round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"],2);   //parcial fob  
			                         $VALOR_UNITARIO_DTO[]=$fila["VALOR_UNITARIO_DTO"];
									 $PARCIAL_FOB_ANT[] = (($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"]);
		
									$suma_fob = $suma_fob + (round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"]);
								?></td>
		<td bgcolor="#C9EC49"><?php 
			if($porcentaje_local){
				//echo number_format(($fila["PESO_BRUTO"]*($porcentaje_local/100)),2);
				
				echo number_format(((($fila["PESO_BRUTO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)),2);
				
				$PESO_BRUTO[]=$fila["PESO_BRUTO"];
				$PARCIAL_PESO_BRUTO_ANT[] = (((($fila["PESO_BRUTO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)));
				
				$suma_bruto_parcial = $suma_bruto_parcial + (((($fila["PESO_BRUTO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)));
				
			}
		?></td>
	  <td bgcolor="#C9EC49"><?php 
			if($porcentaje_local){
				echo number_format(((($fila["PESO_NETO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)),2);
				$PESO_NETO[]=$fila["PESO_NETO"];
				$PARCIAL_PESO_NETO_ANT[] = (((($fila["PESO_NETO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)));
				
				$suma_neto_parcial = $suma_neto_parcial + (((($fila["PESO_NETO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100)));
			}
		?></td>
	  <!--<td><?php 
			if($porcentaje_local){
				echo $fila["PESO_NETO"] - ($fila["PESO_NETO"]*($porcentaje_local/100));
			}
		?>
	  </td>-->	
      <td>
		<?php 
			if($porcentaje_local){
				echo round($fila["CANTIDAD"] - ($fila["CANTIDAD"]*($porcentaje_local/100)));
				$saldo_unidades[] = ($fila["CANTIDAD"] - ($fila["CANTIDAD"]*($porcentaje_local/100)));
			}
		?>	
	  </td>
      <td>
  		<?php 
			if($porcentaje_local){
				echo number_format($fila["BULTOS"] - ($fila["BULTOS"]*($porcentaje_local/100)),0);
				$saldo_bultos[]=($fila["BULTOS"] - ($fila["BULTOS"]*($porcentaje_local/100)));
			}
		?>	
	  </td>
	  	
      <!--<td><?php echo $fila["TOTAL_FOB"]; ?></td>-->
      <td><?php 
			if($porcentaje_local){
				echo number_format($fila["PESO_BRUTO"] - (((($fila["PESO_BRUTO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100))),2);
				$saldo_peso_bruto[] = ($fila["PESO_BRUTO"] - (((($fila["PESO_BRUTO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100))));
			}
		?></td>
      <td><?php 
			if($porcentaje_local){
				echo number_format($fila["PESO_NETO"] - (((($fila["PESO_NETO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100))),2);
				$saldo_peso_neto[] = ($fila["PESO_NETO"] - (((($fila["PESO_NETO"] / $fila["CANTIDAD"])))*round($fila["CANTIDAD"]*($porcentaje_local/100))));
			}
		?></td>
      <td bgcolor="#C9EC49"><?php //echo $fila["FLETE"]; 
								  $FLETE_TOTAL=$fila["FLETE"] ?></td>
      <td bgcolor="#C9EC49"><?php 
		  
			echo number_format(((round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"]),2) ; //flete parcial
			$FLETE[] =	$fila["FLETE"];
			$TOTAL_FOB[] = $fila["TOTAL_FOB"];
		
			$saldo_flete_acumulado = $saldo_flete_acumulado + (((round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"])); 	
			
			//$PARCIAL_FLETE_ANT[] = (((round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"]));
		
			
		
		  ?></td> 
	  <td bgcolor="#C9EC49"><?php //echo number_format($fila["FLETE"]-((($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"]),2) ; //flete parcial
		                           
		                          //$saldo_flete_acumulado_total = $saldo_flete_acumulado_total + ($fila["FLETE"]-((($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"]));	
								  	
								  //$saldo_flete[] = ($fila["FLETE"]-((($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"])*$fila["FLETE"]/$fila["TOTAL_FOB"]));	
		
		
		 ?></td>
	  <td><?php echo $fila["TOTAL_ITEM"]-(round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"]); 
					 $TOTAL_ITEM[]=$fila["TOTAL_ITEM"];
					 $saldo_fob[] = $fila["TOTAL_ITEM"]-(round($fila["CANTIDAD"]*($porcentaje_local/100))*$fila["VALOR_UNITARIO_DTO"]);
		  ?></td>	
	  <td><?php echo $fila["TOTAL_ITEM"]; ?></td>
      <td><?php echo substr($fila["FECHA_LEVANTE"],0,11); ?></td>
      <td><a href="eliminar.php?do_procesar=<?php echo $fila["NUMERO_DO"] ?>&parcial=<?php echo $parcial_no; ?>"><span class="btn btn-danger btn-sm">X</span></a></td>
    </tr>
    
	  
<?php 
	}
}
?>	 
  <tr>
    <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <!--<td>&nbsp;</td>-->
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <!--<td>&nbsp;</td>-->
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><?php echo number_format($suma_unidades,0); ?>&nbsp;</td>
      <td><?php echo number_format($suma_bultos,0); ?>&nbsp;</td>
      <td><?php echo number_format($suma_fob,2); ?>&nbsp;</td>
      <td><?php echo number_format($suma_bruto_parcial,2);?>&nbsp;</td>
      <!--<td>&nbsp;</td>-->
      <td><?php echo number_format($suma_neto_parcial,2); ?>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><?php echo $FLETE_TOTAL ?></td>
      <!--<td>&nbsp;</td>-->
      <td><?php echo round($saldo_flete_acumulado,2); $PARCIAL_FLETE_ANT[] = $saldo_flete_acumulado; ?></td>
	  <td><?php echo round($FLETE_TOTAL - $saldo_flete_acumulado,2); $saldo_flete_ant = ($FLETE_TOTAL - $saldo_flete_acumulado); ?></td>
	  <td>&nbsp;</td>
	  <td><?php echo $SUMA_TOTAL ?></td>
	  <td>&nbsp;</td>
    </tr>		
  </tbody>
</table>

<?php

if($fecha_levante <> ""){
?>
<table class="table table-hover">
  <thead style="font-size: 11px">	
  <tr>
    <th>PARCIAL #</th>
    <th>SALDO UNIDADES</th>
    <th>SALDO BULTOS</th>
    <th>SALDO PESO BRUTO</th>
    <th>SALDO PESO NETO</th>
    <th>SALDO FLETE</th>
    <th>SALDOP FOB</th>
    <th>%</th>
    <th bgcolor="#C9EC49">PARCIAL UNIDADES</th>
    <th bgcolor="#C9EC49">PARCIAL BULTOS</th>
    <th bgcolor="#C9EC49">PARCIAL FOB</th>
    <th bgcolor="#C9EC49">PESO BRUTO PARCIAL</th>
    <th bgcolor="#C9EC49">PESO NETO PARCIAL</th>
    <th bgcolor="#C9EC49">PARCIAL FLETE</th>
    <th>SALDO UNIDADES</th>
    <th>SALDO BULTOS</th>
    <th>SALDO FOB</th>
    <th>SALDO PESO BRUTO</th>
    <th>SALDO PESO NETO</th>
    <th>SALDO FLETE</th>
    <th>&nbsp;</th>
  </tr>
	</thead>	  
	<?php
	
	
	
			$bd_local = "zonasegura";
      $mysqli_local = new mysqli("190.26.12.113:9961", "zonasegura", "ZonaSegura2013", $bd_local);		
			if ($mysqli_local->connect_errno) {
			    echo "Fallo al conectar a MySQL: (" . $mysqli_local->connect_errno . ") " . $mysqli_local->connect_error;
			    exit();
			}
		    $consulta_local = "SELECT max(parcial) as maxparcial FROM porcentajes where do = '".$do_procesar."'";
			//echo $consulta_local;
			if ($resultado_local = $mysqli_local->query($consulta_local)) 
			{
				while ($fila_local = $resultado_local->fetch_array()) 
				{
					//echo  $fila_local['porcentaje'];
					$maxparcial = $fila_local['maxparcial'];
				}
				$resultado_local->close();
			}
			$mysqli_local->close();
	
$parcial_no=$parcial_no+1;
	
	
		
		
for($parcial_no;$parcial_no<=$maxparcial+1;$parcial_no++){	
	
	
	
	 for($iii=0; $iii< $ii; $iii++){ ?>
  <tbody style="font-size: 10px"> 	
  <tr>
    <td><?php echo $parcial_no; ?></td>
    <td><?php echo round($saldo_unidades[$iii]);  ?></td>
    <td><?php echo round($saldo_bultos[$iii]); ?></td>
    <td><?php echo round(round($saldo_peso_bruto[$iii]),2); ?></td>
    <td><?php echo round(round($saldo_peso_neto[$iii]),2); ?></td>
    <td>&nbsp;</td>
    <td><?php echo round($saldo_fob[$iii],2); ?></td>
    <td><?php
		    $bd_local = "zonasegura";
				$mysqli_local = new mysqli("190.26.12.113:9961", "zonasegura", "ZonaSegura2013", $bd_local);		
			if ($mysqli_local->connect_errno) {
			    echo "Fallo al conectar a MySQL: (" . $mysqli_local->connect_errno . ") " . $mysqli_local->connect_error;
			    exit();
			}
		    $porcentaje_local ="";
			$consulta_local = "SELECT * FROM porcentajes where do = '".$do_procesar."' and parcial=$parcial_no ";
			//echo $consulta_local;
			if ($resultado_local = $mysqli_local->query($consulta_local)) 
			{
				while ($fila_local = $resultado_local->fetch_array()) 
				{
					//echo  $fila_local['porcentaje'];
					$porcentaje_local = $fila_local['porcentaje'];
					$parcial_no = $fila_local['parcial'];
				}
				$resultado_local->close();
			}
			$mysqli_local->close();
		    echo $porcentaje_local;
		  
		  if($porcentaje_local == ""){
		  echo "<a data-toggle='modal' data-target='#creaeditPorcentaje' data-do='" .$NUMERO_DO[$iii] ."' data-factura='" .$NUMERO_FACTURA[$iii] ."' data-contenedor='" .$NUMERO_CONTENEDOR_[$iii] ."' data-referencia='" .$REFERENCIA[$iii] ."' class='btn btn-success btn-sm'>%</a> ";	
		  }
		  ?></td>
    <td>
		<?php 
			/*if($porcentaje_local){
				echo number_format(($saldo_unidades[$iii]*($porcentaje_local/100)),0);
				//echo"<br>";
				//echo $fila["CANTIDAD"]."*(".$porcentaje_local."/100)";
			}*/
		?>  
      <?php 
			if($porcentaje_local){
				echo number_format(($CANTIDAD[$iii]*($porcentaje_local/100)),0);
				//echo"<br>";
				//echo $fila["CANTIDAD"]."*(".$porcentaje_local."/100)";
			}
		?></td>
    <td><?php 
			/*						
			if($porcentaje_local){
				echo number_format(($saldo_bultos[$iii]*($porcentaje_local/100)),0);
			}*/
		?>
      <?php 
			if($porcentaje_local){
				echo number_format(($BULTOS[$iii]*($porcentaje_local/100)),0);
			}
		?></td>
    <td><?php 
			/*					
			  if($porcentaje_local){
			  echo number_format(round($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii],2) //parcial fob  
			  }
		    */
		?>
	  <?php 
			if($porcentaje_local){						
			echo number_format(round($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii],2);   //parcial fob  
			}
		      
		?></td>
    <td><?php 
			/*if($porcentaje_local){
				//echo number_format(($fila["PESO_BRUTO"]*($porcentaje_local/100)),2);
				
				echo number_format(((($saldo_peso_bruto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100)),2);
				
			}*/
		?>
      <?php 
			if($porcentaje_local){
				//echo number_format(($fila["PESO_BRUTO"]*($porcentaje_local/100)),2);
				
				echo number_format(((($PESO_BRUTO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)),2);
				
				
				
			}
		?></td>
    <td><?php 
			/*						
			if($porcentaje_local){
				echo number_format(((($saldo_peso_neto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100)),2);
			}*/
		?>
      <?php 
			if($porcentaje_local){
				echo number_format(((($PESO_NETO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)),2);
			}
		?></td>
    <td><?php 
		  /**
			echo number_format(((round($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii]),2) ; //flete parcial
		*/
		  ?>
		
      <?php 		
			if($porcentaje_local){								
		         echo number_format(((round($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii]),2);
				 $saldo_flete_acumulado =  $saldo_flete_acumulado + (((round($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii]));
				
								/*
								echo "<br>".$CANTIDAD[$iii]."<br>";
								echo $porcentaje_local."<br>";	
								echo $VALOR_UNITARIO_DTO[$iii]."<br>";
								echo $FLETE[$iii]."<br>";	
								echo $TOTAL_FOB[$iii]."<br>";		
								*/
			//$FLETE[] =	$fila["FLETE"];
			//$TOTAL_FOB[] = $fila["TOTAL_FOB"];
			}
		  ?></td>
    <td><?php 
			/*if($porcentaje_local){
				echo round($saldo_unidades[$iii] - ($saldo_unidades[$iii]*($porcentaje_local/100)));
				$saldo_unidades_iii[] = ($saldo_unidades[$iii] - ($saldo_unidades[$iii]*($porcentaje_local/100)));
				
			}*/
		?>
      <?php 
			if($porcentaje_local){
				//echo $PARCIAL_UNIDADES_ANT[$iii]."<br><br>";
				//echo round($saldo_unidades[$iii])-round(($CANTIDAD[$iii]*($porcentaje_local/100)))."<br><br>";
				
				echo round(($CANTIDAD[$iii] - ($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_UNIDADES_ANT[$iii]);
				$saldo_unidades_iii[] = ($CANTIDAD[$iii] - ($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_UNIDADES_ANT[$iii];
				$PARCIAL_UNIDADES_ANT_iii[]= (($CANTIDAD[$iii]*($porcentaje_local/100)))+$PARCIAL_UNIDADES_ANT[$iii];
			}
		?></td>
    <td><?php 
			/*if($porcentaje_local){
				echo number_format($saldo_bultos[$iii] - ($saldo_bultos[$iii]*($porcentaje_local/100)),0);
				$saldo_bultos_iii[]=($saldo_bultos[$iii] - ($saldo_bultos[$iii]*($porcentaje_local/100)));
			}*/
		?>
      <?php 
			if($porcentaje_local){
				//echo $BULTOS[$iii]." - ",($BULTOS[$iii]*($porcentaje_local/100))." - ".$PARCIAL_BULTOS_ANT[$iii]."<br>";
				echo round(($BULTOS[$iii] - ($BULTOS[$iii]*($porcentaje_local/100)))-$PARCIAL_BULTOS_ANT[$iii],0);
				$saldo_bultos_iii[]=($BULTOS[$iii] - ($BULTOS[$iii]*($porcentaje_local/100)))-$PARCIAL_BULTOS_ANT[$iii];
				$PARCIAL_BULTOS_ANT_iii[]=(($BULTOS[$iii]*($porcentaje_local/100)))+$PARCIAL_BULTOS_ANT[$iii];
			}
		?></td>
    <td><?php 
		/*
	    if($porcentaje_local){
					echo $saldo_fob[$iii]-(round($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii]); 
					 $saldo_fob_iii[] = $saldo_fob[$iii]-(round($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii]);
		}*/
		  ?>
      <?php 
					 if($porcentaje_local){
					 echo round($TOTAL_ITEM[$iii]-(($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])-$PARCIAL_FOB_ANT[$iii]); 
					 $saldo_fob_iii[] = ($TOTAL_ITEM[$iii]-(($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])-$PARCIAL_FOB_ANT[$iii]);
					 $PARCIAL_FOB_ANT_iii[]=(($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])+$PARCIAL_FOB_ANT[$iii]; 	 
					 }
		  ?></td>
    <td><?php 
			/*if($porcentaje_local){
				echo number_format($saldo_peso_bruto[$iii] - (((($saldo_peso_bruto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100))),2);
				$saldo_peso_bruto_iii[] = ($saldo_peso_bruto[$iii] - (((($saldo_peso_bruto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100))));
			}*/
		?>
      <?php 
			if($porcentaje_local){
				echo number_format(round($PESO_BRUTO[$iii] - (((($PESO_BRUTO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_PESO_BRUTO_ANT[$iii]),2);
				$saldo_peso_bruto_iii[] = $PESO_BRUTO[$iii] - (((($PESO_BRUTO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_PESO_BRUTO_ANT[$iii];
				$PARCIAL_PESO_BRUTO_ANT_iii[] = (((($PESO_BRUTO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100))) + $PARCIAL_PESO_BRUTO_ANT[$iii];
			}
		?></td>
    <td><?php /*
			if($porcentaje_local){
				echo number_format($saldo_peso_neto[$iii] - (((($saldo_peso_neto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100))),2);
				$saldo_peso_neto_iii[] = ($saldo_peso_neto[$iii] - (((($saldo_peso_neto[$iii] / $saldo_unidades[$iii])))*round($saldo_unidades[$iii]*($porcentaje_local/100))));
			}*/
		?> <?php 
			if($porcentaje_local){
				echo number_format(round($PESO_NETO[$iii] - (((($PESO_NETO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_PESO_NETO_ANT[$iii]),2);
				$saldo_peso_neto_iii[] = $PESO_NETO[$iii] - (((($PESO_NETO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)))-$PARCIAL_PESO_NETO_ANT[$iii];
				$PARCIAL_PESO_NETO_ANT_iii[] = (((($PESO_NETO[$iii] / $CANTIDAD[$iii])))*round($CANTIDAD[$iii]*($porcentaje_local/100)))+$PARCIAL_PESO_NETO_ANT[$iii];
			}
		?></td>
    <td><?php /*if($porcentaje_local){
				echo number_format($saldo_flete[$iii]-((($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$saldo_flete[$iii]/$saldo_fob[$iii]),2) ; //flete parcial
								  $saldo_flete_iii[] = ($saldo_flete[$iii]-((($saldo_unidades[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$saldo_flete[$iii]/$saldo_fob[$iii]));	
			  }*/
		 ?>
      <?php /*if($porcentaje_local){
			 					  	
								  echo number_format($FLETE[$iii]-((($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii])-$PARCIAL_FLETE_ANT[$iii],2) ; //flete parcial
								  $saldo_flete_iii[] = $FLETE[$iii]-((($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii])-$PARCIAL_FLETE_ANT[$iii];	
			 					  $PARCIAL_FLETE_ANT_iii[] = $FLETE[$iii]-((($CANTIDAD[$iii]*($porcentaje_local/100))*$VALOR_UNITARIO_DTO[$iii])*$FLETE[$iii]/$TOTAL_FOB[$iii]);
		 	}*/
		 ?></td>
    <td><a href="eliminar.php?eliminar_parcial=si&do_procesar=<?php echo $do_procesar ?>&parcial=<?php echo $parcial_no; ?>"><span class="btn btn-danger btn-sm">X</span></a></td>
  </tr>
  	  
	<?php } 
			
	//if(isset($saldo_unidades_iii)){
		$saldo_unidades =$saldo_unidades_iii;
		$saldo_unidades_iii="";
		$saldo_bultos = $saldo_bultos_iii;
		$saldo_bultos_iii="";
		$saldo_fob = $saldo_fob_iii;
		$saldo_fob_iii="";
		$saldo_peso_bruto = $saldo_peso_bruto_iii;
		$saldo_peso_bruto_iii="";
		$saldo_peso_neto=$saldo_peso_neto_iii;
		$saldo_peso_neto_iii="";
		$saldo_flete=$saldo_flete_iii;
		$saldo_flete_iii="";
		
		$PARCIAL_UNIDADES_ANT=$PARCIAL_UNIDADES_ANT_iii;
		$PARCIAL_UNIDADES_ANT_iii="";
		$PARCIAL_BULTOS_ANT=$PARCIAL_BULTOS_ANT_iii;
		$PARCIAL_BULTOS_ANT_iii="";
		$PARCIAL_FOB_ANT=$PARCIAL_FOB_ANT_iii;
		$PARCIAL_FOB_ANT_iii="";
		$PARCIAL_PESO_BRUTO_ANT=$PARCIAL_PESO_BRUTO_ANT_iii;
		$PARCIAL_PESO_BRUTO_ANT_iii="";
		$PARCIAL_PESO_NETO_ANT=$PARCIAL_PESO_NETO_ANT_iii;
		$PARCIAL_PESO_NETO_ANT_iii="";
		$PARCIAL_FLETE_ANT_iii=$PARCIAL_FLETE_ANT_iii;
		$PARCIAL_FLETE_ANT_iii="";
		
		
	//}
	
	?>
	<tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><?php echo round($saldo_flete_ant,2); ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><?php echo round($FLETE_TOTAL - $saldo_flete_acumulado,2); $saldo_flete_ant = ($FLETE_TOTAL - $saldo_flete_acumulado); ?></td>
    <td>&nbsp;</td>
  </tr>
<?php } ?>	
  </tbody> 
</table>

<?php
}
?>
	<form name="form1" action="insertar.php" method="post">
		<div class="modal" id="creaeditPorcentaje" tabindex="-1" role="dialog" aria-labellebdy="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4>Nuevo Porcentaje</h4>                       
                    </div>
                    <div class="modal-body">
                       <form action="insertar.php" method="GET">              		
                       		
							<div class="form-group">
                       			<label for="nombre">DO:</label>
                       			<input class="form-control" id="do" name="do" type="text" placeholder="do"></input>
                       		</div>
							<div class="form-group">
                       			<label for="nombre">FACTURA:</label>
                       			<input class="form-control" id="factura" name="factura" type="text" placeholder="factura"></input>
                       		</div>
							<div class="form-group">
                       			<label for="nombre">CONTENEDOR:</label>
                       			<input class="form-control" id="contenedor" name="contenedor" type="text" placeholder="contenedor"></input>
                       		</div>
							<div class="form-group">
                       			<label for="nombre">REFERENCIA:</label>
                       			<input class="form-control" id="referencia" name="referencia" type="text" placeholder="referencia"></input>
                       		</div>
							<div class="form-group">
                       			<label for="nombre">Porcentaje:</label>
                       			<input class="form-control" id="porcentaje" name="porcentaje" type="text" placeholder="porcentaje"></input>
                       		</div>
                       		<input type="submit" class="btn btn-success" value="Salvar Porcentaje" name="salvarporcentaje">
                       </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div> 	
	</form>
	
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>		

<script>			 
		  $('#creaeditPorcentaje').on('show.bs.modal', function (event) {
		  var button = $(event.relatedTarget) // Button that triggered the modal
		  var recipient0 = button.data('do')
		  var recipient1 = button.data('factura')
		  var recipient2 = button.data('contenedor')
		  var recipient3 = button.data('referencia')
		   // Extract info from data-* attributes
		  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
		  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
		 
		  var modal = $(this)		 
		  modal.find('.modal-body #do').val(recipient0)
		  modal.find('.modal-body #factura').val(recipient1)
		  modal.find('.modal-body #contenedor').val(recipient2)
		  modal.find('.modal-body #referencia').val(recipient3)	  
		});
		
	</script>

</body>
</html>