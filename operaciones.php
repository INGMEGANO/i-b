<?php 

//CAMBIOS REALIZADOS 2025-08-08 LEANDOR CASTRO
//cambio el seguro de 0.07 a 0.08

function mercanciaentransito($DO){
		$html='';
	    include ('conexion.php');
		$html .= '
		    <thead>
			<tr>
				<th>NUMERO DO</th>
				<th>PEDIDO</th>
				<th>FACTURA</th>
				<th>FECHA</th>
            	<th>TERMINO DE NEGOCIACION</th>
            	<th>MONEDA</th>
            	<th>SUBPARTIDA</th>
            	<th>PESO BRUTO</th>
            	<th>CANTIDAD</th>
            	<th>VALOR TOTAL ITEMS</th>
            	<th>CODIGO PRODUCTO</th>
				<th>NOMBRE COMERCIAL</th>
			</tr>
			</thead>
			<tbody>
			';

		$sql = "SELECT DISTINCT 
		               T1.NUMERO_DO, T11.ORDEN_COMPRA, T10.NUMERO_FACTURA, T10.FECHA_FACTURA, 
					   T10.CODIGO_CONDICION_ENTREGA, T10.CODIGO_MONEDA, T11.CODIGO_POSICION, 
					   T11.PESO_BRUTO_PRORRATEO AS PESO_NETO_PRORRATEO, T11.CANTIDAD, (T11.CANTIDAD*T11.VALOR_UNITARIO) AS VALOR_TOTAL_ITEMS,
					   T11.REFERENCIA,T11.NOMBRE_COMERCIAL
					   ,T11.ID_DETALLE_FACTURA
		FROM IMPORTACIONES T1
		INNER JOIN ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
		INNER JOIN IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
		INNER JOIN FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO
		INNER JOIN TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
		INNER JOIN EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA  = T6.ID_EMPLEADO
		INNER JOIN DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
		INNER JOIN MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
		-- INNER JOIN ACTIVIDADES_ECONOMICAS T9 ON  T3.CODIGO_ACT_ECONOMICA = T9.CODIGO_ACT_ECONOMICA
		INNER JOIN CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO
		INNER JOIN DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA
		WHERE T1.NUMERO_DO  = '$DO'  group by T10.NUMERO_FACTURA,referencia,T11.ID_DETALLE_FACTURA ORDER BY T10.NUMERO_FACTURA DESC"; ////'".$do_procesar."' group by referencia   "; //order by referencia

		if ($resultado = $mysqli->query($sql)) 
		{  
			while ($fila = $resultado->fetch_array()) 
			{

				$html .= '<tr class="item">';
            	$html .= '<td> '.($fila['NUMERO_DO']).'</td>';
                $html .= '<td> '.($fila['ORDEN_COMPRA']).'</td>';
                $html .= '<td> '.($fila['NUMERO_FACTURA']).'</td>';
                $html .= '<td> '.($fila['FECHA_FACTURA']).'</td>';
                $html .= '<td> '.($fila['CODIGO_CONDICION_ENTREGA']).'</td>';
                $html .= '<td> '.($fila['CODIGO_MONEDA']).'</td>';
                $html .= '<td> '.($fila['CODIGO_POSICION']).'</td>';
                $html .= '<td> '.number_format(($fila['PESO_NETO_PRORRATEO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['CANTIDAD']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VALOR_TOTAL_ITEMS']),2,',', '.').'</td>';
                $html .= '<td> '.($fila['REFERENCIA']).'</td>';
                $html .= '<td> '.($fila['NOMBRE_COMERCIAL']).'</td>';
            	$html .= '</tr">';
			}
		}
        $html .= '</tbody>';

        return $html;
		//echo $html;

		mysqli_free_result($resultado);
		$resultado->free();

		$mysqli->close();
}



function reembolso($DO){
		$html='';
	    include ('conexion.php');

		$html .= '
		    <thead>
			<tr>
				<th>ORDEN DE COMPRA</th>
				<th>DOCUMENTO DE TRANSPORTE</th>
				<th>FECHA</th>
				<th>FACTURA</th>
            	<th>FECHA</th>
            	<th>TERMINO</th>
            	<th>MONEDA</th>
            	<th>REFERENCIA</th>
            	<th>CANTIDAD DAV</th>
            	<th>VR. UNITARIO</th>
            	<th>VR. TOTAL</th>
				
				<th>SUMADOS AL NETO</th>
				<th>EXW</th>
				<th>FOB</th>
				<th>ACEPTACION</th>
				<th>FECHA</th>
				<th>STICKER</th>
				<th>FECHA</th>
				<th>LEVANTE</th>
				<th>FECHA</th>
				<th>PROVEEDOR</th>
			</tr>
			</thead>
			<tbody>
			';
			//<th>OTROS FOB (GASTO INLAND // FREIGHT PROVEEDOR)</th>

		
		$sql = "SELECT DISTINCT T11.ORDEN_COMPRA, T7.DOCUMENTO_TRANSPORTE_MASTER, T7.FECHA_DOC_TRANS, T10.NUMERO_FACTURA, T10.FECHA_FACTURA,
					 T10.CODIGO_CONDICION_ENTREGA AS TERMINO, T10.CODIGO_MONEDA AS MONEDA, T11.REFERENCIA,
					T11.CANTIDAD, T11.VALOR_UNITARIO , ROUND((T11.CANTIDAD*T11.VALOR_UNITARIO),2) AS VALOR_TOTAL_ITEMS,
					T11.SUM_NETO_PRORRATEO AS SUMADOS_AL_NETO, 
					T11.EXW_PRORRATEO AS EXW,
					T10.EXW_PRORRATEO AS OTROS_FOB, ROUND((T11.CANTIDAD*T11.VALOR_UNITARIO) + T11.SUM_NETO_PRORRATEO+ T11.EXW_PRORRATEO ,2) AS FOB,
					T4.NUMERO_ACEPTACION, T4.FECHA_ACEPTACION, T4.NUMERO_STICKER, T4.FECHA_STICKER, T4.NUMERO_LEVANTE, T4.FECHA_LEVANTE,
					T12.NOMBRE_EXPORTADOR, T10.ID_EXPORTADOR,T11.ID_DETALLE_FACTURA
		FROM IMPORTACIONES T1
		INNER JOIN ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
		INNER JOIN IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
		INNER JOIN FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO
		INNER JOIN TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
		INNER JOIN EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA  = T6.ID_EMPLEADO
		INNER JOIN DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
		INNER JOIN MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
		-- INNER JOIN ACTIVIDADES_ECONOMICAS T9 ON  T3.CODIGO_ACT_ECONOMICA = T9.CODIGO_ACT_ECONOMICA
		INNER JOIN CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO AND T4.ID_CABEZA_FACTURA = T10.ID_CABEZA_FACTURA
		INNER JOIN DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA AND (T11.CODIGO_POSICION = T4.CODIGO_POSICION OR T11.CANTIDAD = T4.CANTIDAD OR T4.ID_FORMULARIO_DI = T11.ID_FORMULARIO_DI)
		INNER JOIN EXPORTADORES T12 ON T10.ID_EXPORTADOR = T12.ID_EXPORTADOR
		WHERE T1.NUMERO_DO  = '$DO' group by T10.NUMERO_FACTURA,referencia,t11.codigo_posicion,T11.ID_DETALLE_FACTURA ORDER BY T10.NUMERO_FACTURA DESC"; 

		// ROUND(((T11.CANTIDAD*T11.VALOR_UNITARIO) + T10.EXW_PRORRATEO),2) AS FOB

		if ($resultado = $mysqli->query($sql)) 
		{  
			while ($fila = $resultado->fetch_array()) 
			{

				$html .= '<tr class="item">';
            	$html .= '<td> '.($fila['ORDEN_COMPRA']).'</td>';
                $html .= '<td> '.($fila['DOCUMENTO_TRANSPORTE_MASTER']).'</td>';
                $html .= '<td> '.($fila['FECHA_DOC_TRANS']).'</td>';
                $html .= '<td> '.($fila['NUMERO_FACTURA']).'</td>';
                $html .= '<td> '.($fila['FECHA_FACTURA']).'</td>';
                $html .= '<td> '.($fila['TERMINO']).'</td>';
                $html .= '<td> '.($fila['MONEDA']).'</td>';
                $html .= '<td> '.($fila['REFERENCIA']).'</td>';
                $html .= '<td> '.number_format(($fila['CANTIDAD']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VALOR_UNITARIO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VALOR_TOTAL_ITEMS']),2,',', '.').'</td>';
                //$html .= '<td> '.number_format(($fila['OTROS_FOB']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['SUMADOS_AL_NETO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['EXW']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['FOB']),2,',', '.').'</td>';
                $html .= '<td> '.($fila['NUMERO_ACEPTACION']).'</td>';
                $html .= '<td> '.($fila['FECHA_ACEPTACION']).'</td>';
                $html .= '<td> '.($fila['NUMERO_STICKER']).'</td>';
                $html .= '<td> '.($fila['FECHA_STICKER']).'</td>';
                $html .= '<td> '.($fila['NUMERO_LEVANTE']).'</td>';
                $html .= '<td> '.($fila['FECHA_LEVANTE']).'</td>';
                $html .= '<td> '.($fila['NOMBRE_EXPORTADOR']).'</td>';
            	$html .= '</tr">';
			}
		}
        $html .= '</tbody>';

        return $html;
		//echo $html;

		mysqli_free_result($resultado);
		$resultado->free();

		$mysqli->close();
}


function precosteo($DO){
		$html='';
	    include ('conexion.php');
		$html .= '
		    <thead>
			<tr>
				<th>ORDEN DE COMPRA</th>
				<th>DOCUMENTO DE TRANSPORTE</th>
				<th>FECHA</th>
				<th>FACTURA</th>
            	<th>FECHA</th>
            	<th>FORMA DE PAGO</th>
            	<th>TERMNO</th>
            	<th>SUBPARTIDA</th>
            	<th>PRODUCTO DAV</th>
            	<th>REFERENCIA</th>
            	<th>PESO BRUTO</th>
				<th>UNIDAD COMERCIAL DAV</th>
				<th>CANTIDAD DAV</th>
				<th>VR. UNITARIO</th>
				<th>FOB</th>
				<th>SUMADOS AL NETO</th>
				<th>EXW</th>
				<th>FLETE</th>
				<th>SEGURO</th>
				<th>OTROS</th>
				<th>TOTAL ADUANA</th>
				<th>TRM</th>
				<th>BASE ARANCEL</th>
				<th>% ARANCEL</th>
				<th>ARANCEL</th>
				<th>GASTOS AGENCIA</th>
				<th>TRANSPORTE</th>
				<th>RECONOCIMIENTO</th>
				<th>FLETE PESOS</th>
				<th>GASTOS TOTAL PESOS</th>
				<th>VR. MERCANCIA</th>
				<th>COSTO TOTAL</th>

			</tr>
			</thead>
			<tbody>
			';

		$sql = "SELECT DISTINCT T11.ORDEN_COMPRA, T7.DOCUMENTO_TRANSPORTE_MASTER, T7.FECHA_DOC_TRANS, T10.NUMERO_FACTURA, T10.FECHA_FACTURA,
					 T11.CODIGO_FORMA_PAGO, T10.CODIGO_CONDICION_ENTREGA AS TERMINO, T11.CODIGO_POSICION, T11.NOMBRE_COMERCIAL,
					 T11.REFERENCIA, T11.PESO_BRUTO_PRORRATEO, T11.CODIGO_UNIDAD_CCIAL_DIAN, T11.CANTIDAD, 
					 ROUND(T11.VALOR_UNITARIO,2) AS VALOR_UNITARIO,
					 T11.TOTAL_ITEM  AS FOB,
					 T11.SUM_NETO_PRORRATEO AS SUMADOS_AL_NETO, 
					 T11.EXW_PRORRATEO AS EXW,
					 ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2) AS FLETE_CALCULADO , 
					 ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2) AS VALOR_SEGUROS,
					 -- T4.VALOR_SEGUROS,
					 ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2) AS OTROS, 
					 (T11.TOTAL_ITEM+T11.SUM_NETO_PRORRATEO+T11.EXW_PRORRATEO+ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)) AS TOTAL_ADUANA, 
					 T2.TRM,
					 ROUND((T11.TOTAL_ITEM+T10.SUMADOS_NETO_US+T11.EXW_PRORRATEO+ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))*(4120),2) AS BASE_ARANCEL,
					 
					 --(((T11.TOTAL_ITEM+T11.SUM_NETO_PRORRATEO+T11.EXW_PRORRATEO+ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.07/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))) * T2.TRM) AS BASE_ARANCEL,
					 
					 T4.PORCENTAJE_ARANCEL AS POR_ARANCEL,
					  (ROUND((T11.TOTAL_ITEM+T10.SUMADOS_NETO_US+T11.EXW_PRORRATEO+ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))*T2.TRM,2)*(T4.PORCENTAJE_ARANCEL/100)) AS ARANCEL,
					
					 --((((T11.TOTAL_ITEM+T11.SUM_NETO_PRORRATEO+T11.EXW_PRORRATEO+ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.07/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))) * T2.TRM) *(T4.PORCENTAJE_ARANCEL/100)) AS ARANCEL,
					
					
					 0 AS GASTOS_AGENCIA, 0 AS TRANSPORTE, 0 AS RECONOCIMIENTO,
					 ROUND(ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)*T2.TRM,2) AS FLETE_PESOS,
					 

					 (((ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))*T2.TRM)) AS GASTOS_TOTAL_PESOS, 

					 ROUND((T11.TOTAL_ITEM+T10.SUMADOS_NETO_US+T11.EXW_PRORRATEO)*T2.TRM,2) AS VR_MERCANCIA,
					 ROUND((((ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))*T2.TRM)+ROUND(ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.08/100),2)*T2.TRM,2)+0+0+0+0)+(((T11.TOTAL_ITEM+T10.SUMADOS_NETO_US+T11.EXW_PRORRATEO)*T2.TRM)),2) AS COSTO_TOTAL
					 ,T11.ID_DETALLE_FACTURA
	
		FROM IMPORTACIONES T1
		INNER JOIN ESTADOS_DO T2 ON T1.NUMERO_DO = T2.NUMERO_DO
		INNER JOIN IMPORTADORES T3 ON T2.ID_IMPORTADOR = T3.ID_IMPORTADOR
		INNER JOIN FORMULARIOS_DIS T4 ON T1.NUMERO_DO = T4.NUMERO_DO  
		INNER JOIN TIPOS_DECLARACION T5 ON T4.CODIGO_TIPO_DECLARACION = T5.CODIGO_TIPO_DECLARACION
		INNER JOIN EMPLEADOS T6 ON T2.ID_EMPLEADO_DIGITA  = T6.ID_EMPLEADO
		INNER JOIN DOCUMENTOS_TRASPORTE T7 ON T1.NUMERO_DO = T7.NUMERO_DO
		INNER JOIN MEDIOS_TRASPORTE T8 ON T7.CODIGO_MEDIO_TRANS = T8.CODIGO_MEDIO_TRANS
		-- INNER JOIN ACTIVIDADES_ECONOMICAS T9 ON  T3.CODIGO_ACT_ECONOMICA = T9.CODIGO_ACT_ECONOMICA
		INNER JOIN CABEZA_FACTURAS T10 ON T1.NUMERO_DO = T10.NUMERO_DO AND T4.ID_CABEZA_FACTURA = T10.ID_CABEZA_FACTURA
		INNER JOIN DETALLES_FACTURAS T11 ON T10.ID_CABEZA_FACTURA = T11.ID_CABEZA_FACTURA AND ( T4.ID_FORMULARIO_DI = T11.ID_FORMULARIO_DI)
		INNER JOIN EXPORTADORES T12 ON T10.ID_EXPORTADOR = T12.ID_EXPORTADOR
		WHERE T1.NUMERO_DO  = '$DO' group by T10.NUMERO_FACTURA,referencia,t11.codigo_posicion,T11.ID_DETALLE_FACTURA ORDER BY T10.NUMERO_FACTURA DESC"; 

		// ROUND(((ROUND((T7.FLETE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2)+ROUND((T7.GASTOS_EMBARQUE/T7.PESO_BRUTO)* T11.PESO_BRUTO_PRORRATEO,2))*T2.TRM)+ROUND(ROUND((T11.TOTAL_ITEM + T11.SUM_NETO_PRORRATEO + T11.EXW_PRORRATEO) * (0.07/100),2)*T2.TRM,2)+0+0+0+0,2) AS GASTOS_TOTAL_PESOS

		if ($resultado = $mysqli->query($sql)) 
		{  
			while ($fila = $resultado->fetch_array()) 
			{
				$calculo_arancel=0;
				$calculo_GASTOS_TOTAL_PESOS=0;

				$calculo_arancel = round($fila['ARANCEL']/1000);
				$calculo_arancel = $calculo_arancel*1000;

				$calculo_GASTOS_TOTAL_PESOS = $fila['GASTOS_TOTAL_PESOS'] +	$calculo_arancel;


				$html .= '<tr class="item">';
            	$html .= '<td> '.($fila['ORDEN_COMPRA']).'</td>';
                $html .= '<td> '.($fila['DOCUMENTO_TRANSPORTE_MASTER']).'</td>';
                $html .= '<td> '.($fila['FECHA_DOC_TRANS']).'</td>';
                $html .= '<td> '.($fila['NUMERO_FACTURA']).'</td>';
                $html .= '<td> '.($fila['FECHA_FACTURA']).'</td>';
                $html .= '<td> '.($fila['CODIGO_FORMA_PAGO']).'</td>';
                $html .= '<td> '.($fila['TERMINO']).'</td>';
                $html .= '<td> '.($fila['CODIGO_POSICION']).'</td>';
                $html .= '<td> '.($fila['NOMBRE_COMERCIAL']).'</td>';
                $html .= '<td> '.($fila['REFERENCIA']).'</td>';
                $html .= '<td> '.number_format(($fila['PESO_BRUTO_PRORRATEO']),2,',', '.').'</td>';
                $html .= '<td> '.($fila['CODIGO_UNIDAD_CCIAL_DIAN']).'</td>';
                $html .= '<td> '.number_format(($fila['CANTIDAD']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VALOR_UNITARIO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['FOB']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['SUMADOS_AL_NETO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['EXW']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['FLETE_CALCULADO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VALOR_SEGUROS']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['OTROS']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['TOTAL_ADUANA']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['TRM']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['BASE_ARANCEL']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['POR_ARANCEL']),2,',', '.').' % </td>';
                $html .= '<td> '.number_format(($calculo_arancel),2,',', '.').'</td>';
				//$html .= '<td> '.number_format(($fila['ARANCEL']),2,',', '.').'</td>';
				$html .= '<td> '.number_format(($fila['GASTOS_AGENCIA']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['TRANSPORTE']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['RECONOCIMIENTO']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['FLETE_PESOS']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($calculo_GASTOS_TOTAL_PESOS),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['VR_MERCANCIA']),2,',', '.').'</td>';
                $html .= '<td> '.number_format(($fila['COSTO_TOTAL']),2,',', '.').'</td>';

            	$html .= '</tr">';
			}
		}
        $html .= '</tbody>';

        return $html;
		//echo $html;

		mysqli_free_result($resultado);
		$resultado->free();

		$mysqli->close();
}

function pedidos_nacionalizados($DO = null, $ano = null, $mes = null, $importador = null, $exportando = null, $mysqli = null, $conn_cumplimientos = null) {
    $html = '';

    // Si no se pasaron conexiones, las incluimos (solo una vez)
    $created_mysqli = false;
    $created_cumpl = false;
    if ($mysqli === null) {
        require_once 'conexion.php'; // define $mysqli (persistente)
        $created_mysqli = true;
    }
    if ($conn_cumplimientos === null) {
        require_once 'conexion_cumplimientos.php'; // define $conn_cumplimientos
        $created_cumpl = true;
    }

    // Encabezados (sin tocar)
    $html .= '
        <thead>
        <tr>
            <th>ANO</th>
            <th>MES</th>
            <th>NOMBRE_IMPORTADOR</th>
            <th>PUERTO</th>
            <th>DOCUMENTO_TRANSPORTE_MASTER</th>
            <th>NUMERO_DO</th>
            <th>NOMBRE_MEDIO_TRANS</th>
            <th>PROVEEDOR</th>
            <th>PAIS_DE_PROCEDENCIA</th>
            <th>RECIBO PEDIDO DE IMP</th>
            <th>SOLICITUD DE ANTICIPOS</th>
            <th>RECIBO DE ANTICIPOS</th>
            <th>FECHAS FACTURA (S) COMERCIAL (ES) OK</th>
            <th>FECHA DE LIBERACION</th>
            <th>FECHA DOCUMENTOS OK CLIENTE</th>
            <th>FECHA DE ARRIBO</th>
            <th>FECHA INICIO RECONOCIMIENTO MERCANCIAS</th>
            <th>FECHA FIN RECONOCIMIENTO MERCANCIAS</th>
            <th>FECHA INSPECCIÓN ADUANERA</th>
            <th>FECHA_ACEPTACION</th>
            <th>FECHA DE PAGO</th>
            <th>FECHA_LEVANTE</th>
            <th>AUTORIZACION DE RETIRO</th>
            <th>FECHA DE ENTREGA DE PLANILLAS</th>
            <th>FECHA DE RETIRO</th>
            <th>FECHA DE RECIBO EN BODEGA</th>
            <th>NUMERO DE BULTOS</th>
            <th>NUMERO DE ITEMS</th>
            <th>CANTIDAD DE DECLARACIONES</th>
            <th>VALOR FCA</th>
            <th>VALOR FOB</th>
            <th>VALOR CIF</th>
            <th>VALOR CIF PESOS</th>
            <th>TOTAL ARANCEL</th>
            <th>TOTAL IVA</th>
            <th>TOTAL TRIBUTOS</th>
            <th>FECHA MERCANCIA EN TRANSITO</th>
            <th>FECHA DE PRECOSTEO</th>
            <th>FECHA RECEPCION DE FACTURACION</th>
            <th>FECHA DE REEMBOLSO</th>
            <th>OBSERVACIONES</th>
            <th>DIAS NACIONALIZACION</th>
            <th>DIAS MERCANCIA EN TRANSITO</th>
            <th>DIAS ENVIO PRECOSTEO</th>
            <th>DIAS ENVÍO FACTURACION</th>
            <th>DIAS ENVÍO REEMBOLSO</th>
            <th>CUMPLIO NACIONALIZACION</th>
            <th>CUMPLIO MERCANCIA EN TRANSITO</th>
            <th>CUMPLIO PRECOSTEO</th>
            <th>CUMPLIO FACTURACION</th>
            <th>CUMPLIO REEMBOLSO</th>
        </tr>
        </thead>
    ';

    // --- Sanitizamos/escapamos parámetros para usar en el SQL (no cambiamos lógica)
    $ano_esc = $mysqli->real_escape_string($ano);
    $mes_esc = $mysqli->real_escape_string($mes);
    $importador_esc = $mysqli->real_escape_string($importador);

    // --- Tu SQL original; uso heredoc y variables escapadas
    $sql = <<<SQL
SELECT DISTINCT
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
    ((DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) + 1)
        - ((WEEK(DATE(T4.FECHA_ACEPTACION)) - WEEK(DATE(T1.FECHA_FIN_RECONOCIMIENTO))) * 2
        + (CASE WHEN WEEKDAY(T1.FECHA_FIN_RECONOCIMIENTO) = 6 THEN 1 ELSE 0 END)
        + (CASE WHEN WEEKDAY(T4.FECHA_ACEPTACION) = 5 THEN 1 ELSE 0 END)
    )) AS `DIAS NACIONALIZACION`,
    DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS MERCANCIA EN TRANSITO',
    DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS ENVIO PRECOSTEO',
    (
  DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(MAX(T4.FECHA_LEVANTE))) + 1
  - (FLOOR((DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(MAX(T4.FECHA_LEVANTE)))
     + WEEKDAY(DATE(MAX(T4.FECHA_LEVANTE)))) / 7) * 2)
  - CASE WHEN WEEKDAY(DATE(MAX(T4.FECHA_LEVANTE)) ) = 5 THEN 1 ELSE 0 END
  - CASE WHEN WEEKDAY(DATE(T1.FECHA_FACTURA)) = 6 THEN 1 ELSE 0 END
) AS `DIAS ENVÍO FACTURACION`,
    DATEDIFF(DATE(T1.FECHA_FACTURA), DATE(T4.FECHA_LEVANTE)) AS 'DIAS ENVÍO REEMBOLSO',
    CASE WHEN DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 5 THEN 'SI CUMPLE' ELSE 'NO CUMPLE' END AS `CUMPLIO NACIONALIZACION`,
    CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS `CUMPLIO MERCANCIA EN TRANSITO`,
    CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS `CUMPLIO PRECOSTEO`,
    CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS `CUMPLIO FACTURACION`,
    CASE WHEN DATEDIFF(DATE(T1.FECHA_FIN_RECONOCIMIENTO), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) <= 2 THEN 'SI' ELSE 'NO' END AS `CUMPLIO REEMBOLSO`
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
WHERE YEAR(T4.FECHA_LEVANTE) = '{$ano_esc}'
  AND MONTH(T4.FECHA_LEVANTE) = '{$mes_esc}'
  AND T3.NOMBRE_IMPORTADOR LIKE '{$importador_esc}%'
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
    DATE(T1.FECHA_RECEPCION_FACTURACION)
ORDER BY T1.NUMERO_DO ASC
SQL;

    // Ejecutar consulta principal
    $rows = [];
    //var_dump($sql);exit();
    if ($resultado = $mysqli->query($sql)) {
        while ($fila = $resultado->fetch_assoc()) {
            $rows[] = $fila;
        }
        $resultado->free();
    } else {
        // en caso de error devolvemos mensaje mínimo (no rompemos)
        error_log("SQL error en pedidos_nacionalizados: " . $mysqli->error);
        if ($created_mysqli) $mysqli->close();
        if ($created_cumpl) $conn_cumplimientos->close();
        return '<tbody></tbody>';
    }

    // Si no hay filas, retornamos tabla vacía
    if (empty($rows)) {
        if ($created_mysqli) $mysqli->close();
        if ($created_cumpl) $conn_cumplimientos->close();
        return '<tbody></tbody>';
    }

    // Recolectar todos los NUMERO_DO para hacer una sola consulta a "cumplimientos"
    $dos = array_map(function($r){ return $r['NUMERO_DO']; }, $rows);
    // escapamos y construimos IN(...)
    $dos_esc = array_map(function($d) use ($conn_cumplimientos) {
        return "'" . $conn_cumplimientos->real_escape_string($d) . "'";
    }, array_values(array_unique($dos)));
    $cumpl_map = [];
    if (!empty($dos_esc)) {
        $in_list = implode(',', $dos_esc);
        $sql_cumpl = "SELECT numero_do, fecha_reembolso, fecha_merca_transito, fecha_precosteo, observaciones, cumplio_nac,
            cumplio_merca_transito, cumplio_precosteo, cumplio_facturacion, cumplio_reembolso,
            dias_merca, dias_precosteo, dias_reembolso
            FROM cumplimientos
            WHERE numero_do IN ({$in_list})";
        if ($res = $conn_cumplimientos->query($sql_cumpl)) {
            while ($crow = $res->fetch_assoc()) {
                $cumpl_map[$crow['numero_do']] = $crow;
            }
            $res->free();
        } else {
            // log error pero seguimos (se mantendrá vacío el map y se usarán valores por defecto)
            error_log("SQL cumplimientos error: " . $conn_cumplimientos->error);
        }
    }

    // --- Construyo el tbody usando $rows y los datos de $cumpl_map (misma lógica)
    $html .= '<tbody>';
    foreach ($rows as $fila) {
        $numero_do = $fila['NUMERO_DO'];
        $fila_reemb = $cumpl_map[$numero_do] ?? [];

        $fecha_reembolso      = $fila_reemb['fecha_reembolso'] ?? "";
        $fecha_merca_transito = $fila_reemb['fecha_merca_transito'] ?? "";
        $fecha_precosteo      = $fila_reemb['fecha_precosteo'] ?? "";
        $observaciones        = $fila_reemb['observaciones'] ?? "";
        $cumplio_nac          = $fila_reemb['cumplio_nac'] ?? "";
        $cumplio_merca_transito = $fila_reemb['cumplio_merca_transito'] ?? "";
        $cumplio_precosteo    = $fila_reemb['cumplio_precosteo'] ?? "";
        $cumplio_facturacion    = $fila_reemb['cumplio_facturacion'] ?? "";
        $cumplio_reembolso    = $fila_reemb['cumplio_reembolso'] ?? "";
        $dias_merca    = $fila_reemb['dias_merca'] ?? "";
        $dias_precosteo    = $fila_reemb['dias_precosteo'] ?? "";
        $dias_reembolso    = $fila_reemb['dias_reembolso'] ?? "";

        $html .= '<tr class="item" data-id="' . $fila['NUMERO_DO'] . '" >';
        $html .= '<td>' . $fila['ANO'] . '</td>';
        $html .= '<td>' . $fila['MES'] . '</td>';
        $html .= '<td>' . $fila['NOMBRE_IMPORTADOR'] . '</td>';
        $html .= '<td>' . $fila['PUERTO'] . '</td>';
        $html .= '<td>' . $fila['DOCUMENTO_TRANSPORTE_MASTER'] . '</td>';
        $html .= '<td>' . $fila['NUMERO_DO'] . '</td>';
        $html .= '<td>' . $fila['NOMBRE_MEDIO_TRANS'] . '</td>';
        $html .= '<td>' . $fila['PROVEEDOR'] . '</td>';
        $html .= '<td>' . $fila['PAIS_DE_PROCEDENCIA'] . '</td>';
        $html .= '<td>' . $fila['RECIBO PEDIDO DE IMP'] . '</td>';
        $html .= '<td>' . $fila['SOLICITUD DE ANTICIPOS'] . '</td>';
        $html .= '<td>' . $fila['RECIBO DE ANTICIPOS'] . '</td>';
        $html .= '<td>' . $fila['FECHAS FACTURA (S) COMERCIAL (ES) OK'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE LIBERACION '] . '</td>';
        $html .= '<td>' . $fila['FECHA DOCUMENTOS OK CLIENTE'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE ARRIBO'] . '</td>';
        $html .= '<td>' . $fila['FECHA INICIO RECONOCIMIENTO MERCANCIAS'] . '</td>';
        $html .= '<td>' . $fila['FECHA FIN RECONOCIMIENTO MERCANCIAS'] . '</td>';
        $html .= '<td>' . $fila['FECHA INSPECCIÓN ADUANERA'] . '</td>';
        $html .= '<td class="fecha-aceptacion">' . $fila['FECHA_ACEPTACION'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE PAGO'] . '</td>';
        $html .= '<td class="fecha-levante">' . $fila['FECHA_LEVANTE'] . '</td>';
        $html .= '<td>' . $fila['AUTORIZACION DE RETIRO'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE ENTREGA DE PLANILLAS'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE RETIRO'] . '</td>';
        $html .= '<td>' . $fila['FECHA DE RECIBO EN BODEGA'] . '</td>';
        $html .= '<td>' . $fila['NUMERO DE BULTOS'] . '</td>';
        $html .= '<td>' . $fila['NUMERO DE ITEMS'] . '</td>';
        $html .= '<td>' . $fila['CANTIDAD DE DECLARACIONES'] . '</td>';
        $html .= '<td>$' . number_format($fila['VALOR FCA'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['VALOR FOB'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['VALOR CIF'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['VALOR CIF PESOS'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['TOTAL ARANCEL'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['TOTAL IVA'], 2, ',', '.') . '</td>';
        $html .= '<td>$' . number_format($fila['TOTAL TRIBUTOS'], 2, ',', '.') . '</td>';

        // FECHA MERCA EN TRANSITO (editable o no)
        if ($exportando) {
            $html .= '<td>' . $fecha_merca_transito . '</td>';
        } else {
            $html .= '<td><input type="date" class="fecha-merca-transito" data-id="' . $fila['NUMERO_DO'] . '" data-fecha-fin-recon="' . ($fila['FECHA FIN RECONOCIMIENTO MERCANCIAS'] ?? '') . '" value="' . $fecha_merca_transito . '" name="fecha_merca_transito"></td>';
        }

        // FECHA PRECOSTEO
        if ($exportando) {
            $html .= '<td>' . $fecha_precosteo . '</td>';
        } else {
            $html .= '<td><input type="date" class="fecha-precosteo" data-id="' . $fila['NUMERO_DO'] . '" data-fecha-aceptacion="' . ($fila['FECHA_ACEPTACION'] ?? '') . '" value="' . $fecha_precosteo . '" name="fecha_precosteo"></td>';
        }

        $html .= '<td class="fecha-facturacion">' . $fila['FECHA RECEPCION DE FACTURACION'] . '</td>';

        if ($exportando) {
            $html .= '<td>' . $fecha_reembolso . '</td>';
        } else {
            $html .= '<td><input type="date" class="fecha-reembolso" data-fecha-levante="' . ($fila['FECHA_LEVANTE'] ?? '') . '" value="' . $fecha_reembolso . '" name="fecha_reembolso_digitada"></td>';
        }

        if ($exportando) {
            $html .= '<td>' . htmlspecialchars($observaciones) . '</td>';
        } else {
            $html .= '<td><input type="text" class="observaciones" data-id="' . $fila['NUMERO_DO'] . '" value="' . htmlspecialchars($observaciones) . '" name="observaciones"></td>';
        }

        // Cálculos de días y cumplimientos (se mantiene la lógica original)
        $dias_nacionalizacion = "";
        $cumplio_nacionalizacion = "";
        if (!empty($fila['FECHA_ACEPTACION']) && !empty($fila['FECHA FIN RECONOCIMIENTO MERCANCIAS'])) {
            $fechaAceptacion = new DateTime($fila['FECHA_ACEPTACION']);
            $fechanacionalizacion = new DateTime($fila['FECHA FIN RECONOCIMIENTO MERCANCIAS']);
            $diff = $fechaAceptacion->diff($fechanacionalizacion)->days;
            $dias_nacionalizacion = $diff;
            $cumplio_nacionalizacion = ($diff <= 5) ? "SI CUMPLE" : "NO CUMPLE";
        }
        $html .= '<td class="dias-nac" style="color:' . ($cumplio_nacionalizacion == "SI CUMPLE" ? "green" : ($cumplio_nacionalizacion == "NO CUMPLE" ? "red" : "black")) . '">' . $dias_nacionalizacion . '</td>';

        $html .= '<td class="dias-merca" style="color:' . ($cumplio_merca_transito == "SI CUMPLE" ? "green" : ($cumplio_merca_transito == "NO CUMPLE" ? "red" : "black")) . '">' . htmlspecialchars($dias_merca) . '</td>';

        $html .= '<td class="dias-precosteo" style="color:' . ($cumplio_precosteo == "SI CUMPLE" ? "green" : ($cumplio_precosteo == "NO CUMPLE" ? "red" : "black")) . '">' . htmlspecialchars($dias_precosteo) . '</td>';

        $dias_facturacion = "";
        $cumplio_facturacion = "";

        if (!function_exists('festivosColombia')) {
            function festivosColombia($anio) {
                $festivos = [];

                // Fijos
                $festivos[] = "$anio-01-01";
                $festivos[] = "$anio-05-01";
                $festivos[] = "$anio-07-20";
                $festivos[] = "$anio-08-07";
                $festivos[] = "$anio-12-08";
                $festivos[] = "$anio-12-25";

                // Pascua
                $pascua = easter_date($anio);
                $festivos[] = date('Y-m-d', strtotime('-3 days', $pascua));
                $festivos[] = date('Y-m-d', strtotime('-2 days', $pascua));

                // Ley Emiliani
                $emiliani = [
                    "$anio-01-06", "$anio-03-19", "$anio-06-29",
                    "$anio-08-15", "$anio-10-12", "$anio-11-01",
                    "$anio-11-11"
                ];

                foreach ($emiliani as $fecha) {
                    $festivos[] = date('Y-m-d', strtotime("next monday", strtotime($fecha)));
                }

                return array_unique($festivos);
            }
        }

        if (!function_exists('diasHabilesColombia')) {
            function diasHabilesColombia($fechaInicio, $fechaFin) {

                $inicio = new DateTime($fechaInicio);
                $fin = new DateTime($fechaFin);

                if ($inicio >= $fin) return 0;

                $festivos = array_merge(
                    festivosColombia($inicio->format('Y')),
                    festivosColombia($fin->format('Y'))
                );

                // empezar desde el día siguiente
                $inicio->modify('+1 day');

                $diasHabiles = 0;
                $periodo = new DatePeriod(
                    $inicio,
                    new DateInterval('P1D'),
                    $fin->modify('+1 day')
                );

                foreach ($periodo as $fecha) {
                    $diaSemana = $fecha->format('N'); // 1=lun ... 7=dom
                    $fechaStr = $fecha->format('Y-m-d');

                    if ($diaSemana < 6 && !in_array($fechaStr, $festivos)) {
                        $diasHabiles++;
                    }
                }

                return $diasHabiles;
            }
        }



        if (!empty($fila['FECHA_LEVANTE']) && !empty($fila['FECHA RECEPCION DE FACTURACION'])) {

            $dias_facturacion = diasHabilesColombia(
                $fila['FECHA_LEVANTE'],
                $fila['FECHA RECEPCION DE FACTURACION']
            );

            $cumplio_facturacion = ($dias_facturacion <= 2)
                ? "SI CUMPLE"
                : "NO CUMPLE";
        }
        
        $html .= '<td class="dias-facturacion" style="color:' . ($cumplio_facturacion == "SI CUMPLE" ? "green" : ($cumplio_facturacion == "NO CUMPLE" ? "red" : "black")) . '">' . $dias_facturacion . '</td>';

        $html .= '<td class="dias-reembolso" style="color:' . ($cumplio_reembolso == "SI CUMPLE" ? "green" : ($cumplio_reembolso == "NO CUMPLE" ? "red" : "black")) . '">' . htmlspecialchars($dias_reembolso) . '</td>';

        $html .= '<td class="cumplio-nacionalizacion" style="color:' . ($cumplio_nacionalizacion == "SI CUMPLE" ? "green" : ($cumplio_nacionalizacion == "NO CUMPLE" ? "red" : "black")) . '">' . $cumplio_nacionalizacion . '</td>';

        $html .= '<td class="cumplio-merca-transito" style="color:' . ($cumplio_merca_transito == "SI CUMPLE" ? "green" : ($cumplio_merca_transito == "NO CUMPLE" ? "red" : "black")) . '">' . $cumplio_merca_transito . '</td>';

        $html .= '<td class="cumplio-precosteo" style="color:' . ($cumplio_precosteo == "SI CUMPLE" ? "green" : ($cumplio_precosteo == "NO CUMPLE" ? "red" : "black")) . '">' . $cumplio_precosteo . '</td>';

        $html .= '<td class="cumplio-facturacion" style="color:' . ($cumplio_facturacion == "SI CUMPLE" ? "green" : ($cumplio_facturacion == "NO CUMPLE" ? "red" : "black")) . '">' . $cumplio_facturacion . '</td>';

        $html .= '<td class="cumplio-reembolso" style="color:' . ($cumplio_reembolso == "SI CUMPLE" ? "green" : ($cumplio_reembolso == "NO CUMPLE" ? "red" : "black")) . '">' . $cumplio_reembolso . '</td>';

        $html .= '</tr>';
    }
    $html .= '</tbody>';

    // Liberar/ Cerrar conexiones SOLO si las creó la función
    if ($created_mysqli) {
        $mysqli->close();
    }
    if ($created_cumpl) {
        $conn_cumplimientos->close();
    }

    return $html;
}


function pedidos_nacionalizados_graficos ($DO = null,$ano = null,$mes = null){

	include ('conexion.php');

	$sql = "SELECT  DISTINCT
			YEAR(T4.FECHA_LEVANTE) AS ANO, 
			MONTHNAME(T4.FECHA_LEVANTE) AS MES, 
			T3.NOMBRE_IMPORTADOR, 
			T13.NOMBRE_MUNICIPIO AS PUERTO,
			T7.DOCUMENTO_TRANSPORTE_MASTER, 
			T1.NUMERO_DO, 
			T12.NOMBRE_EXPORTADOR AS PROVEEDOR, 
			T14.NOMBRE_PAIS  AS PAIS_DE_PROCEDENCIA,
			T2.FECHA_APERTURA AS 'RECIBO PEDIDO DE IMP', 
			'SOLICITUD DE ANTICIPOS', 
			'RECIBO DE ANTICIPOS', 
			T1.FECHA_FACTURAS_OK AS 'FECHAS FACTURA (S) COMERCIAL (ES) OK',
			T1.FECHA_LIBERACION AS 'FECHA DE LIBERACION ', 
			DATE(T1.FECHA_DOCS_OK) AS `FECHA DOCUMENTOS OK CLIENTE`, 
			DATE(T1.FECHA_LLEGADA_MCIA) AS `FECHA DE ARRIBO`, 
			DATE(T1.FECHA_RECONOCIMIENTO_MERCANCIA) AS `FECHA INICIO RECONOCIMIENTO MERCANCIAS`,
			DATE(T1.FECHA_FIN_RECONOCIMIENTO) AS `FECHA FIN RECONOCIMIENTO MERCANCIAS`, 
			DATE(T1.FECHA_INSPECCION_ADUANERA) AS `FECHA INSPECCIÓN ADUANERA`, 
			DATE(T4.FECHA_ACEPTACION) AS FECHA_ACEPTACION, 
			T1.FECHA_PAGO AS 'FECHA DE PAGO',
			DATE(T4.FECHA_LEVANTE) AS FECHA_LEVANTE, 
			T1.FECHA_RETIRO_TOTAL AS 'AUTORIZACION DE RETIRO',
			T1.FECHA_PLANILLA AS 'FECHA DE ENTREGA DE PLANILLAS',
			'FECHA DE RETIRO',
			T1.FECHA_RECIBIDO_REGISTRO_IMPORTACION AS 'FECHA DE RECIBO EN BODEGA',
			'NUMERO DE BULTOS',
			COUNT(DISTINCT T11.ID_DETALLE_FACTURA) AS 'NUMERO DE ITEMS',
			COUNT(DISTINCT T4.ID_FORMULARIO_DI) AS 'CANTIDAD DE DECLARACIONES',
			T10.TOTAL_FACTURA_ACTUAL AS 'VALOR FCA',
			T10.TOTAL_FACTURA AS 'VALOR FOB',
			'VALOR CIF',
			'VALOR CIF PESOS',
			'TOTAL ARANCEL',
			'TOTAL IVA',
			'TOTAL TRIBUTOS',
			'FECHA MERCANCIA EN TRANSITO', 
			'FECHA DE PRECOSTEO', 
			DATE(T1.FECHA_RECEPCION_FACTURACION) AS `FECHA RECEPCION DE FACTURACION`, 
			'FECHA DE REEMBOLSO ',
			'OBSERVACIONES',
			DATEDIFF(DATE(T4.FECHA_ACEPTACION), DATE(T1.FECHA_FIN_RECONOCIMIENTO)) AS 'DIAS NACIONALIZACION'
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
		--AND T1.NUMERO_DO LIKE 'BAQ%'
		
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
			T1.NUMERO_DO ASC;
		";


		if ($resultado = $mysqli->query($sql)) 
		{  
			$total_items = 0;
			$por_ciudad = [];
			$por_transporte = [];
			$por_pais = [];
			while ($fila = $resultado->fetch_array()) 
			{

				$items = (int)$fila['ANO'];
				$total_items += $items;

				// ciudad
				$ciudad = $fila['PUERTO'];
				$por_ciudad[$ciudad] = ($por_ciudad[$ciudad] ?? 0) + $items;

				// transporte
				$trans = $fila['PUERTO'];
				$por_transporte[$trans] = ($por_transporte[$trans] ?? 0) + $items;

				// país
				$pais = $fila['PAIS_DE_PROCEDENCIA'];
				$por_pais[$pais] = ($por_pais[$pais] ?? 0) + $items;

			}
		}

		return $total_items;

		$resultado->free();

		$mysqli->close();

}