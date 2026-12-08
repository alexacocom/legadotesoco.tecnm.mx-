<?php
$host = "sql111.infinityfree.com"; 
$user = "if0_43237186";             
$pass = "hbqlw87oVJww2";           
$db   = "if0_43237186_legadotesoco";   

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>