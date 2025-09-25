<?php
include "conexion_cumplimientos.php";

$numero_do = $_POST['numero_do'];
$fecha     = $_POST['fecha'];
$cumple    = $_POST['cumple'];

// Insertar o actualizar
$sql = "INSERT INTO cumplimientos  (numero_do, fecha_reembolso, cumplio_nac) 
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            fecha_reembolso = VALUES(fecha_reembolso),
            cumplio_nac = VALUES(cumplio_nac)";

$stmt = $conn_cumplimientos->prepare($sql);
$stmt->bind_param("sss", $numero_do, $fecha, $cumple);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Error: " . $conn_cumplimientos->error;
}

$stmt->close();
$conn_cumplimientos->close();
