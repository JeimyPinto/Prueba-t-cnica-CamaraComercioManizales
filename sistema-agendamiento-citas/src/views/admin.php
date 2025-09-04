<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/styles.css">
    <title>Administración de Citas</title>
</head>
<body>
    <div class="container">
        <h1>Administración de Citas</h1>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Documento de Identidad</th>
                    <th>Cargo</th>
                    <th>Número de Contacto</th>
                    <th>Nombre de la Empresa</th>
                    <th>NIT</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Aquí se incluiría la lógica para obtener las citas agendadas
                // y mostrarlas en la tabla. Por ejemplo:
                // $citas = $citaController->obtenerCitas();
                // foreach ($citas as $cita) {
                //     echo "<tr>
                //             <td>{$cita->nombre}</td>
                //             <td>{$cita->documentoIdentidad}</td>
                //             <td>{$cita->cargo}</td>
                //             <td>{$cita->numeroContacto}</td>
                //             <td>{$cita->nombreEmpresa}</td>
                //             <td>{$cita->nit}</td>
                //           </tr>";
                // }
                ?>
            </tbody>
        </table>
        <a href="../exportar.php" class="btn">Exportar a Excel</a>
    </div>
</body>
</html>