<?php
// filepath: /sistema-agendamiento-citas/sistema-agendamiento-citas/src/config/database.php

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

// Configuración desde variables de entorno
$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_NAME'];
$username = $_ENV['DB_USERNAME'];
$password = $_ENV['DB_PASSWORD'];
$port = $_ENV['DB_PORT'] ?? 3306;
$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // MySQLi para compatibilidad
    $mysqli = new mysqli($host, $username, $password, $dbname, $port);
    $mysqli->set_charset($charset);
    
    if ($mysqli->connect_error) {
        throw new Exception("Error MySQLi: " . $mysqli->connect_error);
    }
    
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>