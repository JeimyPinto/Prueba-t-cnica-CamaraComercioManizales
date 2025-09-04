<?php

class Cita {
    private $nombre;
    private $documentoIdentidad;
    private $cargo;
    private $numeroContacto;
    private $nombreEmpresa;
    private $nit;

    public function __construct($nombre, $documentoIdentidad, $cargo, $numeroContacto, $nombreEmpresa, $nit) {
        $this->nombre = $nombre;
        $this->documentoIdentidad = $documentoIdentidad;
        $this->cargo = $cargo;
        $this->numeroContacto = $numeroContacto;
        $this->nombreEmpresa = $nombreEmpresa;
        $this->nit = $nit;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getDocumentoIdentidad() {
        return $this->documentoIdentidad;
    }

    public function getCargo() {
        return $this->cargo;
    }

    public function getNumeroContacto() {
        return $this->numeroContacto;
    }

    public function getNombreEmpresa() {
        return $this->nombreEmpresa;
    }

    public function getNit() {
        return $this->nit;
    }

    public function guardarCita($conexion) {
        $query = "INSERT INTO citas (nombre, documento_identidad, cargo, numero_contacto, nombre_empresa, nit) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssssss", $this->nombre, $this->documentoIdentidad, $this->cargo, $this->numeroContacto, $this->nombreEmpresa, $this->nit);
        return $stmt->execute();
    }

    public static function obtenerCitas($conexion) {
        $query = "SELECT * FROM citas";
        $result = $conexion->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}