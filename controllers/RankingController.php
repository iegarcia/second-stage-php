<?php
require_once __DIR__ . '/../services/db.php';

/**
 * Obtiene el ranking de categorías promediando puntajes de jueces
 * 
 * Estructura: [{ categoria: '...', score: [{ name: '...', value: promedio }] }]
 * Solo incluye evaluaciones cerradas (cerrado = 1)
 * 
 * @return array Array agrupado por categoría con promedios por propuesta
 */
function obtenerRankingPorCategoria()
{
    global $pdo;

    $sql = "
        SELECT categoria, persona_empresa_organizacion, AVG(puntaje_total) as promedio
        FROM (
            SELECT categoria, persona_empresa_organizacion, puntaje_total, cerrado
            FROM " . db_table_prefix() . "second_stage_formulario
            WHERE cerrado = 1
        ) AS f
        GROUP BY categoria, persona_empresa_organizacion

        UNION ALL

        SELECT categoria, persona_empresa_organizacion, AVG(puntaje_total) as promedio
        FROM (
            SELECT categoria, persona_empresa_organizacion, puntaje_total, cerrado
            FROM " . db_table_prefix() . "second_stage_sostenibilidad
            WHERE cerrado = 1
        ) AS s
        GROUP BY categoria, persona_empresa_organizacion

        UNION ALL

        SELECT categoria, persona_empresa_organizacion, AVG(puntaje_total) as promedio
        FROM (
            SELECT categoria, persona_empresa_organizacion, puntaje_total, cerrado
            FROM " . db_table_prefix() . "second_stage_integrado
            WHERE cerrado = 1
        ) AS i
        GROUP BY categoria, persona_empresa_organizacion
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Agrupar por categoría
    $ranking = [];
    foreach ($rows as $row) {
        $categoria = $row['categoria'];
        if (!isset($ranking[$categoria])) {
            $ranking[$categoria] = [];
        }
        $ranking[$categoria][] = [
            'name' => $row['persona_empresa_organizacion'],
            'value' => round((float)$row['promedio'], 2),
        ];
    }

    // Ordenar propuestas dentro de cada categoría por puntaje descendente
    foreach ($ranking as &$propuestas) {
        usort($propuestas, function ($a, $b) {
            return $b['value'] <=> $a['value'];
        });
    }

    return $ranking;
}