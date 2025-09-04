# Sistema de Agendamiento de Citas

Este proyecto es un sistema de agendamiento de citas desarrollado en PHP. Permite a los usuarios agendar citas cada media hora, proporcionando un formulario para ingresar los datos necesarios. Además, incluye funcionalidades para exportar la base de datos de citas a un archivo Excel.

## Estructura del Proyecto

El proyecto está organizado en las siguientes carpetas y archivos:

- **src/**: Contiene el código fuente del sistema.
  - **config/**: Configuración de la base de datos.
    - `database.php`: Configuración de conexión a la base de datos.
  - **controllers/**: Controladores que manejan la lógica de la aplicación.
    - `CitaController.php`: Lógica para agendar y obtener citas.
    - `ExportController.php`: Lógica para exportar citas a Excel.
  - **models/**: Modelos de datos.
    - `Cita.php`: Representa una cita y sus propiedades.
  - **views/**: Vistas del sistema.
    - `agendar.php`: Formulario para agendar citas.
    - `confirmacion.php`: Página de confirmación de cita.
    - `admin.php`: Vista para el administrador con todas las citas.
  - **utils/**: Utilidades del sistema.
    - `ExcelExporter.php`: Maneja la creación y descarga de archivos Excel.

- **assets/**: Archivos estáticos del proyecto.
  - **css/**: Estilos CSS.
    - `styles.css`: Estilos para las vistas.
  - **js/**: Scripts JavaScript.
    - `script.js`: Interactividad y validaciones.

- **database/**: Contiene el esquema de la base de datos.
  - `schema.sql`: Esquema para crear la tabla de citas.

- **vendor/**: Dependencias instaladas a través de Composer.

- **index.php**: Punto de entrada de la aplicación.

- **agendar.php**: Redirige a la vista de agendamiento de citas.

- **exportar.php**: Maneja la lógica para exportar citas a Excel.

- **composer.json**: Configuración de Composer.

## Instalación

1. Clona el repositorio en tu máquina local.
2. Navega al directorio del proyecto.
3. Ejecuta `composer install` para instalar las dependencias.
4. Configura la base de datos en `src/config/database.php`.
5. Ejecuta el script SQL en `database/schema.sql` para crear las tablas necesarias.

## Uso

- Accede a `index.php` en tu navegador para comenzar a agendar citas.
- Completa el formulario en `agendar.php` con los datos requeridos.
- Después de agendar una cita, serás redirigido a `confirmacion.php`.
- El administrador puede ver todas las citas en `admin.php` y exportarlas a Excel.

## Contribuciones

Las contribuciones son bienvenidas. Si deseas contribuir, por favor abre un issue o envía un pull request.

## Licencia

Este proyecto está bajo la Licencia MIT.