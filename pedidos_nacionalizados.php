

  <?php
// Lista de festivos Colombia 2025 (ejemplo, puedes actualizar con librería/API)
$festivos = [
    "2025-01-01", "2025-03-24", "2025-04-17", "2025-04-18",
    "2025-05-01", "2025-05-26", "2025-06-16", "2025-06-23",
    "2025-07-20", "2025-08-07", "2025-08-18", "2025-10-13",
    "2025-11-03", "2025-11-17", "2025-12-08", "2025-12-25"
];

// Pasar array a JS
echo "<script>const festivos = " . json_encode($festivos) . ";</script>";
?>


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
    // FUNCIONES AUXILIARES
    // ==========================
    // dentro de DOMContentLoaded, arriba de todo
const FESTIVOS = [
  // "2025-04-09", "2025-05-01"  // <-- agrega acá los feriados que quieras (YYYY-MM-DD)
];

function isoDate(d) {
  // devuelve 'YYYY-MM-DD'
  const y = d.getFullYear();
  const m = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  return `${y}-${m}-${day}`;
}

function toMidnight(dateLike) {
  // acepta Date u string; devuelve Date en 00:00:00
  const d = new Date(dateLike);
  d.setHours(0,0,0,0);
  return d;
}

/**
 * contarDiasHabiles(a, b, holidays)
 * Devuelve el número de DÍAS HÁBILES entre las dos fechas:
 * - excluye la fecha inicial
 * - incluye la fecha final
 * - ignora sábados/domingos y los feriados provistos
 *
 * Ejemplo: 2025-04-08 -> 2025-04-10  => 2 (dias 9 y 10)
 */
function contarDiasHabiles(a, b, holidays = []) {
  let d1 = toMidnight(a);
  let d2 = toMidnight(b);

  // si son iguales no hay días "entre"
  if (d1.getTime() === d2.getTime()) return 0;

  // ordenar: start = menor, end = mayor
  let start = d1 < d2 ? new Date(d1) : new Date(d2);
  let end = d1 < d2 ? new Date(d2) : new Date(d1);

  // empezar desde el día siguiente al start (excluir start)
  start.setDate(start.getDate() + 1);

  let count = 0;
  for (let cur = new Date(start); cur <= end; cur.setDate(cur.getDate() + 1)) {
    const dow = cur.getDay();
    if (dow === 0 || dow === 6) continue; // domingo(0) o sábado(6)
    if (holidays && holidays.length && holidays.indexOf(isoDate(cur)) !== -1) continue;
    count++;
  }
  return count;
}




    // ==========================
    // FUNCIONES REUTILIZABLES
    // ==========================
    function calcularCumplimientoReembolso(input) {
        let fechaLevante = new Date(input.dataset.fechaLevante);
        let fechaReembolso = new Date(input.value);
        let diffTime = fechaReembolso - fechaLevante;
        //let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));
        let diffDays = contarDiasHabiles(fechaLevante, fechaReembolso);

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
        //let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));
        let diffDays = contarDiasHabiles(fechaFinRecon, fechaMercaTransito);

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
        //let diffDays = Math.abs(diffTime / (1000 * 60 * 60 * 24));
        let diffDays = contarDiasHabiles(fechaAceptacion, fechaPrecosteo);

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
        //if (input.value) calcularCumplimientoPrecosteo(input);

        if (input.value) {

            calcularCumplimientoPrecosteo(input);

            setTimeout(() => {
                let numeroDO = input.closest("tr").dataset.id;
                let cumple = input.closest("tr").querySelector(".cumplio-precosteo").textContent.replace(" ✅","").replace(" ❌","");
                let dias = input.closest("tr").querySelector(".dias-precosteo").textContent.trim();

                fetch("guardar_cumplimientos.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: "numero_do=" + encodeURIComponent(numeroDO) +
                        "&fecha_precosteo=" + encodeURIComponent(input.value) +
                        "&cumple_precosteo=" + encodeURIComponent(cumple) +
                        "&dias_precosteo=" + encodeURIComponent(dias)
                })
                .then(r => r.text())
                .then(r => console.log("Guardado inicial:", r));
            }, 10); // 👈 suficiente
        }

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
