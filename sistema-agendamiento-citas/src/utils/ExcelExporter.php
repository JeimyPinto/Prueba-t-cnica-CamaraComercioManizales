class ExcelExporter {
    private $fileName;

    public function __construct($fileName = 'citas.xlsx') {
        $this->fileName = $fileName;
    }

    public function export($data) {
        // Load the PHPExcel library
        require_once 'path/to/PHPExcel.php';
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Sistema de Citas")
                                     ->setTitle("Citas Agendadas");

        // Add some data
        $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A1', 'Nombre')
                    ->setCellValue('B1', 'Documento de Identidad')
                    ->setCellValue('C1', 'Cargo')
                    ->setCellValue('D1', 'Número de Contacto')
                    ->setCellValue('E1', 'Nombre de la Empresa')
                    ->setCellValue('F1', 'NIT');

        $row = 2;
        foreach ($data as $cita) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $cita['nombre']);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $cita['documentoIdentidad']);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $cita['cargo']);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $cita['numeroContacto']);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $cita['nombreEmpresa']);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $cita['nit']);
            $row++;
        }

        // Rename worksheet
        $objPHPExcel->getActiveSheet()->setTitle('Citas');

        // Set active sheet index to the first sheet
        $objPHPExcel->setActiveSheetIndex(0);

        // Save Excel file
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $this->fileName . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        exit;
    }
}