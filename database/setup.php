<?php
// database/setup.php
// Script de configuración inicial de la base de datos
// Crea las tablas para cada tipo de evaluación (formulario, sostenibilidad, integrado, innovacion)

require_once __DIR__ . '/../services/db.php';

// Prefijo para identificar tablas de Second Stage en BD compartida con WordPress
define('DB_PREFIX', 'wp_second_stage_');

try {
    // Tabla de usuarios (jueces, auditores, administradores)
    $sqlUsers = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        uid VARCHAR(255) UNIQUE,
        nombre VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password_hash VARCHAR(255),
        rol TINYINT DEFAULT 1 COMMENT '0=admin, 1=juez, 2=auditor',
        categorias JSON,
        primer_login BOOLEAN DEFAULT TRUE,
        creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $pdo->exec($sqlUsers);
    echo "✅ Tabla " . DB_PREFIX . "usuarios creada correctamente.<br>";

    // TABLA 1: EVALUACIONES DE PRIMERA INSTANCIA
    $sqlFormulario = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "formulario (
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
        parcial TINYINT(1) DEFAULT 0,
        cerrado TINYINT(1) DEFAULT 0,
        creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_evaluacion (persona_empresa_organizacion, iniciativa, juez)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlFormulario);
    echo "✅ Tabla " . DB_PREFIX . "formulario creada correctamente.<br>";

    // TABLA 2: EVALUACIONES DE SOSTENIBILIDAD (21 criterios)
    $sqlSostenibilidad = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "sostenibilidad (
        id INT AUTO_INCREMENT PRIMARY KEY,
        persona_empresa_organizacion VARCHAR(255),
        nombre_anio_reporte VARCHAR(255),
        juez VARCHAR(100),
        categoria VARCHAR(100),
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
        UNIQUE KEY unique_evaluacion (persona_empresa_organizacion, nombre_anio_reporte, juez)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlSostenibilidad);
    echo "✅ Tabla " . DB_PREFIX . "sostenibilidad creada correctamente.<br>";

    // TABLA 3: EVALUACIONES DE REPORTE INTEGRADO (8 criterios)
    $sqlIntegrado = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "integrado (
        id INT AUTO_INCREMENT PRIMARY KEY,
        persona_empresa_organizacion VARCHAR(255),
        nombre_anio_reporte VARCHAR(255),
        juez VARCHAR(100),
        categoria VARCHAR(100),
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
        parcial TINYINT(1) DEFAULT 0,
        cerrado TINYINT(1) DEFAULT 0,
        creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_evaluacion (persona_empresa_organizacion, nombre_anio_reporte, juez)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlIntegrado);
    echo "✅ Tabla " . DB_PREFIX . "integrado creada correctamente.<br>";

    // TABLA 4: EVALUACIONES DE INNOVACION (1 criterio 1-10)
    $sqlInnovacion = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "innovacion (
        id INT AUTO_INCREMENT PRIMARY KEY,
        persona_empresa_organizacion VARCHAR(255),
        nombre_anio_reporte VARCHAR(255),
        juez VARCHAR(100),
        categoria VARCHAR(100),
        innovacion_lograda TEXT,
        puntaje_innovacion TINYINT DEFAULT 0,
        comentarios TEXT,
        parcial TINYINT(1) DEFAULT 0,
        cerrado TINYINT(1) DEFAULT 0,
        creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_evaluacion (persona_empresa_organizacion, nombre_anio_reporte, juez)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlInnovacion);
    echo "✅ Tabla " . DB_PREFIX . "innovacion creada correctamente.<br>";

    // Tabla de rankings/puntajes
    $sqlScores = "CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "scores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        categoria VARCHAR(255),
        nombre_empresa VARCHAR(255),
        puntaje_promedio DECIMAL(5,2),
        cantidad_jueces INT DEFAULT 1,
        tipo_evaluacion VARCHAR(50),
        creado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        actualizado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_score (categoria, nombre_empresa, tipo_evaluacion)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlScores);
    echo "✅ Tabla " . DB_PREFIX . "scores creada correctamente.<br>";

    // Crear índices para optimización - Compatible con MySQL 5.7
    $indexQueries = [
        'idx_formulario_juez' => "ALTER TABLE " . DB_PREFIX . "formulario ADD INDEX idx_formulario_juez(juez)",
        'idx_formulario_persona' => "ALTER TABLE " . DB_PREFIX . "formulario ADD INDEX idx_formulario_persona(persona_empresa_organizacion)",
        'idx_sostenibilidad_juez' => "ALTER TABLE " . DB_PREFIX . "sostenibilidad ADD INDEX idx_sostenibilidad_juez(juez)",
        'idx_sostenibilidad_persona' => "ALTER TABLE " . DB_PREFIX . "sostenibilidad ADD INDEX idx_sostenibilidad_persona(persona_empresa_organizacion)",
        'idx_integrado_juez' => "ALTER TABLE " . DB_PREFIX . "integrado ADD INDEX idx_integrado_juez(juez)",
        'idx_integrado_persona' => "ALTER TABLE " . DB_PREFIX . "integrado ADD INDEX idx_integrado_persona(persona_empresa_organizacion)",
        'idx_innovacion_juez' => "ALTER TABLE " . DB_PREFIX . "innovacion ADD INDEX idx_innovacion_juez(juez)",
        'idx_innovacion_persona' => "ALTER TABLE " . DB_PREFIX . "innovacion ADD INDEX idx_innovacion_persona(persona_empresa_organizacion)",
    ];
    
    foreach ($indexQueries as $indexName => $query) {
        try {
            // Verificar si el índice ya existe antes de crearlo
            $checkIndex = "SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS 
                          WHERE TABLE_SCHEMA = " . $pdo->quote(env('DB_NAME')) . " 
                          AND INDEX_NAME = '$indexName' LIMIT 1";
            $result = $pdo->query($checkIndex);
            
            if ($result->rowCount() === 0) {
                // El índice no existe, crearlo
                $pdo->exec($query);
            }
        } catch (Exception $e) {
            // Ignorar si ya existe (error silencioso)
        }
    }
    echo "✅ Índices creados correctamente (MySQL 5.7 compatible).<br>";

    echo "<br><div style='background-color: #d4edda; padding: 10px; border-radius: 5px;'>";
    echo "<strong>✓ Setup completado exitosamente.</strong><br>";
    echo "Tablas creadas:<br>";
    echo "• " . DB_PREFIX . "usuarios<br>";
    echo "• " . DB_PREFIX . "formulario (Primera instancia)<br>";
    echo "• " . DB_PREFIX . "sostenibilidad (21 criterios)<br>";
    echo "• " . DB_PREFIX . "integrado (8 criterios)<br>";
    echo "• " . DB_PREFIX . "innovacion (1 criterio 1-10)<br>";
    echo "• " . DB_PREFIX . "scores (Rankings)<br>";
    echo "</div>";

} catch (PDOException $e) {
    die("<div style='background-color: #f8d7da; padding: 10px; border-radius: 5px;'>" .
        "❌ Error al crear tablas: " . $e->getMessage() . 
        "</div>");
}
