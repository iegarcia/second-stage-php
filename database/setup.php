<?php
// database/setup.php
// Módulo de funciones puras para mantenimiento de la estructura de BD.
// El router (index.php) decide qué función llamar según el caso.

require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/../components/AuthHelper.php';
require_once __DIR__ . '/../config/constants.php';

// db_table_prefix() ya existe (lee de wp-config-hosting.php en prod o .env en dev).
// Definimos DB_PREFIX como constante derivada para compatibilidad con el resto del archivo.
define('DB_PREFIX', db_table_prefix() . 'second_stage_');

/**
 * Ejecuta la creación de las tablas (idempotente vía CREATE TABLE IF NOT EXISTS).
 * Crea también los índices necesarios.
 * Solo accesible para admin. Redirige al panel con flash message.
 */
function ejecutarCrearEstructura()
{
    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    global $pdo;

    $messages = [];

    try {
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
            comentarios TEXT,
            aceptacion_reglamento TINYINT(1) DEFAULT 0,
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
            aceptacion_reglamento TINYINT(1) DEFAULT 0,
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
            aceptacion_reglamento TINYINT(1) DEFAULT 0,
            parcial TINYINT(1) DEFAULT 0,
            cerrado TINYINT(1) DEFAULT 0,
            creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_evaluacion (persona_empresa_organizacion(100), nombre_anio_reporte(100), juez(50))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC");
        $messages[] = "" . DB_PREFIX . "integrado verificada/creada.";

        // Crear índices (MySQL 5.7 compatible, verifica INFORMATION_SCHEMA)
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
                             WHERE TABLE_SCHEMA = " . $pdo->quote(db_credentials()['name']) . "
                             AND INDEX_NAME = '" . $idx['name'] . "' LIMIT 1";
                $exists = $pdo->query($checkSql)->rowCount() > 0;

                if (! $exists) {
                    $pdo->exec("ALTER TABLE " . DB_PREFIX . "$table ADD INDEX " . $idx['name'] . "(" . $idx['column'] . ")");
                }
            }
        }
        $messages[] = "Índices verificados/creados.";

        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => "Acción 'crear' completada. " . implode('  ', $messages),
        ];
    } catch (PDOException $e) {
        error_log('ejecutarCrearEstructura failed: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Error al crear estructura: ' . $e->getMessage(),
        ];
    }

    header('Location: ' . BASE_URL . 'panel');
    exit;
}

/**
 * Vacía las 3 tablas de evaluación (preserva usuarios intactos).
 * Solo accesible para admin. Redirige al panel con flash message.
 */
function ejecutarTruncate()
{
    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    global $pdo;

    $messages = [];

    try {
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

        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => "Acción 'truncate' completada. " . implode('  ', $messages),
        ];
    } catch (PDOException $e) {
        error_log('ejecutarTruncate failed: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Error al truncar tablas: ' . $e->getMessage(),
        ];
    }

    header('Location: ' . BASE_URL . 'panel');
    exit;
}

/**
 * Elimina las 3 tablas de evaluación (formulario, sostenibilidad, integrado).
 * Preserva la tabla usuarios. Solo accesible para admin.
 * Redirige al panel con flash message.
 */
function ejecutarDropEval()
{
    if (! isAdmin()) {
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
