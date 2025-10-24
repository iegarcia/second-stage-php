<?php
// services/db.php
// Conexión a base de datos MySQL usando variables de entorno

function env($key, $default = null)
{
    static $env = null;
    if ($env === null) {
        $env = [];
        if (file_exists(__DIR__ . '/../.env')) {
            $lines = file(__DIR__ . '/../.env');
            foreach ($lines as $line) {
                if (strpos(trim($line), '=') !== false) {
                    list($k, $v) = explode('=', trim($line), 2);
                    $env[$k]     = $v;
                }
            }
        }
    }
    return $env[$key] ?? $default;
}

$host = env('DB_HOST', 'localhost');
$db   = env('DB_NAME', 'second_stage_db');
$user = env('DB_USER', 'root');
$pass = env('DB_PASS', '');

try {
    $pdo = $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
