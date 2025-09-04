# Sistema de Agendamiento de Citas

Este proyecto es un sistema de agendamiento de citas desarrollado en PHP. Permite a los usuarios agendar citas cada media hora, proporcionando un formulario para ingresar los datos necesarios. Además, incluye funcionalidades para exportar la base de datos de citas a un archivo Excel.

## Arquitectura del Proyecto

```
sistema-agendamiento-citas/
├── .env
├── agendar.php
├── exportar.php
├── index.php
├── composer.json
├── README.md
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       └── script.js
├── database/
│   ├── schema.sql
│   └── migration_agendamiento_rup.sql
├── src/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   │   ├── CitaController.php
│   │   └── ExportController.php
│   ├── models/
│   │   └── Cita.php
│   ├── utils/
│   │   └── ExcelExporter.php
│   └── views/
│       ├── admin.php
│       ├── agendar.php
│       └── confirmacion.php
└── vendor/
```

## Tabla principal: agendamiento_rup

| Campo               | Tipo         | Descripción                                      |
|---------------------|-------------|--------------------------------------------------|
| id_cita             | INT(11)     | Identificador único (PK, auto-incremental)        |
| nombre              | VARCHAR(100)| Nombre de la persona                             |
| documento_identidad | VARCHAR(20) | Número de documento de identidad                 |
| cargo               | VARCHAR(100)| Cargo en la empresa                              |
| contacto            | VARCHAR(20) | Teléfono o contacto                              |
| nombre_empresa      | VARCHAR(100)| Nombre de la empresa                             |
| nit                 | VARCHAR(20) | NIT de la empresa                                |
| fecha_cita          | DATE        | Fecha de la cita                                 |
| hora_cita           | TIME        | Hora de la cita                                  |
| fecha_creacion      | DATETIME    | Fecha y hora de registro                         |

## Funcionalidades principales
- Agendamiento de citas en intervalos de 30 minutos.
- Horarios disponibles: 8:00 a.m. a 11:30 a.m. y 2:00 p.m. a 4:00 p.m.
- Exportación de citas a Excel.
- Panel de administración.

## Instalación y uso

1. Clona el repositorio y accede al directorio:
  ```bash
  git clone <url-del-repo>
  cd sistema-agendamiento-citas
  ```
2. Instala dependencias:
  ```bash
  composer install
  ```
3. Configura el archivo `.env` con tus credenciales de base de datos.
4. Ejecuta la migración en tu base de datos usando el archivo `database/migration_agendamiento_rup.sql`.
5. Inicia el servidor web embebido:
  ```bash
  php -S 0.0.0.0:8000
  ```
6. Accede a la aplicación:
  - Agendar cita: `http://localhost:8000/agendar.php`
  - Exportar Excel: `http://localhost:8000/exportar.php`
  - Panel admin: `http://localhost:8000/src/views/admin.php`

## Requisitos
- PHP >= 7.4
- MySQL
- Composer

## Créditos
Desarrollado por JeimyPinto.