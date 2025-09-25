

  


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

    // ==========================
    // FUNCIONES REUTILIZABLES
    // ==========================
    function calcularCumplimientoReembolso(input) {
        let fechaLevante = new Date(input.dataset.fechaLevante);
        let fechaReembolso = new Date(input.value);
        let diffTime = fechaReembolso - fechaLevante;
        let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));

        //let cumplimientoCell = input.closest("tr").querySelector(".cumplio-nac");
        let cumplimientoCell = input.closest("tr").querySelector(".cumplio-reembolso");
        //let diasCell = input.closest("tr").querySelector(".dias-nac");
        let diasCell = input.closest("tr").querySelector(".dias-reembolso");
        
       
        let cumple = "";

        if (!isNaN(diffDays)) {
            diasCell.textContent = Math.round(diffDays);
            if (diffDays <= 2) {
                cumplimientoCell.textContent = "SI CUMPLE ✅";
                cumplimientoCell.style.color = "green";
                diasCell.style.color = "green";
                cumple = "SI CUMPLE";
            } else {
                cumplimientoCell.textContent = "NO CUMPLE ❌";
                cumplimientoCell.style.color = "red";
                diasCell.style.color = "red";
                cumple = "NO CUMPLE";
            }
        } else {
            diasCell.textContent = "";
            diasCell.style.color = "black";
            cumplimientoCell.textContent = "";
            cumplimientoCell.style.color = "black";
        }
    }

    function calcularCumplimientoMerca(input) {
        let fechaFinRecon = new Date(input.dataset.fechaFinRecon);
        let fechaMercaTransito = new Date(input.value);
        let diffTime = fechaMercaTransito - fechaFinRecon;
        let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));

        let cumplimientoCell = input.closest("tr").querySelector(".cumplio-merca-transito");
        let diasCell = input.closest("tr").querySelector(".dias-merca"); 
        let cumple = "";

        if (!isNaN(diffDays)) {
            diasCell.textContent = Math.round(diffDays);
            if (diffDays <= 2) {
                cumplimientoCell.textContent = "SI CUMPLE ✅";
                cumplimientoCell.style.color = "green";
                diasCell.style.color = "green";
                cumple = "SI CUMPLE";
            } else {
                cumplimientoCell.textContent = "NO CUMPLE ❌";
                cumplimientoCell.style.color = "red";
                diasCell.style.color = "red";
                cumple = "NO CUMPLE";
            }
        } else {
            diasCell.textContent = "";
            diasCell.style.color = "black";
            cumplimientoCell.textContent = "";
            cumplimientoCell.style.color = "black";
        }
    }


    function calcularCumplimientoPrecosteo(input) {
        let fechaAceptacion = new Date(input.dataset.fechaAceptacion);
        let fechaPrecosteo = new Date(input.value);
        let diffTime = fechaPrecosteo - fechaAceptacion;
        let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));

        let cumplimientoCell = input.closest("tr").querySelector(".cumplio-precosteo");
        let diasCell = input.closest("tr").querySelector(".dias-precosteo");  
        let cumple = "";

        if (!isNaN(diffDays)) {
            diasCell.textContent = Math.round(diffDays);
            if (diffDays <= 2) {
                cumplimientoCell.textContent = "SI CUMPLE ✅";
                cumplimientoCell.style.color = "green";
                diasCell.style.color = "green";
                cumple = "SI CUMPLE";
            } else {
                cumplimientoCell.textContent = "NO CUMPLE ❌";
                cumplimientoCell.style.color = "red";
                diasCell.style.color = "red";
                cumple = "NO CUMPLE";
            }
        } else {
            diasCell.textContent = "";
            diasCell.style.color = "black";
            cumplimientoCell.textContent = "";
            cumplimientoCell.style.color = "black";
        }
    }

    


    // ==========================
    // REEMBOLSO
    // ==========================
    document.querySelectorAll(".fecha-reembolso").forEach(function(input) {
        if (input.value) calcularCumplimientoReembolso(input); // 🔹 inicial

        input.addEventListener("change", function() {
            calcularCumplimientoReembolso(this);

            let numeroDO = this.closest("tr").dataset.id;
            let cumple = this.closest("tr").querySelector(".cumplio-reembolso").textContent.replace(" ✅","").replace(" ❌","");
            let dias = this.closest("tr").querySelector(".dias-reembolso").textContent.trim();

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&fecha=" + encodeURIComponent(this.value) +
                      "&cumplio_reembolso=" + encodeURIComponent(cumple) + 
                      "&dias_reembolso=" + encodeURIComponent(dias)
                       
            })
            .then(res => res.text())
            .then(res => console.log(res))
            .catch(err => console.error(err));
        });
    });

    // ==========================
    // MERCANCÍA EN TRÁNSITO
    // ==========================
    document.querySelectorAll(".fecha-merca-transito").forEach(function(input) {
        if (input.value) calcularCumplimientoMerca(input); // 🔹 inicial

        input.addEventListener("change", function() {
            calcularCumplimientoMerca(this);

            let numeroDO = this.closest("tr").dataset.id;
            let cumple = this.closest("tr").querySelector(".cumplio-merca-transito").textContent.replace(" ✅","").replace(" ❌","");
            let dias = this.closest("tr").querySelector(".dias-merca").textContent.trim();


            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                      "&fecha_merca_transito=" + encodeURIComponent(this.value) +
                      "&cumple_merca=" + encodeURIComponent(cumple) +
                      "&dias_merca=" + encodeURIComponent(dias)
                       
            })
            .then(res => res.text())
            .then(res => console.log("Guardado MERCA TRANSITO:", res))
            .catch(err => console.error(err));
        });
    });

    // ==========================
    // FECHA PRECOSTEO
    // ==========================
    /*document.querySelectorAll(".fecha-precosteo").forEach(function(input) {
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
    });*/

    document.querySelectorAll(".fecha-precosteo").forEach(function(input) {
        if (input.value) calcularCumplimientoPrecosteo(input);

        input.addEventListener("change", function() {
            calcularCumplimientoPrecosteo(this);

            let numeroDO = this.closest("tr").dataset.id;
            let cumple = this.closest("tr").querySelector(".cumplio-precosteo").textContent.replace(" ✅","").replace(" ❌","");
            let dias = this.closest("tr").querySelector(".dias-precosteo").textContent.trim();

            fetch("guardar_cumplimientos.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "numero_do=" + encodeURIComponent(numeroDO) +
                    "&fecha_precosteo=" + encodeURIComponent(this.value) +
                    "&cumple_precosteo=" + encodeURIComponent(cumple) +
                    "&dias_precosteo=" + encodeURIComponent(dias)
                    
            })
            .then(res => res.text())
            .then(res => console.log("Guardado PRECOSTEO:", res))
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
