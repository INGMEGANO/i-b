

  


<form action="" method="post">
Filtrar DO: <input type="text" name="DO">
Filtrar por año <input type="text" name="ano">
Filtrar por mes <input type="text" name="mes">
Filtrar por importador <input type="text" name="importador">

<input type="submit">
</form>
<?php 

include ('header.php');
include ('operaciones.php');



if(isset($_POST['DO']) or isset($_POST['ano']) or isset($_POST['mes'])){
		echo '<td>
        <a href="pedidos_nacionalizados_export.php?DO='.$_POST['DO'].'&ano='.$_POST['ano'].'&mes='.$_POST['mes'].'&importador='.$_POST['importador'].'" 
           class="btn btn-success btn-sm me-2">
           📂 Exportar
        </a>
      </td>';

		echo '<td>
				<a href="pedidos_nacionalizados_graficos3.php?DO='.$_POST['DO'].'&ano='.$_POST['ano'].'&mes='.$_POST['mes'].'&importador='.$_POST['importador'].'" 
				class="btn btn-primary btn-sm" 
				target="_blank">
				📊 Graficar
				</a>
			</td>';
			
	  echo '<table class="table table-striped table-condensed tblDetalle table-bordered">'; 

				 $html =  pedidos_nacionalizados($_POST['DO'],$_POST['ano'],$_POST['mes'],$_POST['importador']);
				 
				
				 echo $html;

				 //echo "total items = ". $total_items;
		echo '</table>';
}


?>
<script>
    /*
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".fecha-reembolso").forEach(function(input) {
        input.addEventListener("change", function() {
            let fechaLevante = new Date(this.dataset.fechaLevante); // viene del atributo data
            let fechaReembolso = new Date(this.value);              // lo que digita el usuario
            let diffTime = fechaReembolso - fechaLevante;
            let diffDays = diffTime / (1000 * 60 * 60 * 24); // diferencia en días

            // celda de cumplimiento (en la misma fila)
            let cumplimientoCell = this.closest("tr").querySelector(".cumplio-nac");

            if (!isNaN(diffDays)) {
                if (diffDays <= 6) {
                    cumplimientoCell.textContent = "SI CUMPLE ✅";
                    cumplimientoCell.style.color = "green";
                } else {
                    cumplimientoCell.textContent = "NO CUMPLE ❌";
                    cumplimientoCell.style.color = "red";
                }
            } else {
                cumplimientoCell.textContent = "";
                cumplimientoCell.style.color = "black";
            }
        });
    });
});
*/
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".fecha-reembolso").forEach(function(input) {
        input.addEventListener("change", function() {
            let fechaLevante = new Date(this.dataset.fechaLevante);
            let fechaReembolso = new Date(this.value);
            let diffTime = fechaReembolso - fechaLevante;
            let diffDays = diffTime / (1000 * 60 * 60 * 24);

            let cumplimientoCell = this.closest("tr").querySelector(".cumplio-nac");
            let cumple = "";

            if (!isNaN(diffDays)) {
                if (diffDays <= 6) {
                    cumplimientoCell.textContent = "SI CUMPLE ✅";
                    cumplimientoCell.style.color = "green";
                    cumple = "SI CUMPLE";
                } else {
                    cumplimientoCell.textContent = "NO CUMPLE ❌";
                    cumplimientoCell.style.color = "red";
                    cumple = "NO CUMPLE";
                }
            } else {
                cumplimientoCell.textContent = "";
                cumplimientoCell.style.color = "black";
            }

            // Guardar en BD reembolsos
            let numeroDO = this.closest("tr").dataset.id;

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&fecha=" + encodeURIComponent(this.value) +
                      "&cumple=" + encodeURIComponent(cumple)
            })
            .then(res => res.text())
            .then(res => console.log(res))
            .catch(err => console.error(err));
        });
    });

    // ==========================
    // FECHA MERCANCIA EN TRANSITO
    // ==========================
    document.querySelectorAll(".fecha-merca-transito").forEach(function(input) {
        input.addEventListener("change", function() {
            let numeroDO = this.closest("tr").dataset.id;

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&fecha_merca_transito=" + encodeURIComponent(this.value)
            })
            .then(res => res.text())
            .then(res => console.log("Guardado FECHA MERC MERCANCIA:", res))
            .catch(err => console.error(err));
        });
    });

    // ==========================
    // FECHA PRECOSTEO
    // ==========================
    document.querySelectorAll(".fecha-precosteo").forEach(function(input) {
        input.addEventListener("change", function() {
            let numeroDO = this.closest("tr").dataset.id;

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&fecha_precosteo=" + encodeURIComponent(this.value)
            })
            .then(res => res.text())
            .then(res => console.log("Guardado FECHA PRECOSTEO:", res))
            .catch(err => console.error(err));
        });
    });

    // ==========================
    // OBSERVACIONES
    // ==========================
    document.querySelectorAll(".observaciones").forEach(function(input) {
        input.addEventListener("change", function() {
            let numeroDO = this.closest("tr").dataset.id;

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&observaciones=" + encodeURIComponent(this.value)
            })
            .then(res => res.text())
            .then(res => console.log("Guardado OBSERVACIONES:", res))
            .catch(err => console.error(err));
        });
    });
});
</script>
