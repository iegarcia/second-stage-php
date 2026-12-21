<?php
// services/db.php
// Conexión a base de datos MySQL.
// - En PROD (GoDaddy/Pagely): lee credenciales y prefijo de wp-config-hosting.php
// - En DEV (WAMP): lee de .env local
// Una sola fuente de verdad en cada entorno.

date_default_timezone_set('America/Argentina/Buenos_Aires');

/**
 * Lee el archivo .env (solo dev/WAMP). Cacheado en static.
 *
 * @return array<string,string>
 */
function db_env(): array
{
    static $env = null;
    if ($env !== null) {
        return $env;
    }

    $env = [];
    $envFile = __DIR__ . '/../.env';
    if (is_readable($envFile)) {
        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (strpos($line, '=') !== false) {
                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim($v);
            }
        }
    }
    return $env;
}

function app_config(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }

    $env = db_env();
    return ($env[$key] ?? '') !== '' ? $env[$key] : $default;
}

/**
 * Parsea el table_prefix desde un archivo wp-config-style. Ignora líneas
 * comentadas con // o * (para evitar capturar literales comentados).
 *
 * @param string $path Ruta al archivo wp-config.
 * @return string Prefijo encontrado o 'wp_' como fallback.
 */
function db_parse_prefix(string $path): string
{
    $content = file_get_contents($path);
    if ($content === false) {
        return 'wp_';
    }

    foreach (explode("\n", $content) as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '//') || str_starts_with($trimmed, '*')) {
            continue;
        }
        if (preg_match('/\$table_prefix\s*=\s*[\'"]([^\'"]+)[\'"]\s*;/', $trimmed, $m)) {
            return $m[1];
        }
    }
    return 'wp_';
}

/**
 * Lee las credenciales de BD. Detecta automáticamente si estamos en
 * prod (Pagely/GoDaddy) o dev (WAMP local).
 *
 * Estructura del array: host, name, user, password, charset, prefix.
 *
 * @return array{host:string,name:string,user:string,password:string,charset:string,prefix:string}
 */
function db_credentials(): array
{
    static $creds = null;
    if ($creds !== null) {
        return $creds;
    }

    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? (__DIR__ . '/..');
    $hostingConfig = dirname($docRoot) . '/configs/wp-config-hosting.php';

    if (is_readable($hostingConfig)) {
        // PROD: Pagely/GoDaddy
        require_once $hostingConfig;
        $creds = [
            'host'     => DB_HOST,
            'name'     => DB_NAME,
            'user'     => DB_USER,
            'password' => DB_PASSWORD,
            'charset'  => DB_CHARSET,
            'prefix'   => db_parse_prefix($hostingConfig),
        ];
    } else {
        // DEV: archivo .env local
        $env = db_env();
        $creds = [
            'host'     => $env['DB_HOST']     ?? 'localhost',
            'name'     => $env['DB_NAME']     ?? 'second_stage_db',
            'user'     => $env['DB_USER']     ?? 'root',
            'password' => $env['DB_PASS']     ?? '',
            'charset'  => $env['DB_CHARSET']  ?? 'utf8mb4',
            'prefix'   => $env['TABLE_PREFIX']?? 'wp_',
        ];
    }

    return $creds;
}

/**
 * Devuelve el table_prefix completo (ej: 'wp_' en dev, 'wp_cec4712f69_' en prod).
 *
 * @return string
 */
function db_table_prefix(): string
{
    static $prefix = null;
    if ($prefix !== null) {
        return $prefix;
    }
    return $prefix = db_credentials()['prefix'];
}

/**
 * Devuelve una conexión PDO singleton a la BD.
 *
 * @return PDO
 */
function db(): PDO
{
    global $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $creds = db_credentials();

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $creds['host'],
        $creds['name'],
        $creds['charset']
    );

    try {
        $pdo = new PDO($dsn, $creds['user'], $creds['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        die('Error interno del servidor. Por favor, intente más tarde.');
    }

    return $pdo;
}

// Inicializar la conexión al cargar el archivo
try {
    db();
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die('Error de configuración. Contacte al administrador.');
}
