<?php


$servername = "186.154.221.227:3306";
$database = "haydear";
$username = "haydear_remoto";
$password = "Haydear2020";

/*
$servername = "181.54.254.125:3306";
$database = "haydear";
$username = "root";
$password = "Haydear2020";
*/

/*
$servername = "190.26.12.113:9961";
$database = "zonasegura";
$username = "zonasegura";
$password = "ZonaSegura2013";
*/

/*
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";
mysqli_close($conn);
*/

$mysqli = new mysqli($servername, $username, $password, $database);		
if ($mysqli->connect_errno) {
	echo "Fallo al conectar a MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
	exit();
}


?>

