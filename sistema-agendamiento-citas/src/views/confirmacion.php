<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Cita</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Cita Agendada Exitosamente</h1>
        <p>Gracias por agendar su cita. A continuación se detallan los datos de su cita:</p>
        <ul>
            <li><strong>Nombre:</strong> <?php echo htmlspecialchars($_POST['nombre']); ?></li>
            <li><strong>Número de Documento:</strong> <?php echo htmlspecialchars($_POST['documentoIdentidad']); ?></li>
            <li><strong>Cargo:</strong> <?php echo htmlspecialchars($_POST['cargo']); ?></li>
            <li><strong>Número de Contacto:</strong> <?php echo htmlspecialchars($_POST['numeroContacto']); ?></li>
            <li><strong>Nombre de la Empresa:</strong> <?php echo htmlspecialchars($_POST['nombreEmpresa']); ?></li>
            <li><strong>NIT:</strong> <?php echo htmlspecialchars($_POST['nit']); ?></li>
        </ul>
        <p>Su cita ha sido agendada para: <strong><?php echo htmlspecialchars($_POST['fechaHora']); ?></strong></p>
        <a href="agendar.php">Agendar otra cita</a>
        <a href="exportar.php">Descargar base de datos en Excel</a>
    </div>
</body>
</html>