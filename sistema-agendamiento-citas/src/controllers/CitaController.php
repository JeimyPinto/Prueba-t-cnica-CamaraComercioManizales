<?php

namespace App\Controllers;

use App\Models\Cita;

class CitaController
{
    private $citaModel;

    public function __construct()
    {
        $this->citaModel = new Cita();
    }

    public function agendarCita($data)
    {
        // Validar datos
        if ($this->validarDatos($data)) {
            // Guardar cita en la base de datos
            $this->citaModel->guardarCita($data);
            return true;
        }
        return false;
    }

    public function obtenerCitas()
    {
        return $this->citaModel->recuperarCitas();
    }

    private function validarDatos($data)
    {
        // Validar que todos los campos requeridos estén presentes
        return isset($data['nombre'], $data['documentoIdentidad'], $data['cargo'], $data['numeroContacto'], $data['nombreEmpresa'], $data['nit']);
    }
}