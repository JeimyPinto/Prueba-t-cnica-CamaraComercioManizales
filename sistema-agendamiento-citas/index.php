<?php
// require_once 'src/config/database.php';
require_once './src/controllers/CitaController.php';

$citaController = new CitaController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $citaController->agendarCita($_POST);
}

$citas = $citaController->obtenerCitas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title>Sistema de Agendamiento de Citas</title>
</head>
<body>
    <header>
        <h1>Agendamiento de Citas</h1>
    </header>
    <main>
        <section>
            <h2>Agendar Cita</h2>
            <form action="" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
                
                <label for="documentoIdentidad">Número de Documento de Identidad:</label>
                <input type="text" id="documentoIdentidad" name="documentoIdentidad" required>
                
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" required>
                
                <label for="numeroContacto">Número de Contacto:</label>
                <input type="text" id="numeroContacto" name="numeroContacto" required>
                
                <label for="nombreEmpresa">Nombre de la Empresa:</label>
                <input type="text" id="nombreEmpresa" name="nombreEmpresa" required>
                
                <label for="nit">Número del NIT:</label>
                <input type="text" id="nit" name="nit" required>
                
                <button type="submit">Agendar Cita</button>
            </form>
        </section>
        <section>
            <h2>Citas Agendadas</h2>
            <ul>
                <?php foreach ($citas as $cita): ?>
                    <li><?php echo htmlspecialchars($cita['nombre']); ?> - <?php echo htmlspecialchars($cita['fecha_hora']); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section>
            <h2>Exportar Citas</h2>
            <a href="exportar.php">Descargar Citas en Excel</a>
        </section>
    </main>
</body>
</html>