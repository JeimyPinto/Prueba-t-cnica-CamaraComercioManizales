<?php
echo "=== Prueba de configuración simplificada ===\n";

try {
    // Cargar autoload
    require_once 'vendor/autoload.php';
    echo "✅ Autoload cargado\n";
    
    // Cargar dotenv
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    echo "✅ Variables de entorno cargadas\n";
    
    // Mostrar variables
    echo "📊 Base de datos: " . $_ENV['DB_NAME'] . "\n";
    echo "🖥️ Host: " . $_ENV['DB_HOST'] . "\n";
    echo "👤 Usuario: " . $_ENV['DB_USERNAME'] . "\n";
    
    // Intentar conexión básica
    $host = $_ENV['DB_HOST'];
    $dbname = $_ENV['DB_NAME'];
    $username = $_ENV['DB_USERNAME'];
    $password = $_ENV['DB_PASSWORD'];
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conexión PDO exitosa\n";
    
    // Probar consulta
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "🔗 Consulta de prueba: " . $result['test'] . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
