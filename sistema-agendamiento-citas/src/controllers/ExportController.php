<?php

namespace App\Controllers;

use App\Utils\ExcelExporter;
use App\Models\Cita;

class ExportController
{
    public function exportarCitas()
    {
        $citas = Cita::obtenerCitasAgendadas(); // Método que obtiene las citas agendadas
        $exporter = new ExcelExporter();
        
        // Generar el archivo Excel
        $exporter->generarExcel($citas, 'citas_agendadas.xlsx');
    }
}