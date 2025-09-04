<?php
require_once 'src/controllers/ExportController.php';

$exportController = new ExportController();
$exportController->exportarCitas();
?>