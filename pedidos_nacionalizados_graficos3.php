<?php
$conn = new mysqli("186.154.221.227:3306", "haydear_remoto", "Haydear2020", "haydear");

$ano = $_GET['ano'];
$mes = $_GET['mes'];
$importador = $_GET['importador'];

$sql = "SELECT  DISTINCT
					YEAR(T4.FECHA_LEVANTE) AS ANO, 
					MONTHNAME(T4.FECHA_LEVANTE) AS MES, 
					T3.NOMBRE_IMPORTADOR, 
					T13.NOMBRE_MUNICIPIO AS PUERTO,
					T7.DOCUMENTO_TRANSPORTE_MASTER, 
					T1.NUMERO_DO, 
					T8.NOMBRE_MEDIO_TRANS,
					GROUP_CONCAT(DISTINCT T12.NOMBRE_EXPORTADOR SEPARATOR ' - ') AS PROVEEDOR,
					T14.NOMBRE_PAIS  AS PAIS_DE_PROCEDENCIA,
					DATE(T2.FECHA_APERTURA) AS 'RECIBO PEDIDO DE IMP', 
					DATE(T1.FECHA_SOLICITUD_ANTICIPO) AS 'SOLICITUD DE ANTICIPOS', 
    				DATE(T1.FECHA_RECEPCION_ANTICIPO) AS 'RECIBO DE ANTICIPOS', 
					DATE(T1.FECHA_FACTURAS_OK) AS 'FECHAS FACTURA (S) COMERCIAL (ES) OK',
					DATE(T1.FECHA_LIBERACION) AS 'FECHA DE LIBERACION ', 
					DATE(T1.FECHA_DOCS_OK) AS `FECHA DOCUMENTOS OK CLIENTE`, 
					DATE(T1.FECHA_LLEGADA_MCIA) AS `FECHA DE ARRIBO`, 
					DATE(T1.FECHA_RECONOCIMIENTO_MERCANCIA) AS `FECHA INICIO RECONOCIMIENTO MERCANCIAS`,
					DATE(T1.FECHA_FIN_RECONOCIMIENTO) AS `FECHA FIN RECONOCIMIENTO MERCANCIAS`, 
					DATE(T1.FECHA_INSPECCION_ADUANERA) AS `FECHA INSPECCIÓN ADUANERA`, 
					DATE(T4.FECHA_ACEPTACION) AS FECHA_ACEPTACION, 
					DATE(T1.FECHA_PAGO) AS 'FECHA DE PAGO',
					MAX(DATE(T4.FECHA_LEVANTE))  AS FECHA_LEVANTE, 
					DATE(T1.FECHA_RETIRO_TOTAL) AS 'AUTORIZACION DE RETIRO',
					DATE(T1.FECHA_PLANILLA) AS 'FECHA DE ENTREGA DE PLANILLAS',
					DATE(T1.FECHA_RETIRO_TOTAL) AS 'FECHA DE RETIRO',
					DATE(T1.FECHA_ESTIMADA_BODEGA) AS 'FECHA DE RECIBO EN BODEGA',
					--T4.BULTOS AS 'NUMERO DE BULTOS',
          (MAX(T4.BULTOS) / COUNT(DISTINCT T4.ID_FORMULARIO_DI)) AS 'NUMERO DE BULTOS',
					COUNT(DISTINCT T11.ID_DETALLE_FACTURA) AS 'NUMERO DE ITEMS',
					COUNT(DISTINCT T4.ID_FORMULARIO_DI) AS 'CANTIDAD DE DECLARACIONES',
					SUM(DISTINCT T4.VALOR_TOTAL_ITEMS) AS 'VALOR FCA',
					SUM(DISTINCT T4.VALOR_TOTAL_FOB) AS 'VALOR FOB', 
					SUM(DISTINCT T4.VALOR_ADUANA) AS 'VALOR CIF',
					SUM(DISTINCT T4.BASE_ARANCEL) AS 'VALOR CIF PESOS',
					SUM(DISTINCT T4.TOTAL_ARANCEL) AS 'TOTAL ARANCEL',
					SUM(DISTINCT T4.TOTAL_IVA) AS 'TOTAL IVA',
					SUM(DISTINCT T4.TOTAL_LIQUIDADO) AS 'TOTAL TRIBUTOS',
					'FECHA MERCANCIA EN TRANSITO', 
					'FECHA DE PRECOSTEO', 
					DATE(T1.FECHA_FACTURA) AS `FECHA RECEPCION DE FACTURACION`, 
					'FECHA DE REEMBOLSO ',
					'OBSERVACIONES',
					DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS NACIONALIZACION',
					DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS MERCANCIA EN TRANSITO', 
					DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS ENVIO PRECOSTEO',
					DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(T4.FECHA_LEVANTE)) AS 'DIAS ENVÍO FACTURACION', 
					DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(T4.FECHA_LEVANTE)) AS 'DIAS ENVÍO REEMBOLSO',
					CASE 
					   WHEN DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 5 
					   THEN 'SI' 
					   ELSE 'NO' 
					END AS `CUMPLIO NACIONALIZACION`,
					
					CASE 
					   WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 
					   THEN 'SI' 
					   ELSE 'NO' 
					END AS `CUMPLIO MERCANCIA EN TRANSITO`,
					
					CASE 
					   WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 
					   THEN 'SI' 
					   ELSE 'NO' 
					END AS `CUMPLIO PRECOSTEO`,
					
					CASE 
					   WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 
					   THEN 'SI' 
					   ELSE 'NO' 
					END AS `CUMPLIO FACTURACION`,
					
					CASE 
					   WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 
					   THEN 'SI' 
					   ELSE 'NO' 
					END AS `CUMPLIO REEMBOLSO`
					
		FROM IMPORTACIONES T1
		INNER JOIN ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
		INNER JOIN IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
		INNER JOIN FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO
		INNER JOIN TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
		INNER JOIN EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA  = T6.ID_EMPLEADO
		INNER JOIN DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
		INNER JOIN MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
		INNER JOIN CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO AND T4.ID_CABEZA_FACTURA = T10.ID_CABEZA_FACTURA
		INNER JOIN DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA 
			AND (T11.CODIGO_POSICION = T4.CODIGO_POSICION OR T11.CANTIDAD = T4.CANTIDAD OR T4.ID_FORMULARIO_DI = T11.ID_FORMULARIO_DI)
		INNER JOIN EXPORTADORES T12 ON T10.ID_EXPORTADOR = T12.ID_EXPORTADOR
		INNER JOIN MUNICIPIOS T13 ON T3.CIUDAD_DOMICILIO = T13.CODIGO_MUNICIPIO  
		INNER JOIN PAISES T14 ON T7.CODIGO_PAIS_PROCEDENCIA = T14.CODIGO_PAIS
		WHERE 
		-- T1.NUMERO_DO IN ('BAQ-010-25', 'BAQ-020-25')
		YEAR(T4.FECHA_LEVANTE) = '$ano' -- 2025
		AND MONTH(T4.FECHA_LEVANTE) = '$mes' -- 4
		-- AND T1.NUMERO_DO LIKE 'BAQ%'
		AND T3.NOMBRE_IMPORTADOR LIKE '$importador%'
		
		GROUP BY 
			YEAR(T4.FECHA_LEVANTE),
			MONTHNAME(T4.FECHA_LEVANTE),
			T3.NOMBRE_IMPORTADOR,
			T13.NOMBRE_MUNICIPIO,
			T7.DOCUMENTO_TRANSPORTE_MASTER,
			T1.NUMERO_DO,
			-- T12.NOMBRE_EXPORTADOR,
			T14.NOMBRE_PAIS,
			DATE(T1.FECHA_DOCS_OK),
			DATE(T1.FECHA_LLEGADA_MCIA),
			DATE(T1.FECHA_RECONOCIMIENTO_MERCANCIA),
			DATE(T1.FECHA_FIN_RECONOCIMIENTO),
			DATE(T1.FECHA_INSPECCION_ADUANERA),
			DATE(T4.FECHA_ACEPTACION),
			-- DATE(T4.FECHA_LEVANTE),
			DATE(T1.FECHA_RECEPCION_FACTURACION)
		ORDER BY 
			T1.NUMERO_DO ASC;";

$result = $conn->query($sql);

// inicializamos arrays
$total_items = 0;
$por_ciudad = [];
$por_transporte = [];
$por_pais = [];


$por_do_indicadores = []; // DO => [5 métricas]

$total_valores = [
  'VALOR CIF PESOS' => 0,
  'TOTAL ARANCEL' => 0,
  'TOTAL IVA' => 0,
  'TOTAL TRIBUTOS' => 0
];

$total_items_sum = 0;
$total_declaraciones_sum = 0;

$do_por_proveedor = [];

$valores_por_proveedor = [];

while($row = $result->fetch_assoc()){
    $total_items++;  // cada fila = 1

    // ciudad
    $ciudad = $row['PUERTO'];
    $por_ciudad[$ciudad] = ($por_ciudad[$ciudad] ?? 0) + 1;

    // transporte
    $trans = $row['NOMBRE_MEDIO_TRANS'];
    $por_transporte[$trans] = ($por_transporte[$trans] ?? 0) + 1;

    // país
    $pais = $row['PAIS_DE_PROCEDENCIA'];
    $por_pais[$pais] = ($por_pais[$pais] ?? 0) + 1;

    // === indicadores por DO (si hay varias filas por DO, tomamos la última; suelen ser iguales) ===
    $do = $row['NUMERO_DO'];
    $por_do_indicadores[$do] = [
      'DIAS NACIONALIZACION'      => is_null($row['DIAS NACIONALIZACION']) ? 0 : (int)$row['DIAS NACIONALIZACION'],
      'DIAS MERCANCIA EN TRANSITO'=> is_null($row['DIAS MERCANCIA EN TRANSITO']) ? 0 : (int)$row['DIAS MERCANCIA EN TRANSITO'],
      'DIAS ENVIO PRECOSTEO'      => is_null($row['DIAS ENVIO PRECOSTEO']) ? 0 : (int)$row['DIAS ENVIO PRECOSTEO'],
      'DIAS ENVÍO FACTURACION'    => is_null($row['DIAS ENVÍO FACTURACION']) ? 0 : (int)$row['DIAS ENVÍO FACTURACION'],
      'DIAS ENVÍO REEMBOLSO'      => is_null($row['DIAS ENVÍO REEMBOLSO']) ? 0 : (int)$row['DIAS ENVÍO REEMBOLSO'],
    ];

	  $total_valores['VALOR CIF PESOS'] += (float)$row['VALOR CIF PESOS'];
    $total_valores['TOTAL ARANCEL']  += (float)$row['TOTAL ARANCEL'];
    $total_valores['TOTAL IVA']      += (float)$row['TOTAL IVA'];
    $total_valores['TOTAL TRIBUTOS'] += (float)$row['TOTAL TRIBUTOS'];


	$total_items_sum += (int)$row['NUMERO DE ITEMS'];
    $total_declaraciones_sum += (int)$row['CANTIDAD DE DECLARACIONES'];

	  $proveedores = explode(' - ', $row['PROVEEDOR']); // Descomponemos el GROUP_CONCAT
    $valor_fca = (float)$row['VALOR FCA'];
    foreach ($proveedores as $p) {
        $p = trim($p);
        $do_por_proveedor[$p] = ($do_por_proveedor[$p] ?? 0) + 1;

        $valores_por_proveedor[$p] = ($valores_por_proveedor[$p] ?? 0) + $valor_fca;
    }
}

// Armamos categorías (DOs) y series alineadas
$cats_do = array_keys($por_do_indicadores);

$dias_nac = [];
$dias_transito = [];
$dias_prec = [];
$dias_fact = [];
$dias_reem = [];

foreach ($por_do_indicadores as $vals) {
  $dias_nac[]     = (int)$vals['DIAS NACIONALIZACION'];
  $dias_transito[]= (int)$vals['DIAS MERCANCIA EN TRANSITO'];
  $dias_prec[]    = (int)$vals['DIAS ENVIO PRECOSTEO'];
  $dias_fact[]    = (int)$vals['DIAS ENVÍO FACTURACION'];
  $dias_reem[]    = (int)$vals['DIAS ENVÍO REEMBOLSO'];
}

$series_indicadores = [
  ['name' => 'DIAS NACIONALIZACION',       'data' => $dias_nac],
  ['name' => 'DIAS MERCANCIA EN TRANSITO', 'data' => $dias_transito],
  ['name' => 'DIAS ENVIO PRECOSTEO',       'data' => $dias_prec],
  ['name' => 'DIAS ENVÍO FACTURACION',     'data' => $dias_fact],
  ['name' => 'DIAS ENVÍO REEMBOLSO',       'data' => $dias_reem],
];

$datos_proveedores_dos = [];
foreach ($do_por_proveedor as $proveedor => $count) {
    $datos_proveedores_dos[] = [$proveedor, $count];
}

$datos_grafico = [];
foreach ($valores_por_proveedor as $proveedor => $valor) {
    $datos_grafico[] = "['" . addslashes($proveedor) . "', " . $valor . "]";
}
$datos_grafico_js = implode(",", $datos_grafico);

?>
<!DOCTYPE html>
<html>
<head>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/highcharts-3d.js"></script>
  <script src="https://code.highcharts.com/modules/cylinder.js"></script>
  <style>
    
	.grafico {
  width: 100%;
  max-width: 1200px; /* límite para pantallas grandes */
  height: 60vh;      /* usa % de la altura de la pantalla */
  margin: 30px auto;
}
  </style>
</head>
<body>

<div id="miDashboard">


 <div class="paginaPDF">
 <h2 style="text-align:center">INFORME DE INDICADORES POR PROCESO DE NACIONALIZACION MES <?php echo $mes."/".$ano; ?></h2>
<div id="graf1" class="grafico"></div>
<div id="graf2" class="grafico"></div>
 </div>
  <div class="paginaPDF">
<div id="graf3" class="grafico"></div>
<div id="graf4" class="grafico"></div>
  </div>
   <div class="paginaPDF">
<div id="graf5" class="grafico"></div> 
<div id="graf6" class="grafico"></div>
   </div>
    <div class="paginaPDF">
<div id="graf7" class="grafico"></div>
<div id="graf9" class="grafico"></div>
    </div>
     <div class="paginaPDF">
<div id="graf10" class="grafico"></div>
<div id="grafProveedoresFCA" class="grafico"></div>
     </div>

<script>
function crearColumna3D(id, titulo, categorias, valores) {
  Highcharts.chart(id, {
    chart: { type: 'column', options3d: { enabled: true, alpha: 15, beta: 15, depth: 50, viewDistance: 25 } },
    title: { text: titulo },
    xAxis: { categories: categorias, labels: { rotation: -25 } },
    yAxis: { title: { text: 'Cantidad' } },
    plotOptions: { column: { depth: 25, dataLabels: { enabled: true } } },
    series: [{ name: 'Registros', data: valores }]
  });
}

function crearPie3D(id, titulo, datos, esMoneda = false) {
  Highcharts.chart(id, {
    chart: {
      type: 'pie',
      options3d: { enabled: true, alpha: 45 }
    },
    title: { text: titulo },
    plotOptions: {
      pie: {
        innerSize: 50,
        depth: 45,
        dataLabels: {
          enabled: true,
          formatter: function () {
            if (esMoneda) {
              // Formato con signo $ y miles separados con punto
              return this.point.name + ": $" + Highcharts.numberFormat(this.y, 0, ',', '.');
            } else {
              return this.point.name + ": " + this.y;
            }
          }
        }
      }
    },
    series: [{
      name: 'Registros',
      data: datos
    }]
  });
}


// NUEVO: columnas 3D agrupadas con múltiples series
function crearColumnasAgrupadas3D(id, titulo, categorias, series) {
  Highcharts.chart(id, {
    chart: { type: 'column', options3d: { enabled: true, alpha: 10, beta: 15, depth: 60, viewDistance: 25 } },
    title: { text: titulo },
    xAxis: { categories: categorias, labels: { rotation: -35 } },
    yAxis: { title: { text: 'Días' } },
    tooltip: { shared: true },
    plotOptions: {
      column: {
        depth: 25,
        grouping: true,
        groupPadding: 0.15,
        pointPadding: 0.05,
        dataLabels: { enabled: true }
      }
    },
    series: series
  });
}

function crearBarra3D(id, titulo, datos) {
      Highcharts.chart(id, {
        chart: {
          type: 'cylinder',  // tubulares
          options3d: {
            enabled: true,
            alpha: 15,
            beta: 15,
            depth: 50,
            viewDistance: 25
          }
        },
        title: { text: titulo },
        xAxis: { 
          categories: datos.map(d => d[0]),
          labels: { style: { fontSize: '14px' } }
        },
        yAxis: { 
          title: { text: 'Cantidad' }
        },
        plotOptions: { 
          series: { depth: 25, colorByPoint: true, dataLabels: { enabled: true } } 
        },
        colors: ['#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd'], // paleta
        series: [{
          name: 'Totales',
          data: datos.map(d => d[1])
        }]
      });
    }



	function crearLineasComparativas(id, titulo, categorias, series) {
	Highcharts.chart(id, {
		chart: { type: 'line' },
		title: { text: titulo },
		xAxis: { categories: categorias },
		yAxis: {
		title: { text: 'Cantidad' }
		},
		tooltip: { shared: true },
		plotOptions: {
		line: {
			dataLabels: { enabled: true },
			enableMouseTracking: true
		}
		},
		series: series
	});
	}

// 1. Total global
//crearPie3D("graf1", "Total Ítems", [["Ítems", <?php echo $total_items; ?>]]);
crearPie3D("graf1", "CANTIDAD DE NACIONALIZACIONES <?php echo $mes." / ". $ano  ?>", [["CANTIDAD DE NACIONALIZACIONES ", <?php echo $total_items; ?>]]);
// 2. Por ciudad
crearColumna3D("graf2", "NACIONALIZACIONES POR ADMINISTRACION",
  <?php echo json_encode(array_keys($por_ciudad), JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode(array_values($por_ciudad), JSON_UNESCAPED_UNICODE); ?>
);

// 3. Por transporte
crearPie3D("graf3", "NACIONALIZACIONES POR MODO DE TRANSPORTE",
  <?php echo json_encode(array_map(null, array_keys($por_transporte), array_values($por_transporte)), JSON_UNESCAPED_UNICODE); ?>
);

// 4. Por país
crearColumna3D("graf4", "NACIONALIZACIONES POR PAIS DE PROCEDENCIA",
  <?php echo json_encode(array_keys($por_pais), JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode(array_values($por_pais), JSON_UNESCAPED_UNICODE); ?>
);

// 5. NUEVO: Por DO — 5 barras de días por cada DO
crearColumnasAgrupadas3D("graf5", "INDICADORES DEL PROCESO DE NACIONALIZACION – MERCANCIA EN TRANSITO - PRECOSTEO – REEMBOLSO - FACTURACION",
  <?php echo json_encode($cats_do, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($series_indicadores, JSON_UNESCAPED_UNICODE); ?>
);

// 6. Distribución valores económicos
crearPie3D("graf6", "VALOR CIF – ARANCEL – IVA – TOTAL TRIBUTOS NACIONALIZACIONES <?php echo $mes." / ".$ano?>", [
  ["VALOR CIF PESOS", <?php echo $total_valores['VALOR CIF PESOS']; ?>],
  ["TOTAL ARANCEL", <?php echo $total_valores['TOTAL ARANCEL']; ?>],
  ["TOTAL IVA", <?php echo $total_valores['TOTAL IVA']; ?>],
  ["TOTAL TRIBUTOS", <?php echo $total_valores['TOTAL TRIBUTOS']; ?>]
], true);

// 7. item y dim
crearBarra3D("graf7", "CANTIDAD DE ITEMS Y DIM <?php echo $mes." / ".$ano?>", [
      ["Número de Ítems", <?php echo $total_items_sum; ?>],
      ["Cantidad de Declaraciones", <?php echo $total_declaraciones_sum; ?>]
    ]);

crearBarra3D("graf9", "NACIONALIZACIONES POR PROVEEDOR <?php echo $mes." / ".$ano?>",
  <?php echo json_encode($datos_proveedores_dos, JSON_UNESCAPED_UNICODE); ?>
);



crearPie3D("grafProveedoresFCA", "VALOR FCA FACTURA POR PROVEEDOR NACIONALIZACIONES <?php echo $mes." / ".$ano?>", [
  <?php echo $datos_grafico_js; ?>
], true); // 👈 true para formato con $



crearLineasComparativas("graf10", "Comparativo General",
  ["Total Registros (DO)", "Total Ítems", "Total Declaraciones"],
  [{
    name: "Comparativo",
    data: [
      <?php echo $total_items; ?>,
      <?php echo $total_items_sum; ?>,
      <?php echo $total_declaraciones_sum; ?>
    ]
  }]
);


</script>

<?php
$sql_ano_total = "SELECT DISTINCT 
    YEAR(T4.FECHA_LEVANTE) AS ANO,
    MONTHNAME(T4.FECHA_LEVANTE) AS MES,
    MONTH(T4.FECHA_LEVANTE) AS MES_NUM,
    T3.NOMBRE_IMPORTADOR,
    T13.NOMBRE_MUNICIPIO AS PUERTO,
    T7.DOCUMENTO_TRANSPORTE_MASTER,
    T1.NUMERO_DO,
    T8.NOMBRE_MEDIO_TRANS,
    GROUP_CONCAT(DISTINCT T12.NOMBRE_EXPORTADOR SEPARATOR ' - ') AS PROVEEDOR,
    T14.NOMBRE_PAIS AS PAIS_DE_PROCEDENCIA,
    DATE(T2.FECHA_APERTURA) AS 'RECIBO PEDIDO DE IMP',
    DATE(T1.FECHA_SOLICITUD_ANTICIPO) AS 'SOLICITUD DE ANTICIPOS',
    DATE(T1.FECHA_RECEPCION_ANTICIPO) AS 'RECIBO DE ANTICIPOS',
    DATE(T1.FECHA_FACTURAS_OK) AS 'FECHAS FACTURA (S) COMERCIAL (ES) OK',
    DATE(T1.FECHA_LIBERACION) AS 'FECHA DE LIBERACION ',
    DATE(T1.FECHA_DOCS_OK) AS 'FECHA DOCUMENTOS OK CLIENTE',
    DATE(T1.FECHA_LLEGADA_MCIA) AS 'FECHA DE ARRIBO',
    DATE(T1.FECHA_RECONOCIMIENTO_MERCANCIA) AS 'FECHA INICIO RECONOCIMIENTO MERCANCIAS',
    DATE(T1.FECHA_FIN_RECONOCIMIENTO) AS 'FECHA FIN RECONOCIMIENTO MERCANCIAS',
    DATE(T1.FECHA_INSPECCION_ADUANERA) AS 'FECHA INSPECCIÓN ADUANERA',
    DATE(T4.FECHA_ACEPTACION) AS FECHA_ACEPTACION,
    DATE(T1.FECHA_PAGO) AS 'FECHA DE PAGO',
    MAX(DATE(T4.FECHA_LEVANTE)) AS FECHA_LEVANTE,
    DATE(T1.FECHA_RETIRO_TOTAL) AS 'AUTORIZACION DE RETIRO',
    DATE(T1.FECHA_PLANILLA) AS 'FECHA DE ENTREGA DE PLANILLAS',
    DATE(T1.FECHA_RETIRO_TOTAL) AS 'FECHA DE RETIRO',
    DATE(T1.FECHA_ESTIMADA_BODEGA) AS 'FECHA DE RECIBO EN BODEGA',
    (MAX(T4.BULTOS) / COUNT(DISTINCT T4.ID_FORMULARIO_DI)) AS 'NUMERO DE BULTOS',
    COUNT(DISTINCT T11.ID_DETALLE_FACTURA) AS 'NUMERO DE ITEMS',
    COUNT(DISTINCT T4.ID_FORMULARIO_DI) AS 'CANTIDAD DE DECLARACIONES',
    T2.TRM,
    SUM(DISTINCT T4.VALOR_TOTAL_ITEMS) AS 'VALOR FCA',
    SUM(DISTINCT T4.VALOR_TOTAL_FOB) AS 'VALOR FOB',
    SUM(DISTINCT T4.VALOR_ADUANA) AS 'VALOR CIF',
    SUM(DISTINCT T4.BASE_ARANCEL) AS 'VALOR CIF PESOS',
    SUM(DISTINCT T4.TOTAL_ARANCEL) AS 'TOTAL ARANCEL',
    SUM(DISTINCT T4.TOTAL_IVA) AS 'TOTAL IVA',
    SUM(DISTINCT T4.TOTAL_LIQUIDADO) AS 'TOTAL TRIBUTOS',

    
    'FECHA MERCANCIA EN TRANSITO',
    'FECHA DE PRECOSTEO',
    DATE(T1.FECHA_FACTURA) AS 'FECHA RECEPCION DE FACTURACION',
    'FECHA DE REEMBOLSO ',
    'OBSERVACIONES',

    -- CAMPOS DE DIFERENCIAS Y CUMPLIMIENTOS
    DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS NACIONALIZACION',
    -- DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS MERCANCIA EN TRANSITO',
    C.dias_merca AS 'DIAS MERCANCIA EN TRANSITO',
    
    -- DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS ENVIO PRECOSTEO',
    C.dias_precosteo AS 'DIAS ENVIO PRECOSTEO',
    
    -- DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(T4.FECHA_LEVANTE)) AS 'DIAS ENVÍO FACTURACION',
    ((DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(MAX(T4.FECHA_LEVANTE))) + 1)
        - ((WEEK(DATE(T1.FECHA_FACTURA)) - WEEK(DATE(MAX(T4.FECHA_LEVANTE)))) * 2
        + (CASE WHEN WEEKDAY(MAX(T4.FECHA_LEVANTE)) = 6 THEN 1 ELSE 0 END)
        + (CASE WHEN WEEKDAY(T1.FECHA_FACTURA) = 5 THEN 1 ELSE 0 END)
    )) AS `DIAS ENVÍO FACTURACION`,
    
    -- DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(T4.FECHA_LEVANTE)) AS 'DIAS ENVÍO REEMBOLSO',
    C.dias_reembolso AS 'DIAS ENVÍO REEMBOLSO',

    CASE WHEN DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 5 THEN 'SI' ELSE 'NO' END AS 'CUMPLIO NACIONALIZACION',
    
	 -- CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS 'CUMPLIO MERCANCIA EN TRANSITO',
    CASE WHEN C.cumplio_merca_transito = 'SI CUMPLE' THEN 'SI' ELSE 'NO' END AS 'CUMPLIO MERCANCIA EN TRANSITO',
   
	 -- CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS 'CUMPLIO PRECOSTEO',
    CASE WHEN C.cumplio_precosteo = 'SI CUMPLE' THEN 'SI' ELSE 'NO' END AS 'CUMPLIO PRECOSTEO',
    
	 --CASE WHEN DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(MAX(T4.FECHA_LEVANTE))) <= 2 THEN 'SI' ELSE 'NO' END AS 'CUMPLIO FACTURACION',
   CASE 
    WHEN (
        -- DÍAS HÁBILES ENTRE EL DÍA SIGUIENTE AL LEVANTE Y LA FECHA DE FACTURA
        (
            DATEDIFF(
                DATE(T1.FECHA_FACTURA),
                DATE_ADD(DATE(MAX(T4.FECHA_LEVANTE)), INTERVAL 1 DAY)
            ) + 1
        )
        - (
            (WEEK(DATE(T1.FECHA_FACTURA)) 
            - WEEK(DATE_ADD(DATE(MAX(T4.FECHA_LEVANTE)), INTERVAL 1 DAY))) * 2
            + (CASE WHEN WEEKDAY(DATE_ADD(DATE(MAX(T4.FECHA_LEVANTE)), INTERVAL 1 DAY)) = 6 THEN 1 ELSE 0 END)
            + (CASE WHEN WEEKDAY(T1.FECHA_FACTURA) = 5 THEN 1 ELSE 0 END)
        )
    ) <= 2 
    THEN 'SI' 
    ELSE 'NO' 
END AS 'CUMPLIO FACTURACION',
 
	 -- CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS 'CUMPLIO REEMBOLSO',
    CASE WHEN C.cumplio_reembolso = 'SI CUMPLE' THEN 'SI' ELSE 'NO' END AS 'CUMPLIO REEMBOLSO',

    -- CAMPOS DE LA BD haydear_remoto
    C.fecha_reembolso,
    C.fecha_merca_transito,
    C.fecha_precosteo,
    C.observaciones,
    C.cumplio_nac,
    C.cumplio_merca_transito,
    C.cumplio_precosteo,
    C.cumplio_facturacion,
    C.cumplio_reembolso,
    C.dias_merca,
    C.dias_precosteo,
    C.dias_reembolso

FROM haydear.IMPORTACIONES T1
INNER JOIN haydear.ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
INNER JOIN haydear.IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
INNER JOIN haydear.FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO
INNER JOIN haydear.TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
INNER JOIN haydear.EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA = T6.ID_EMPLEADO
INNER JOIN haydear.DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
INNER JOIN haydear.MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
INNER JOIN haydear.CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO AND T4.ID_CABEZA_FACTURA = T10.ID_CABEZA_FACTURA
INNER JOIN haydear.DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA 
        AND (T11.CODIGO_POSICION = T4.CODIGO_POSICION OR T11.CANTIDAD = T4.CANTIDAD OR T4.ID_FORMULARIO_DI = T11.ID_FORMULARIO_DI)
INNER JOIN haydear.EXPORTADORES T12 ON T10.ID_EXPORTADOR = T12.ID_EXPORTADOR
INNER JOIN haydear.MUNICIPIOS T13 ON T3.CIUDAD_DOMICILIO = T13.CODIGO_MUNICIPIO
INNER JOIN haydear.PAISES T14 ON T7.CODIGO_PAIS_PROCEDENCIA = T14.CODIGO_PAIS

-- JOIN con la segunda base de datos
LEFT JOIN haydear_remoto.cumplimientos C ON C.numero_do = T1.NUMERO_DO

WHERE 
    YEAR(T4.FECHA_LEVANTE) = '$ano'
    AND MONTH(T4.FECHA_LEVANTE) <= '$mes'
    AND T1.NUMERO_DO LIKE 'BAQ%'
    AND T3.NOMBRE_IMPORTADOR LIKE '$importador%'

    

GROUP BY 
    YEAR(T4.FECHA_LEVANTE),
    MONTHNAME(T4.FECHA_LEVANTE),
    T3.NOMBRE_IMPORTADOR,
    T13.NOMBRE_MUNICIPIO,
    T7.DOCUMENTO_TRANSPORTE_MASTER,
    T1.NUMERO_DO,
    T14.NOMBRE_PAIS,
    DATE(T1.FECHA_DOCS_OK),
    DATE(T1.FECHA_LLEGADA_MCIA),
    DATE(T1.FECHA_RECONOCIMIENTO_MERCANCIA),
    DATE(T1.FECHA_FIN_RECONOCIMIENTO),
    DATE(T1.FECHA_INSPECCION_ADUANERA),
    DATE(T4.FECHA_ACEPTACION),
    DATE(T1.FECHA_FACTURA),
    C.fecha_reembolso,
    C.fecha_merca_transito,
    C.fecha_precosteo,
    C.observaciones,
    C.cumplio_nac,
    C.cumplio_merca_transito,
    C.cumplio_precosteo,
    C.cumplio_facturacion,
    C.cumplio_reembolso,
    C.dias_merca,
    C.dias_precosteo,
    C.dias_reembolso

ORDER BY T1.NUMERO_DO ASC;";
//var_dump($sql_ano_total);exit();
$result = $conn->query($sql_ano_total);



$meses_ordenados = [];

$valores_fca_mensuales = [];


$valor_cif_pesos_mensual = [];
$total_tributos_pesos_mensual = [];

$cumplimiento_nac_mensual = [];
$cumplimiento_transito_mensual = [];

while($row = $result->fetch_assoc()) {
    $mes_num = (int)$row['MES_NUM']; // Ej: 1 para enero
    $ano = $row['ANO'];
    $mes_nombre = strtoupper($row['MES']) . " " . $ano;
    $key = sprintf('%04d-%02d', $ano, $mes_num); // e.g., 2025-01

    // Inicializa si no existe aún
    if (!isset($meses_ordenados[$key])) {
        $meses_ordenados[$key] = [
            'label' => $mes_nombre,
            'DOs' => 0,
            'ITEMS' => 0,
            'DIs' => 0
        ];
    }


    $meses_ordenados[$key]['DOs'] += 1;
    $meses_ordenados[$key]['ITEMS'] += (int)$row['NUMERO DE ITEMS'];
    $meses_ordenados[$key]['DIs'] += (int)$row['CANTIDAD DE DECLARACIONES'];


	
	if (!isset($valores_fca_mensuales[$key])) {
        $valores_fca_mensuales[$key] = [
            'label' => $mes_nombre,
            'VALOR_FCA' => 0
        ];
    }
	$valores_fca_mensuales[$key]['VALOR_FCA'] += (float)$row['VALOR FCA'];



	if (!isset($valor_cif_pesos_mensual[$key])) {
        $valor_cif_pesos_mensual[$key] = [
            'label' => $mes_nombre,
            'VALOR_CIF_PESOS' => 0
        ];
    }

    if (!isset($total_tributos_pesos_mensual[$key])) {
        $total_tributos_pesos_mensual[$key] = [
            'label' => $mes_nombre,
            'TOTAL_TRIBUTOS_PESOS' => 0
        ];
    }

    $trm = (float)$row['TRM'];
    $valor_cif_usd = (float)$row['VALOR CIF'];
    $valor_cif_pesos = $valor_cif_usd * $trm;

    $valor_cif_pesos_mensual[$key]['VALOR_CIF_PESOS'] += $valor_cif_pesos;
    $total_tributos_pesos_mensual[$key]['TOTAL_TRIBUTOS_PESOS'] += (float)$row['TOTAL TRIBUTOS'];


	if (!isset($cumplimiento_nac_mensual[$key])) {
        $cumplimiento_nac_mensual[$key] = [
            'label' => $mes_nombre,
            'SI' => 0,
            'NO' => 0
        ];
    }

    $cumplio = strtoupper(trim($row['CUMPLIO NACIONALIZACION']));
    if ($cumplio === 'SI') {
        $cumplimiento_nac_mensual[$key]['SI']++;
    } else {
        $cumplimiento_nac_mensual[$key]['NO']++;
    }

	// Cumplimiento mercancía en tránsito
    if (!isset($cumplimiento_transito_mensual[$key])) {
        $cumplimiento_transito_mensual[$key] = [
            'label' => $mes_nombre,
            'SI' => 0,
            'NO' => 0
        ];
    }

    $cumplio_transito = strtoupper(trim($row['CUMPLIO MERCANCIA EN TRANSITO']));
    if ($cumplio_transito === 'SI') {
        $cumplimiento_transito_mensual[$key]['SI']++;
    } else {
        $cumplimiento_transito_mensual[$key]['NO']++;
    }


	// Inicializar arrays si no existen
	if (!isset($cumplimiento_precosteo_mensual[$key])) {
		$cumplimiento_precosteo_mensual[$key] = ['label' => $mes_nombre, 'SI' => 0, 'NO' => 0];
	}
	if (!isset($cumplimiento_facturacion_mensual[$key])) {
		$cumplimiento_facturacion_mensual[$key] = ['label' => $mes_nombre, 'SI' => 0, 'NO' => 0];
	}
	if (!isset($cumplimiento_reembolso_mensual[$key])) {
		$cumplimiento_reembolso_mensual[$key] = ['label' => $mes_nombre, 'SI' => 0, 'NO' => 0];
	}

	// CUMPLIO PRECOSTEO
	$c_precosteo = strtoupper(trim($row['CUMPLIO PRECOSTEO']));
	$cumplimiento_precosteo_mensual[$key][$c_precosteo === 'SI' ? 'SI' : 'NO']++;

	// CUMPLIO FACTURACION
	$c_facturacion = strtoupper(trim($row['CUMPLIO FACTURACION']));
	$cumplimiento_facturacion_mensual[$key][$c_facturacion === 'SI' ? 'SI' : 'NO']++;

	// CUMPLIO REEMBOLSO
	$c_reembolso = strtoupper(trim($row['CUMPLIO REEMBOLSO']));
	$cumplimiento_reembolso_mensual[$key][$c_reembolso === 'SI' ? 'SI' : 'NO']++;


}

// Ordenar cronológicamente
ksort($meses_ordenados);

// Extraer datos para Highcharts
$categorias_meses = [];
$serie_dos = [];
$serie_items = [];
$serie_dim = [];

foreach ($meses_ordenados as $datos) {
    $categorias_meses[] = $datos['label'];
    $serie_dos[] = $datos['DOs'];
    $serie_items[] = $datos['ITEMS'];
    $serie_dim[] = $datos['DIs'];
}


ksort($valores_fca_mensuales);

$categorias_fca = [];
$serie_valor_fca = [];

foreach ($valores_fca_mensuales as $datos) {
    $categorias_fca[] = $datos['label'];
    $serie_valor_fca[] = round($datos['VALOR_FCA'], 2);
}


ksort($valor_cif_pesos_mensual);
ksort($total_tributos_pesos_mensual);

$categorias_cif_tributos = [];
$serie_valor_cif_pesos = [];
$serie_total_tributos_pesos = [];

foreach ($valor_cif_pesos_mensual as $key => $datos) {
    $categorias_cif_tributos[] = $datos['label'];
    $serie_valor_cif_pesos[] = round($datos['VALOR_CIF_PESOS'], 0);
    $serie_total_tributos_pesos[] = round($total_tributos_pesos_mensual[$key]['TOTAL_TRIBUTOS_PESOS'], 0);
}


ksort($cumplimiento_nac_mensual);

$categorias_cumplimiento = [];
$serie_si = [];
$serie_no = [];

foreach ($cumplimiento_nac_mensual as $datos) {
    $total = $datos['SI'] + $datos['NO'];
    $categorias_cumplimiento[] = $datos['label'];

    // Guardar porcentaje con tooltip numérico (usamos objetos con y + dataLabels)
    $serie_si[] = [
        'y' => $total > 0 ? round(($datos['SI'] / $total) * 100, 2) : 0,
        'dataLabels' => ['format' => "{$datos['SI']} ({y}%)"]
    ];

    $serie_no[] = [
        'y' => $total > 0 ? round(($datos['NO'] / $total) * 100, 2) : 0,
        'dataLabels' => ['format' => "{$datos['NO']} ({y}%)"]
    ];
}


ksort($cumplimiento_transito_mensual);

$categorias_transito = [];
$serie_transito_si = [];
$serie_transito_no = [];

foreach ($cumplimiento_transito_mensual as $datos) {
    $total = $datos['SI'] + $datos['NO'];
    $categorias_transito[] = $datos['label'];

    $serie_transito_si[] = [
        'y' => $total > 0 ? round(($datos['SI'] / $total) * 100, 2) : 0,
        'dataLabels' => ['format' => "{$datos['SI']} ({y}%)"]
    ];

    $serie_transito_no[] = [
        'y' => $total > 0 ? round(($datos['NO'] / $total) * 100, 2) : 0,
        'dataLabels' => ['format' => "{$datos['NO']} ({y}%)"]
    ];
}


function prepararSeriesCumplimiento($data) {
    ksort($data);
    $categorias = [];
    $serie_si = [];
    $serie_no = [];

    foreach ($data as $datos) {
        $total = $datos['SI'] + $datos['NO'];
        $categorias[] = $datos['label'];

        $serie_si[] = [
            'y' => $total > 0 ? round(($datos['SI'] / $total) * 100, 2) : 0,
            'dataLabels' => ['format' => "{$datos['SI']} ({y}%)"]
        ];

        $serie_no[] = [
            'y' => $total > 0 ? round(($datos['NO'] / $total) * 100, 2) : 0,
            'dataLabels' => ['format' => "{$datos['NO']} ({y}%)"]
        ];
    }

    return [$categorias, $serie_si, $serie_no];
}

// Preparar cada uno
list($categorias_precosteo, $serie_precosteo_si, $serie_precosteo_no) = prepararSeriesCumplimiento($cumplimiento_precosteo_mensual);
list($categorias_facturacion, $serie_facturacion_si, $serie_facturacion_no) = prepararSeriesCumplimiento($cumplimiento_facturacion_mensual);
list($categorias_reembolso, $serie_reembolso_si, $serie_reembolso_no) = prepararSeriesCumplimiento($cumplimiento_reembolso_mensual);

?>
 <div class="paginaPDF">
<div id="graf11" class="grafico"></div>
<div id="graf_valor_fca" class="grafico"></div>
 </div>
  <div class="paginaPDF">
<div id="graf_cif_tributos_pesos" class="grafico"></div>
<div id="graf_cumplimiento_nac" class="grafico"></div>
  </div>
   <div class="paginaPDF">
<div id="graf_cumplimiento_transito" class="grafico"></div>

<div id="graf_cumplimiento_precosteo" class="grafico"></div>
   </div>
    <div class="paginaPDF">
<div id="graf_cumplimiento_facturacion" class="grafico"></div>
<div id="graf_cumplimiento_reembolso" class="grafico"></div>
    </div>
</div>
<script>
// 🎨 Paleta más fuerte (menos pastel)
Highcharts.setOptions({
  colors: ['#5DADE2', '#58D68D', '#F5B041', '#EC7063', '#AF7AC5', '#48C9B0', '#F4D03F']
});

// ===============================
// Gráfico de líneas (comparativo)
// ===============================
Highcharts.chart('graf11', {
  chart: { type: 'line', options3d: { enabled: true, alpha: 5, beta: 5, depth: 40 } },
  title: { text: 'INDICADOR COMPARATIVO No. NACIONALIZACIONES – ITEMS – DIM  (<?php echo $ano; ?>)' },
  xAxis: { categories: <?php echo json_encode($categorias_meses, JSON_UNESCAPED_UNICODE); ?> },
  yAxis: { min: 0, title: { text: 'Cantidad' } },
  legend: { layout: 'horizontal', align: 'center', verticalAlign: 'bottom' },
  tooltip: { shared: true },
  plotOptions: {
    line: { dataLabels: { enabled: true, style: { fontSize: '12px', fontWeight: 'bold' } } }
  },
  series: [
    { name: 'No. DE NACIONALIZACIONES', data: <?php echo json_encode($serie_dos); ?>, color: '#5DADE2' },
    { name: 'No. DE ITEMS', data: <?php echo json_encode($serie_items); ?>, color: '#F5B041' },
    { name: 'NO. De DIM', data: <?php echo json_encode($serie_dim); ?>, color: '#58D68D' }
  ]
});

// ===============================
// Valor FCA (Columnas 3D anchas)
// ===============================
Highcharts.chart('graf_valor_fca', {
  chart: { type: 'column', options3d: { enabled: true, alpha: 10, beta: 10, depth: 50 } },
  title: { text: 'INDICADOR COMPARATIVO VALOR FCA USD ENERO A <?php echo $mes." / ".$ano ?>' },
  xAxis: { categories: <?php echo json_encode($categorias_fca, JSON_UNESCAPED_UNICODE); ?>, crosshair: true },
  yAxis: { min: 0, title: { text: 'Valor FCA (USD)' } },
  tooltip: { shared: true, useHTML: true, valueDecimals: 2, valuePrefix: '$' },
  plotOptions: {
    column: {
      depth: 40,
      pointWidth: 40, // 📌 Hace las columnas más anchas
      dataLabels: { enabled: true, style: { fontSize: '12px', fontWeight: 'bold' }, format: '${y:,.0f}' }
    }
  },
  series: [{ name: 'Valor FCA', data: <?php echo json_encode($serie_valor_fca); ?>, color: '#AF7AC5' }]
});

// ===============================
// CIF y Tributos en Pesos (Columnas 3D anchas)
// ===============================
Highcharts.chart('graf_cif_tributos_pesos', {
  chart: { type: 'column', options3d: { enabled: true, alpha: 10, beta: 15, depth: 60 } },
  title: { text: 'INDICADOR COMPARATIVO VALOR CIF – TRIBUTOS EN PESOS' },
  xAxis: { categories: <?php echo json_encode($categorias_cif_tributos, JSON_UNESCAPED_UNICODE); ?>, crosshair: true },
  yAxis: { min: 0, title: { text: 'Valor (COP)' } },
  tooltip: { shared: true, useHTML: true, valuePrefix: '$' },
  plotOptions: {
    column: {
      depth: 40,
      pointWidth: 40, // 📌 Columnas más anchas
      dataLabels: { enabled: true, style: { fontSize: '12px', fontWeight: 'bold' }, format: '${y:,.0f}' }
    }
  },
  series: [
    { name: 'VALOR CIF (COP)', data: <?php echo json_encode($serie_valor_cif_pesos); ?>, color: '#5DADE2' },
    { name: 'TOTAL TRIBUTOS (COP)', data: <?php echo json_encode($serie_total_tributos_pesos); ?>, color: '#EC7063' }
  ]
});

// ===============================
// Función para gráficos de cumplimiento
// ===============================
function crearGraficoCumplimiento(idDiv, titulo, categorias, data_si, data_no) {
  Highcharts.chart(idDiv, {
    chart: { type: 'bar', options3d: { enabled: true, alpha: 5, beta: 15, depth: 40 } },
    title: { text: titulo },
    xAxis: { categories: categorias, title: null },
    yAxis: { min: 0, max: 100, title: { text: 'Porcentaje (%)', align: 'high' }, labels: { format: '{value}%' } },
    tooltip: { shared: true, useHTML: true, valueSuffix: '%' },
    plotOptions: {
      bar: {
        depth: 25,
        pointWidth: 25, // 📌 Barras más gruesas
        stacking: 'normal',
        dataLabels: {
          enabled: true,
          style: { fontSize: '12px', fontWeight: 'bold' },
          formatter: function () { return this.y + '%'; }
        }
      }
    },
    legend: { reversed: true },
    series: [
      { name: 'NO', data: data_no, color: '#EC7063' },
      { name: 'SI', data: data_si, color: '#58D68D' }
    ]
  });
}

// Llamadas a los gráficos de cumplimiento
crearGraficoCumplimiento('graf_cumplimiento_nac','INDICADOR DE EFECTIVIDAD DEL PROCESO DE NACIONALIZACION',
  <?php echo json_encode($categorias_cumplimiento, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($serie_si); ?>,
  <?php echo json_encode($serie_no); ?>
);

crearGraficoCumplimiento('graf_cumplimiento_transito','INDICADOR DE EFECTIVIDAD MERCANCIA EN TRANSITO',
  <?php echo json_encode($categorias_transito, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($serie_transito_si); ?>,
  <?php echo json_encode($serie_transito_no); ?>
);

crearGraficoCumplimiento('graf_cumplimiento_precosteo','INDICADOR DE EFECTIVIDAD PRECOSTEO',
  <?php echo json_encode($categorias_precosteo, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($serie_precosteo_si); ?>,
  <?php echo json_encode($serie_precosteo_no); ?>
);

crearGraficoCumplimiento('graf_cumplimiento_facturacion','INDICADOR DE EFECTIVIDAD FACTURACION',
  <?php echo json_encode($categorias_facturacion, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($serie_facturacion_si); ?>,
  <?php echo json_encode($serie_facturacion_no); ?>
);

crearGraficoCumplimiento('graf_cumplimiento_reembolso','INDICADOR DE EFECTIVIDAD REEMBOLSO',
  <?php echo json_encode($categorias_reembolso, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($serie_reembolso_si); ?>,
  <?php echo json_encode($serie_reembolso_no); ?>
);
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>



<style>
  .paginaPDF {
  display: flex;
  flex-direction: column;
  align-items: center;  /* centra horizontalmente */
  justify-content: center;
  margin: 20px auto;
  width: 90%;  /* controla el ancho total */
}

.grafico {
  width: 90%;
  margin: 10px 0;
  text-align: center;
}
</style>

<div id="loader" style="display:none; 
            position:fixed; 
            top:0; left:0; width:100%; height:100%; 
            background:rgba(0,0,0,0.6); 
            color:#fff; 
            font-size:22px; 
            text-align:center; 
            padding-top:20%; 
            z-index:9999;">
  Generando PDF... <span id="progress">0%</span>
</div>

<div id="loaderPPT" 
     style="display:none; 
            position:fixed; 
            top:0; left:0; width:100%; height:100%; 
            background:rgba(0,0,0,0.6); 
            color:#fff; 
            font-size:22px; 
            text-align:center; 
            padding-top:20%; 
            z-index:9999;">
  Generando PowerPoint... <span id="progressPPT">0%</span>
</div>

<button onclick="exportarPDF()">📄 Exportar a PDF</button>
<button onclick="exportarPPT()">Exportar a PowerPoint</button>

<script src="https://cdn.jsdelivr.net/npm/pptxgenjs@3.12.0/dist/pptxgen.bundle.js"></script>

<script>
// ✅ Función única para cargar logo en Base64
function cargarLogoBase64(ruta) {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.crossOrigin = "anonymous";
    img.onload = function () {
      const canvas = document.createElement("canvas");
      canvas.width = img.width;
      canvas.height = img.height;
      const ctx = canvas.getContext("2d");
      ctx.drawImage(img, 0, 0);
      resolve(canvas.toDataURL("image/png"));
    };
    img.onerror = reject;
    img.src = ruta;
  });
}

// ✅ Obtener dimensiones del logo en mm (para PDF)
function obtenerDimensionesLogoMM(base64) {
  return new Promise((resolve) => {
    const img = new Image();
    img.onload = function () {
      resolve({
        w: (img.width / 96) * 25.4,  // ancho en mm
        h: (img.height / 96) * 25.4  // alto en mm
      });
    };
    img.src = base64;
  });
}

// ✅ Obtener dimensiones del logo en pulgadas (para PPTX)
function obtenerDimensionesLogoInches(base64) {
  return new Promise((resolve) => {
    const img = new Image();
    img.onload = function () {
      resolve({
        w: img.width / 96,  // ancho en pulgadas
        h: img.height / 96  // alto en pulgadas
      });
    };
    img.src = base64;
  });
}

// ------------------ PDF ------------------
async function exportarPDF() {
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF("l", "mm", "a4"); // 🔹 landscape
  const graficos = document.querySelectorAll(".grafico");

  const loader = document.getElementById("loader");
  const progressText = document.getElementById("progress");
  if (loader) loader.style.display = "block";
  if (progressText) progressText.textContent = "0%";

  const logoBase64 = await cargarLogoBase64("logohaydear.jpeg");
  const logoDim = await obtenerDimensionesLogoMM(logoBase64);

  for (let i = 0; i < graficos.length; i++) {
    if (progressText) progressText.textContent = Math.round((i / graficos.length) * 100) + "%";

    const canvas = await html2canvas(graficos[i], { scale: 2, useCORS: true });
    const imgData = canvas.toDataURL("image/jpeg", 0.9);

    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();

    // 🔹 Escalar proporcional al tamaño de la página
    let imgWidth = pageWidth * 0.95; // 95% del ancho de página
    let imgHeight = (canvas.height * imgWidth) / canvas.width;

    if (imgHeight > pageHeight * 0.9) {
      imgHeight = pageHeight * 0.9;
      imgWidth = (canvas.width * imgHeight) / canvas.height;
    }

    const x = (pageWidth - imgWidth) / 2;
    const y = (pageHeight - imgHeight) / 2 + 10;

    // Logo en esquina superior izquierda
    pdf.addImage(logoBase64, "PNG", 5, 5, logoDim.w / 3, logoDim.h / 3);

    // Imagen centrada y proporcional
    pdf.addImage(imgData, "JPEG", x, y, imgWidth, imgHeight);

    if (i < graficos.length - 1) pdf.addPage();

    if (progressText) progressText.textContent = Math.round(((i + 1) / graficos.length) * 100) + "%";
    await new Promise(r => setTimeout(r, 100));
  }

  if (loader) loader.style.display = "none";
  pdf.save("dashboard.pdf");
}


// ------------------ PPT ------------------
async function exportarPPT() {
  let pptx = new PptxGenJS();
  const graficos = document.querySelectorAll(".grafico");

  const loader = document.getElementById("loaderPPT");
  const progress = document.getElementById("progressPPT");
  if (loader) loader.style.display = "block";
  if (progress) progress.textContent = "0%";

  const logoBase64 = await cargarLogoBase64("logohaydear.jpeg");
  const logoDim = await obtenerDimensionesLogoInches(logoBase64);

  for (let i = 0; i < graficos.length; i++) {
    if (progress) progress.textContent = Math.round((i / graficos.length) * 100) + "%";

    const canvas = await html2canvas(graficos[i], { scale: 2, useCORS: true });
    const imgData = canvas.toDataURL("image/png");

    const slideWidth = 10;
    const slideHeight = 5.625;

    // 🔹 Escalar proporcional al slide
    let imgWidth = slideWidth * 0.9;
    let imgHeight = (canvas.height * imgWidth) / canvas.width;

    if (imgHeight > slideHeight * 0.85) {
      imgHeight = slideHeight * 0.85;
      imgWidth = (canvas.width * imgHeight) / canvas.height;
    }

    const x = (slideWidth - imgWidth) / 2;
    const y = (slideHeight - imgHeight) / 2 + 0.3;

    let slide = pptx.addSlide();

    // Logo
    slide.addImage({
      data: logoBase64,
      x: 0.2,
      y: 0.2,
      w: logoDim.w / 3,
      h: logoDim.h / 3
    });

    // Gráfico centrado y proporcional
    slide.addImage({
      data: imgData,
      x: x,
      y: y,
      w: imgWidth,
      h: imgHeight
    });

    if (progress) progress.textContent = Math.round(((i + 1) / graficos.length) * 100) + "%";
    await new Promise(r => setTimeout(r, 100));
  }

  if (loader) loader.style.display = "none";
  pptx.writeFile({ fileName: "dashboard.pptx" });
}

</script>


</body>
</html>
