<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configuración de Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true); // Permite cargar imágenes/JS externos
$dompdf = new Dompdf($options);

// Obtiene el HTML de tu dashboard
$html = file_get_contents("http://localhost/tu_dashboard.php");

// Carga el HTML en Dompdf
$dompdf->loadHtml($html);

// Configura el tamaño de la hoja
$dompdf->setPaper('A4', 'landscape');

// Renderiza el PDF
$dompdf->render();

// Enviar al navegador para descargar
$dompdf->stream("dashboard.pdf", ["Attachment" => true]);
