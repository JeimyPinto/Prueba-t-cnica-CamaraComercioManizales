CREATE TABLE agendamiento_rup (
    id_cita INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    documento_identidad VARCHAR(20) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    contacto VARCHAR(20) NOT NULL,
    nombre_empresa VARCHAR(100) NOT NULL,
    nit VARCHAR(20) NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
