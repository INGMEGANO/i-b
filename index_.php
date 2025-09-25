<?php
$bd_local = "zonasegura";
$mysqli_local = new mysqli("190.26.12.113:9961", "zonasegura", "ZonaSegura2013", $bd_local);	
if ($mysqli_local->connect_errno) {
	echo "Fallo al conectar a MySQL: (" . $mysqli_local->connect_errno . ") " . $mysqli_local->connect_error;
	exit();
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Listado de Do</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/estilos.css">	
<script src="js/bootstrap-select.min.js"></script>
<script src="js/metodos.js"></script>	

<script>
function envia(pag){  
  document.form1.action= pag;
  document.form1.submit();
} 

</script>
	
</head>

<body>
<h1 align="center">LISTADO DE Do PROCESADOS %</h1>
<form id="form1" name="form1" method="post" action="">
  <p>
    <label for="do_f">Procesar Do:</label>
    <input type="text" name="do_procesar" id="do_procesar">
    <input type="submit" name="procesar" id="procesar" value="Procesar" onclick="envia('do_procesar.php')">
  </p>
  <table class="table table-hover">
    <tbody>
      <tr>
        <th>DO</th>
        <th>FACTURA</th>
        <th>CONTENEDOR</th>
        <th>&nbsp;</th>
      </tr>
      <tr>
        <td><input type="text" name="do_f" id="do_f"></td>
        <td><input type="text" name="factura_f" id="factura_f"></td>
        <td><input type="text" name="contenedor_f" id="contenedor_f"></td>
        <td><input type="submit" name="submit" id="submit" value="Filtrar"></td>
      </tr>
    </tbody>
  </table>
  <p>&nbsp;</p>
</form>
<p>&nbsp;</p>
<table class="table table-hover">
  <tbody>
    <tr>
      <th>#</th>
      <th>DO</th>
	  <th>FACTURA</th>
	  <th>CONTENEDOR</th>	
      <th>% REALIZADO</th>
      <th>&nbsp;</th>
      <th>&nbsp;</th>
    </tr>
	  <?php
	  	$consulta_local = "SELECT do,factura,contenedor,sum(porcentaje) as porcentaje_realizado FROM porcentajes where do <> '' ";
		if($_POST['do_f'] <> ""){
			$consulta_local .= " and do = '".$_POST['do_f']."' ";	
		}
	  	if($_POST['factura_f'] <> ""){
			$consulta_local .= " and factura = '".$_POST['factura_f']."' ";	
		}
	  	if($_POST['contenedor_f'] <> ""){
			$consulta_local .= " and contenedor = '".$_POST['contenedor_f']."' ";	
		}
		$consulta_local .= "group by do  ";
			//echo $consulta_local;
			if ($resultado_local = $mysqli_local->query($consulta_local)) 
			{
				while ($fila_local = $resultado_local->fetch_array()) 
				{
				$conteo++;	
	  ?>
    <tr>
	  <td><?php echo  $conteo; ?></td>	
      <td><?php echo  $fila_local['do'] ?></td>
	  <td><?php echo  $fila_local['factura'] ?></td>
	  <td><?php echo  $fila_local['contenedor'] ?></td>	
      <td><?php echo  $fila_local['porcentaje_realizado'] ?></td>
      <td><a href="do_procesar.php?do_procesar=<?php echo $fila_local['do'] ?>">Editar</a></td>
      <td>&nbsp;</td>
    </tr>
	  <?php 
				}
				$resultado_local->close();
			}
	  		$mysqli_local->close();
	  ?>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<p>&nbsp;</p>
</body>
</html>