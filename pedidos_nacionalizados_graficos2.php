<?php
$conn = new mysqli("186.154.221.227:3306", "haydear_remoto", "Haydear2020", "haydear");

$ano = 2025;
$mes = 4;

$sql = "SELECT  DISTINCT
					YEAR(T4.FECHA_LEVANTE) AS ANO, 
					MONTHNAME(T4.FECHA_LEVANTE) AS MES, 
					T3.NOMBRE_IMPORTADOR, 
					T13.NOMBRE_MUNICIPIO AS PUERTO,
					T7.DOCUMENTO_TRANSPORTE_MASTER, 
					T1.NUMERO_DO, 
					T12.NOMBRE_EXPORTADOR AS PROVEEDOR, 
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
					DATE(T4.FECHA_LEVANTE) AS FECHA_LEVANTE, 
					DATE(T1.FECHA_RETIRO_TOTAL) AS 'AUTORIZACION DE RETIRO',
					DATE(T1.FECHA_PLANILLA) AS 'FECHA DE ENTREGA DE PLANILLAS',
					DATE(T1.FECHA_RETIRO_TOTAL) AS 'FECHA DE RETIRO',
					DATE(T1.FECHA_ESTIMADA_BODEGA) AS 'FECHA DE RECIBO EN BODEGA',
					T4.BULTOS AS 'NUMERO DE BULTOS',
					COUNT(DISTINCT T11.ID_DETALLE_FACTURA) AS 'NUMERO DE ITEMS',
					COUNT(DISTINCT T4.ID_FORMULARIO_DI) AS 'CANTIDAD DE DECLARACIONES',
					T10.TOTAL_FACTURA_ACTUAL AS 'VALOR FCA',
					T10.TOTAL_FACTURA AS 'VALOR FOB',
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
		AND T1.NUMERO_DO LIKE 'BAQ%'
		
		GROUP BY 
			YEAR(T4.FECHA_LEVANTE),
			MONTHNAME(T4.FECHA_LEVANTE),
			T3.NOMBRE_IMPORTADOR,
			T13.NOMBRE_MUNICIPIO,
			T7.DOCUMENTO_TRANSPORTE_MASTER,
			T1.NUMERO_DO,
			T12.NOMBRE_EXPORTADOR,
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
$por_do_indicadores = [];

while($row = $result->fetch_assoc()){
    $total_items++;  // cada fila cuenta como 1

    // ciudad
    $ciudad = $row['PUERTO'];
    $por_ciudad[$ciudad] = ($por_ciudad[$ciudad] ?? 0) + 1;

    // transporte
    $trans = $row['DOCUMENTO_TRANSPORTE_MASTER'];
    $por_transporte[$trans] = ($por_transporte[$trans] ?? 0) + 1;

    // país
    $pais = $row['PAIS_DE_PROCEDENCIA'];
    $por_pais[$pais] = ($por_pais[$pais] ?? 0) + 1;

    // indicadores de días
    $do = $row['NUMERO_DO'];
    $por_do_indicadores[$do] = [
      'DIAS NACIONALIZACION'      => is_null($row['DIAS NACIONALIZACION']) ? 0 : (int)$row['DIAS NACIONALIZACION'],
      'DIAS MERCANCIA EN TRANSITO'=> is_null($row['DIAS MERCANCIA EN TRANSITO']) ? 0 : (int)$row['DIAS MERCANCIA EN TRANSITO'],
      'DIAS ENVIO PRECOSTEO'      => is_null($row['DIAS ENVIO PRECOSTEO']) ? 0 : (int)$row['DIAS ENVIO PRECOSTEO'],
      'DIAS ENVÍO FACTURACION'    => is_null($row['DIAS ENVÍO FACTURACION']) ? 0 : (int)$row['DIAS ENVÍO FACTURACION'],
      'DIAS ENVÍO REEMBOLSO'      => is_null($row['DIAS ENVÍO REEMBOLSO']) ? 0 : (int)$row['DIAS ENVÍO REEMBOLSO'],
    ];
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


?>
<!DOCTYPE html>
<html>
<head>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/highcharts-3d.js"></script>
  <style>
    .grafico { width: 600px; height: 400px; margin: 30px auto; }
  </style>
</head>
<body>

<h2 style="text-align:center">Dashboard Importaciones <?php echo $mes."/".$ano; ?></h2>

<div id="graf1" class="grafico"></div>
<div id="graf2" class="grafico"></div>
<div id="graf3" class="grafico"></div>
<div id="graf4" class="grafico"></div>
<div id="graf5" style="width: 100%; height: 600px; margin: 0 auto"></div>

<script>
function crearColumna3D(id, titulo, categorias, valores) {
  Highcharts.chart(id, {
    chart: { type: 'column', options3d: { enabled: true, alpha: 15, beta: 15, depth: 50 } },
    title: { text: titulo },
    xAxis: { categories: categorias, labels: { rotation: -25 } },
    yAxis: { title: { text: 'Cantidad' } },
    plotOptions: { column: { depth: 25 } },
    series: [{ name: 'Registros', data: valores }]
  });
}

function crearPie3D(id, titulo, datos) {
  Highcharts.chart(id, {
    chart: { type: 'pie', options3d: { enabled: true, alpha: 45 } },
    title: { text: titulo },
    plotOptions: {
      pie: {
        innerSize: 50,
        depth: 45,
        dataLabels: { enabled: true, format: '{point.name}: {point.y}' }
      }
    },
    series: [{ name: 'Registros', data: datos }]
  });
}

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

// 1. Total global
crearPie3D("graf1", "Total Ítems", [["Ítems", <?php echo $total_items; ?>]]);

// 2. Por ciudad
crearColumna3D("graf2", "Total por Ciudad",
  <?php echo json_encode(array_keys($por_ciudad)); ?>,
  <?php echo json_encode(array_values($por_ciudad)); ?>
);

// 3. Por transporte
crearPie3D("graf3", "Total por Transporte",
  <?php echo json_encode(array_map(null, array_keys($por_transporte), array_values($por_transporte))); ?>
);

// 4. Por país
crearColumna3D("graf4", "Total por País",
  <?php echo json_encode(array_keys($por_pais)); ?>,
  <?php echo json_encode(array_values($por_pais)); ?>
);

// 5. Indicadores de días (nuevo gráfico)
crearColumnasAgrupadas3D("graf5", "Días por DO",
  <?php echo json_encode($cats_do, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($series_indicadores, JSON_UNESCAPED_UNICODE); ?>
);
</script>
</body>
</html>
