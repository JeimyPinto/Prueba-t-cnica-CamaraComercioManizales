<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Agendar Cita</h1>
        <form action="../../src/controllers/CitaController.php" method="POST">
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

            <label for="hora">Selecciona la hora:</label>
            <select id="hora" name="hora" required>
                <option value="08:00">08:00 AM</option>
                <option value="08:30">08:30 AM</option>
                <option value="09:00">09:00 AM</option>
                <option value="09:30">09:30 AM</option>
                <option value="10:00">10:00 AM</option>
                <option value="10:30">10:30 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="11:30">11:30 AM</option>
                <option value="14:00">02:00 PM</option>
                <option value="14:30">02:30 PM</option>
                <option value="15:00">03:00 PM</option>
                <option value="15:30">03:30 PM</option>
                <option value="16:00">04:00 PM</option>
            </select>

            <button type="submit">Agendar Cita</button>
        </form>
        <p><a href="../../exportar.php">Descargar base de datos en Excel</a></p>
    </div>
</body>
</html>