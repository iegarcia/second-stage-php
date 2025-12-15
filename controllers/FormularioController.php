<?php
require_once __DIR__ . '/../services/db.php';

function getDetails($details)
{
    $data = [];
    $test = json_decode($details, true);

    array_push($data, [
        "people" => $test["1"]["value"] . ' - ' . $test["2"]["value"],
        "initiative" => $test["4"]["value"],
        "category" => $test["35"]["value"]
    ]);

    return reset($data);
}

function procesarFormulario($formData)
{
    var_dump($formData);
    global $pdo;

    // Crear la tabla si no existe, con columnas de fecha, modificación, parcial y cerrado
    $sqlCreate = "CREATE TABLE IF NOT EXISTS formulario (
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
        modificado_el TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sqlCreate);

    // Buscar si ya existe un registro con los mismos datos clave
    $sqlCheck = "SELECT id FROM formulario WHERE persona_empresa_organizacion = :persona_empresa_organizacion AND iniciativa = :iniciativa AND juez = :juez AND categoria = :categoria LIMIT 1";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([
        ':persona_empresa_organizacion' => $formData['persona_empresa_organizacion'],
        ':iniciativa' => $formData['iniciativa'],
        ':juez' => $formData['juez'],
        ':categoria' => $formData['categoria'],
    ]);
    $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // Si existe, actualizar el registro
        $sqlUpdate = "UPDATE formulario SET
            puntaje_iniciativa_general = :puntaje_iniciativa_general,
            puntaje_gestion_ambiental = :puntaje_gestion_ambiental,
            puntaje_gestion_social = :puntaje_gestion_social,
            puntaje_gestion_economica = :puntaje_gestion_economica,
            puntaje_total = :puntaje_total,
            merece_premio = :merece_premio,
            mencion_diversidad_justificacion = :mencion_diversidad_justificacion,
            mencion_diversidad_puntaje = :mencion_diversidad_puntaje,
            mencion_clima_justificacion = :mencion_clima_justificacion,
            mencion_clima_puntaje = :mencion_clima_puntaje,
            comentarios = :comentarios,
            parcial = :parcial,
            cerrado = :cerrado
        WHERE id = :id";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([
            ':puntaje_iniciativa_general' => $formData['puntaje_iniciativa_general'],
            ':puntaje_gestion_ambiental' => $formData['puntaje_gestion_ambiental'],
            ':puntaje_gestion_social' => $formData['puntaje_gestion_social'],
            ':puntaje_gestion_economica' => $formData['puntaje_gestion_economica'],
            ':puntaje_total' => $formData['puntaje_total'],
            ':merece_premio' => $formData['merece_premio'],
            ':mencion_diversidad_justificacion' => $formData['mencion_diversidad_justificacion'],
            ':mencion_diversidad_puntaje' => $formData['mencion_diversidad_puntaje'],
            ':mencion_clima_justificacion' => $formData['mencion_clima_justificacion'],
            ':mencion_clima_puntaje' => $formData['mencion_clima_puntaje'],
            ':comentarios' => $formData['comentarios'],
            ':parcial' => isset($formData['parcial']) ? 1 : 0,
            ':cerrado' => isset($formData['cerrado']) ? 1 : 0,
            ':id' => $existing['id'],
        ]);
    } else {
        // Si no existe, insertar uno nuevo
        $sql = "INSERT INTO formulario (
            persona_empresa_organizacion,
            iniciativa,
            juez,
            categoria,
            puntaje_iniciativa_general,
            puntaje_gestion_ambiental,
            puntaje_gestion_social,
            puntaje_gestion_economica,
            puntaje_total,
            merece_premio,
            mencion_diversidad_justificacion,
            mencion_diversidad_puntaje,
            mencion_clima_justificacion,
            mencion_clima_puntaje,
            comentarios,
            parcial,
            cerrado
        ) VALUES (
            :persona_empresa_organizacion,
            :iniciativa,
            :juez,
            :categoria,
            :puntaje_iniciativa_general,
            :puntaje_gestion_ambiental,
            :puntaje_gestion_social,
            :puntaje_gestion_economica,
            :puntaje_total,
            :merece_premio,
            :mencion_diversidad_justificacion,
            :mencion_diversidad_puntaje,
            :mencion_clima_justificacion,
            :mencion_clima_puntaje,
            :comentarios,
            :parcial,
            :cerrado
        )";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':persona_empresa_organizacion' => $formData['persona_empresa_organizacion'],
            ':iniciativa' => $formData['iniciativa'],
            ':juez' => $formData['juez'],
            ':categoria' => $formData['categoria'],
            ':puntaje_iniciativa_general' => $formData['puntaje_iniciativa_general'],
            ':puntaje_gestion_ambiental' => $formData['puntaje_gestion_ambiental'],
            ':puntaje_gestion_social' => $formData['puntaje_gestion_social'],
            ':puntaje_gestion_economica' => $formData['puntaje_gestion_economica'],
            ':puntaje_total' => $formData['puntaje_total'],
            ':merece_premio' => $formData['merece_premio'],
            ':mencion_diversidad_justificacion' => $formData['mencion_diversidad_justificacion'],
            ':mencion_diversidad_puntaje' => $formData['mencion_diversidad_puntaje'],
            ':mencion_clima_justificacion' => $formData['mencion_clima_justificacion'],
            ':mencion_clima_puntaje' => $formData['mencion_clima_puntaje'],
            ':comentarios' => $formData['comentarios'],
            ':parcial' => isset($formData['parcial']) ? 1 : 0,
            ':cerrado' => isset($formData['cerrado']) ? 1 : 0,
        ]);
    }
}
