<?php
class Usuario {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function guardar($nombre, $apellido){
        // Consulta preparada correcta
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (nombre, apellido) VALUES (?, ?)");
        
        // Verifica si la consulta se preparó bien
        if ($stmt === false) {
            die("Error en prepare: " . $this->conexion->error);
        }

        // Vincular parámetros
        $stmt->bind_param("ss", $nombre, $apellido);

        // Ejecutar
        return $stmt->execute();
    }
}
?>
