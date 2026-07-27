<?php
// database/setup.php
// Script de configuración inicial de la base de datos
// Crea/recrea las tablas para el sistema Second Stage PHP
// ACCIONES:
//   ?accion=crear    → CREATE TABLE IF NOT EXISTS (por defecto, idempotente)
//   ?accion=truncate → TRUNCATE (vacía datos, mantiene estructura, preserva usuarios)
//   ?accion=drop-eval → DROP de las 3 tablas de evaluación (sin tocar usuarios).
//                       NO recrea la estructura. Usar ?accion=crear después.
//
// OPCIONAL:
//   &redirect=panel   → Después de ejecutar, redirige al panel con un flash
//                       y NO imprime HTML.
//
// Acciones destructivas (truncate/drop-eval) ignoran el flag redirect si el
// usuario no pasó la verificación de admin para mayor certeza.

require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/../components/AuthHelper.php';
require_once __DIR__ . '/../config/constants.php';

define('DB_PREFIX', 'wp_second_stage_');

/**
 * Elimina las 3 tablas de evaluación (formulario, sostenibilidad, integrado).
 * Preserva la tabla usuarios. Solo accesible para admin.
 * Redirige al panel con flash message.
 */
function ejecutarDropEval()
{
    if (!isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    global $pdo;

    $tablas = [
        DB_PREFIX . 'formulario',
        DB_PREFIX . 'sostenibilidad',
        DB_PREFIX . 'integrado',
    ];

    try {
        foreach ($tablas as $tabla) {
            $pdo->exec("DROP TABLE IF EXISTS $tabla");
        }
        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => 'Tablas de evaluación eliminadas. Usuarios preservados. Use "Crear estructura base de datos" para reconstruirlas.',
        ];
    } catch (PDOException $e) {
        error_log('ejecutarDropEval failed: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Error al borrar tablas: ' . $e->getMessage(),
        ];
    }

    header('Location: ' . BASE_URL . 'panel');
    exit;
}

session_start();

$accion   = $_GET['accion'] ?? 'crear';
$redirect = ($_GET['redirect'] ?? '') === 'panel';

// Acciones destructivas solo vía POST (desde index.php o formulario directo)
if (in_array($accion, ['truncate', 'drop-eval'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Método no permitido. Las acciones destructivas requieren POST.");
}

if (in_array($accion, ['truncate', 'drop-eval'], true)) {
    if (!isAdmin()) {
        if ($redirect) {
            $_SESSION['flash'] = [
                'type'    => 'error',
                'message' => 'Acceso denegado: la acción ' . $accion . ' requiere permisos de admin.',
            ];
            header('Location: ' . BASE_URL . 'panel');
            exit;
        }
        http_response_code(403);
        echo "<div style='background-color: #f8d7da; padding: 10px; border-radius: 5px;'>";
        echo "Error: La acción '$accion' requiere permisos de admin.";
        echo "</div>";
        exit;
    }
}

$messages = [];

try {
    switch ($accion) {
        case 'truncate':
            $stmt = $pdo->prepare("TRUNCATE TABLE " . DB_PREFIX . "formulario");
            $stmt->execute();
            $messages[] = "Datos eliminados de " . DB_PREFIX . "formulario";

            $stmt = $pdo->prepare("TRUNCATE TABLE " . DB_PREFIX . "sostenibilidad");
            $stmt->execute();
            $messages[] = "Datos eliminados de " . DB_PREFIX . "sostenibilidad";

            $stmt = $pdo->prepare("TRUNCATE TABLE " . DB_PREFIX . "integrado");
            $stmt->execute();
            $messages[] = "Datos eliminados de " . DB_PREFIX . "integrado";

            array_unshift($messages, "La estructura se ha conservado.");
            array_unshift($messages, "Datos eliminados de todas las tablas correctamente.");
            break;

        case 'drop-eval':
            // Borra SOLO las tablas de evaluación (preserva usuarios intactos).
            // No recrea nada: usar ?accion=crear para volver a armar la estructura.
            $pdo->exec("DROP TABLE IF EXISTS " . DB_PREFIX . "integrado");
            $pdo->exec("DROP TABLE IF EXISTS " . DB_PREFIX . "sostenibilidad");
            $pdo->exec("DROP TABLE IF EXISTS " . DB_PREFIX . "formulario");
            $messages[] = "Tablas de evaluación eliminadas:";
            $messages[] = "• " . DB_PREFIX . "formulario";
            $messages[] = "• " . DB_PREFIX . "sostenibilidad";
            $messages[] = "• " . DB_PREFIX . "integrado";
            $messages[] = "La tabla " . DB_PREFIX . "usuarios fue preservada.";
            $messages[] = "Use ?accion=crear para volver a crear la estructura.";
            break;

        default: // 'crear'
            // Tabla de usuarios
            $pdo->exec("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL,
                password_encrypted TEXT COMMENT 'Cipher (base64) - generado con sodium_crypto_secretbox',
                nonce VARCHAR(64) COMMENT 'Nonce (base64) por encriptación',
                `key` VARCHAR(64) COMMENT 'Key (base64) por usuario - replica patrón original (campo code)',
                rol TINYINT DEFAULT 1 COMMENT '0=admin, 1=juez, 2=auditor',
                categorias JSON,
                primer_login TINYINT(1) DEFAULT 1,
                creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC");
            $messages[] = "" . DB_PREFIX . "usuarios verificada/creada.";

            // Formulario
            $pdo->exec("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "formulario (
                id INT AUTO_INCREMENT PRIMARY KEY,
                persona_empresa_organizacion VARCHAR(255),
                iniciativa VARCHAR(255),
                juez VARCHAR(100),
                categoria VARCHAR(100),
                puntaje_iniciativa_general VARCHAR(10),
                puntaje_gestion_ambiental VARCHAR(10),
                puntaje_gestion_social VARCHAR(10),
                puntaje_gestion_economica VARCHAR(10),
                puntaje_total VARCHAR(10),
                merece_premio TEXT,
                mencion_diversidad_justificacion TEXT,
                mencion_diversidad_puntaje VARCHAR(10),
                mencion_clima_justificacion TEXT,
                mencion_clima_puntaje VARCHAR(10),
                mencion_ia_justificacion TEXT,
                mencion_ia_puntaje VARCHAR(10),
                comentarios TEXT,
                parcial TINYINT(1) DEFAULT 0,
                cerrado TINYINT(1) DEFAULT 0,
                creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_evaluacion (persona_empresa_organizacion(100), iniciativa(50), juez(50))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC");
            $messages[] = "" . DB_PREFIX . "formulario verificada/creada.";

            // Sostenibilidad (21 criterios)
            $pdo->exec("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "sostenibilidad (
                id INT AUTO_INCREMENT PRIMARY KEY,
                persona_empresa_organizacion VARCHAR(255),
                nombre_anio_reporte VARCHAR(255),
                juez VARCHAR(100),
                categoria VARCHAR(255),
                carta_gerencia_general TINYINT DEFAULT 0,
                uso_lineamientos TINYINT DEFAULT 0,
                aplicacion_metodologia TINYINT DEFAULT 0,
                descripcion_metodologia TINYINT DEFAULT 0,
                descripcion_valores TINYINT DEFAULT 0,
                compromisos_direccion TINYINT DEFAULT 0,
                politica_sostenibilidad TINYINT DEFAULT 0,
                identificacion_grupos_interes TINYINT DEFAULT 0,
                procesos_dialogo TINYINT DEFAULT 0,
                alineado_ods TINYINT DEFAULT 0,
                desempeno_economico TINYINT DEFAULT 0,
                desempeno_ambiental TINYINT DEFAULT 0,
                desempeno_social TINYINT DEFAULT 0,
                sistema_gobernanza TINYINT DEFAULT 0,
                relacion_variables_economicas TINYINT DEFAULT 0,
                factor_equilibrio TINYINT DEFAULT 0,
                factor_comparabilidad TINYINT DEFAULT 0,
                factor_precision TINYINT DEFAULT 0,
                factor_periodicidad TINYINT DEFAULT 0,
                factor_claridad TINYINT DEFAULT 0,
                factor_verificacion TINYINT DEFAULT 0,
                puntaje_total TINYINT DEFAULT 0,
                comentarios TEXT,
                parcial TINYINT(1) DEFAULT 0,
                cerrado TINYINT(1) DEFAULT 0,
                creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_evaluacion (persona_empresa_organizacion(100), nombre_anio_reporte(100), juez(50))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC");
            $messages[] = "" . DB_PREFIX . "sostenibilidad verificada/creada.";

            // Integrado (8 criterios)
            $pdo->exec("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "integrado (
                id INT AUTO_INCREMENT PRIMARY KEY,
                persona_empresa_organizacion VARCHAR(255),
                nombre_anio_reporte VARCHAR(255),
                juez VARCHAR(100),
                categoria VARCHAR(255),
                descripcion_general TINYINT DEFAULT 0,
                gobierno_corporativo TINYINT DEFAULT 0,
                modelo_negocio TINYINT DEFAULT 0,
                riesgos_oportunidades TINYINT DEFAULT 0,
                estrategia_recursos TINYINT DEFAULT 0,
                desempeno TINYINT DEFAULT 0,
                perspectivas_futuras TINYINT DEFAULT 0,
                bases_elaboracion TINYINT DEFAULT 0,
                puntaje_total TINYINT DEFAULT 0,
                comentarios TEXT,
                condiciones TINYINT(1) DEFAULT 0,
                cerrado TINYINT(1) DEFAULT 0,
                creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_evaluacion (persona_empresa_organizacion(100), nombre_anio_reporte(100), juez(50))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC");
            $messages[] = "" . DB_PREFIX . "integrado verificada/creada.";

            // Crear índices (MySQL 5.7 compatible)
            $indexes = [
                'formulario' => [
                    ['name' => 'idx_formulario_juez', 'column' => 'juez'],
                    ['name' => 'idx_formulario_persona', 'column' => 'persona_empresa_organizacion'],
                ],
                'sostenibilidad' => [
                    ['name' => 'idx_sostenibilidad_juez', 'column' => 'juez'],
                    ['name' => 'idx_sostenibilidad_persona', 'column' => 'persona_empresa_organizacion'],
                ],
                'integrado' => [
                    ['name' => 'idx_integrado_juez', 'column' => 'juez'],
                    ['name' => 'idx_integrado_persona', 'column' => 'persona_empresa_organizacion'],
                ],
            ];

            foreach ($indexes as $table => $idxList) {
                foreach ($idxList as $idx) {
                    $checkSql = "SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
                                 WHERE TABLE_SCHEMA = " . $pdo->quote(env('DB_NAME')) . "
                                 AND INDEX_NAME = '" . $idx['name'] . "' LIMIT 1";
                    $exists = $pdo->query($checkSql)->rowCount() > 0;

                    if (!$exists) {
                        $pdo->exec("ALTER TABLE " . DB_PREFIX . "$table ADD INDEX " . $idx['name'] . "(" . $idx['column'] . ")");
                    }
                }
            }
            $messages[] = "Índices verificados/creados.";
            break;
    }

    if ($redirect) {
        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => "Acción '$accion' completada. " . implode('  ', $messages),
        ];
        header('Location: ' . BASE_URL . 'panel');
        exit;
    }

    echo "<div style='background-color: #d4edda; padding: 10px; border-radius: 5px;'>";
    foreach ($messages as $msg) {
        echo htmlspecialchars($msg) . "<br>";
    }
    echo "</div>";
} catch (PDOException $e) {
    $errMsg = "Error: " . $e->getMessage();
    if ($redirect) {
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => $errMsg,
        ];
        header('Location: ' . BASE_URL . 'panel');
        exit;
    }
    die("<div style='background-color: #f8d7da; padding: 10px; border-radius: 5px;'>$errMsg</div>");
}
