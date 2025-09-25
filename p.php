<?php
		    $mysqli_local = new mysqli("localhost", "root", "Tr@d1ng", $bd);	
			if ($mysqli_local->connect_errno) {
			    echo "Fallo al conectar a MySQL: (" . $mysqli_local->connect_errno . ") " . $mysqli_local->connect_error;
			    exit();
			}
			$consulta_local = "SELECT * FROM porcentajes where do = 'BAQI061' ";
			//echo $consulta_local;
			if ($resultado_local = $mysqli_local->query($consulta_local)) 
			{
				echo "entro";
				while ($fila_local = $resultado_local->fetch_array()) 
				{
					echo  $fila_local['porcentaje'];
				}
				$resultado_local->close();
			}
			$mysqli_local->close();
		  ?>