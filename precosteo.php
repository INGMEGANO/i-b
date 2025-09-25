
<form action="" method="post">
Filtrar DO: <input type="text" name="DO">

<input type="submit">
</form>
<?php 

include ('header.php');
include ('operaciones.php');


if(isset($_POST['DO'])){
		echo '<td><a href="precosteo_export.php?DO='.$_POST['DO'].'">EXPORTAR</a></td>';
		echo '<table class="table table-striped table-condensed tblDetalle table-bordered">'; 

				 $html =  precosteo($_POST['DO']);
				
				 echo $html;
		echo '</table>';
 }