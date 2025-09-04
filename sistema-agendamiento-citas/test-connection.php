<?php
echo "=== Prueba de configuración de entorno ===\n";

// Verificar autoload
if (file_exists('vendor/autoload.php')) {
    echo "✅ vendor/autoload.php existe\n";
} else {
    echo "❌ vendor/autoload.php NO existe. Ejecuta: composer install\n";
    exit(1);
}

// Verificar .env
if (file_exists('.env')) {
    echo "✅ .env existe\n";
} else {
    echo "❌ .env NO existe. Crea el archivo .env\n";
    exit(1);
}

// Probar conexión
try {
    require_once 'src/config/database.php';
    echo "✅ Conexión a base de datos exitosa\n";
    echo "📊 Base de datos: " . $_ENV['DB_NAME'] . "\n";
    echo "🖥️ Host: " . $_ENV['DB_HOST'] . "\n";
    echo "👤 Usuario: " . $_ENV['DB_USERNAME'] . "\n";
    
    // Probar una consulta simple
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "🔗 Consulta de prueba: " . $result['test'] . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
