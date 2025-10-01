<?php
$host = "localhost";
$user = "root";
$pass ="";
$db = "mvc_demo";

$conexion = new mysql($host, $user, $pass, $db);

if ($conexion->connect_error){
    die("Error en la conexion: " . $conexion->connect_error);
}
?>