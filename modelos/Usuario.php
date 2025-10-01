<?php
class Usuario{
    private $conexion;

    public function__construct($conexion){
        $this->conexion = $conexion;
    }

    public function guardar($nombre, $apellido){
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (nombre, apellido");
        $stmt->bind_param("ss", $nombre, $apellido);
        return $stmt->execute();
    }

    }

?>