<?php
// ============================================
// CONFIGURACIÓN DE BASE DE DATOS
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Usuario XAMPP por defecto
define('DB_PASS', '');           // Contraseña vacía en XAMPP
define('DB_NAME', 'turismo_db');

function conectar() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    if ($conn->connect_error) {
        die('
        <div style="font-family:sans-serif;padding:2rem;background:#fee2e2;color:#991b1b;border-radius:8px;margin:2rem">
            <strong>⚠️ Error de conexión a la base de datos</strong><br><br>
            ' . $conn->connect_error . '<br><br>
            Asegúrate de que XAMPP esté corriendo y hayas importado <code>base_de_datos.sql</code> en phpMyAdmin.
        </div>');
    }
    return $conn;
}
?>
