<?php
require_once 'config.php';

// Script simple para importar base_de_datos.sql si la tabla destinos no existe.
$conn = conectar();

$res = $conn->query("SHOW TABLES LIKE 'destinos'");
if ($res && $res->num_rows > 0) {
    echo "Las tablas ya existen. No se requiere importación.";
    exit;
}

$sqlFile = __DIR__ . '/base_de_datos.sql';
if (!file_exists($sqlFile)) {
    echo "No se encontró base_de_datos.sql en el directorio del proyecto.";
    exit;
}

$queries = file_get_contents($sqlFile);
// Eliminar comentarios y dividir por ";" para ejecutar individualmente
$lines = explode("\n", $queries);
$statements = '';
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || strpos($line, '--') === 0 || strpos($line, '/*') === 0) continue;
    $statements .= $line . "\n";
}
$parts = preg_split('/;\s*\n/', $statements);
foreach ($parts as $part) {
    $part = trim($part);
    if (!$part) continue;
    if (!$conn->query($part)) {
        echo "Error al ejecutar sentencia: " . $conn->error . "<br>\n";
    }
}

echo "Importación completada. Revisa phpMyAdmin o la salida anterior para errores.";

$conn->close();
?>