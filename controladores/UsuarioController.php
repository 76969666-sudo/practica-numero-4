<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/Usuario.php";

$usuarioModel = new Usuario($conexion);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = $_POST["nombre"] ?? "";
    $apellido = $_POST["apellido"] ?? "";

    if (!empty($nombre) && !empty($apellido)) {
        if ($usuarioModel->guardar($nombre, $apellido)) {
            header("Location: ../vistas/exito.php");
            exit;
        } else {
            echo "Error al guardar datos.";
        }
    } else {
        echo "Por favor, completa todos los campos.";
    }
}

?>