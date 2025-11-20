<?php
/**
 * -----------------------------------------------------
 *  📌 CONEXIÓN MYSQL OPTIMIZADA Y ESTABLE
 *  - Conexión persistente (no satura el servidor)
 *  - Charset UTF-8
 *  - Manejo seguro de errores
 *  - Limpieza y organización
 * -----------------------------------------------------
 */

// =====================================================
// 🔧 CONFIGURACIÓN ACTIVA
// =====================================================
$host     = "p:186.154.221.227";   // “p:” = conexión PERSISTENTE
$port     = 3306;
$database = "haydear";
$username = "haydear_remoto";
$password = "Haydear2020";

// =====================================================
// 🔧 OTRAS CONFIGURACIONES GUARDADAS (DESACTIVADAS)
// =====================================================
/*
$host     = "p:181.54.254.125";
$port     = 3306;
$database = "haydear";
$username = "root";
$password = "Haydear2020";
*/

/*
$host     = "p:190.26.12.113";
$port     = 9961;
$database = "zonasegura";
$username = "zonasegura";
$password = "ZonaSegura2013";
*/

// =====================================================
// 🔌 CREAR CONEXIÓN
// =====================================================
$mysqli = new mysqli($host, $username, $password, $database, $port);

// =====================================================
// ❗ VERIFICAR CONEXIÓN
// =====================================================
if ($mysqli->connect_errno) {
    error_log("❌ Error MySQL: " . $mysqli->connect_error);
    die("Error en la conexión a la base de datos.");
}

// =====================================================
// 🎯 CONFIGURACIONES DE ENTORNO
// =====================================================
$mysqli->set_charset("utf8");   // Charset recomendado

?>
