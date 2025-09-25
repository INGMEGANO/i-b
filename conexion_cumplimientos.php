<?php


$servername = "186.154.221.227:3306";
$database = "haydear_remoto";
$username = "haydear_remoto";
$password = "Haydear2020";

/*
$servername = "localhost";
$database = "haydear_remoto";
$username = "root";
$password = "";
*/

$conn_cumplimientos = new mysqli($servername, $username, $password, $database);

if ($conn_cumplimientos->connect_error) {
    die("Error de conexión a BD reembolsos: " . $conn_cumplimientos->connect_error);
}