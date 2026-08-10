<?php

/**
 * Modelo Integrado - Gestiona la persistencia de evaluaciones de reporte integrado
 * 
 * @package SecondStagePHP
 * @subpackage Models
 */
class Integrado
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Busca una evaluación de reporte integrado por persona, reporte y juez.
     *
     * Si $juez es vacío (''), NO filtra por juez: devuelve la evaluación
     * más relevante (cerrada primero, luego la más reciente). Esto permite
     * a auditores ver la evaluación guardada por cualquier juez.
     *
     * @param string $persona Nombre del postulante.
     * @param string $reporte Nombre del reporte/año.
     * @param string $juez    Nombre del juez, o '' para buscar sin filtrar.
     * @return array|false Fila de la BD o false si no existe.
     */
    public function obtenerPorClave($persona, $reporte, $juez)
    {
        $sql = "SELECT * FROM " . db_table_prefix() . "second_stage_integrado
                WHERE persona_empresa_organizacion = :persona 
                AND nombre_anio_reporte = :reporte ";
        $params = array(
            ':persona' => $persona,
            ':reporte' => $reporte,
        );

        if ($juez !== '') {
            $sql .= "AND juez = :juez ";
            $params[':juez'] = $juez;
        }

        $sql .= "ORDER BY cerrado DESC, modificado_el DESC LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Guarda (inserta o actualiza) una evaluación de reporte integrado.
     *
     * Si ya existe un registro para la misma clave (persona + reporte + juez),
     * actualiza; si no, inserta uno nuevo.
     *
     * @param array $datos Datos de la evaluación.
     * @return bool True si se guardó correctamente.
     */
    public function guardar($datos)
    {
        $existente = $this->obtenerPorClave(
            $datos['persona_empresa_organizacion'],
            $datos['nombre_anio_reporte'],
            $datos['juez']
        );

        if ($existente) {
            return $this->actualizar($datos, $existente['id']);
        } else {
            return $this->insertar($datos);
        }
    }

    /**
     * Inserta una nueva fila en la tabla integrado.
     *
     * @param array $datos Datos de la evaluación.
     * @return bool True si se insertó correctamente.
     */
    private function insertar($datos)
    {
        $sql = "INSERT INTO " . db_table_prefix() . "second_stage_integrado (
            persona_empresa_organizacion, nombre_anio_reporte, juez, categoria,
            descripcion_general, gobierno_corporativo, modelo_negocio,
            riesgos_oportunidades, estrategia_recursos, desempeno,
            perspectivas_futuras, bases_elaboracion, puntaje_total,
            comentarios, aceptacion_reglamento, parcial, cerrado
        ) VALUES (
            :persona, :reporte, :juez, :categoria,
            :descripcion, :gobierno, :modelo, :riesgos, :estrategia, :desempeno,
            :perspectivas, :bases, :total, :comentarios, :aceptacion_reglamento, :parcial, :cerrado
        )";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($this->construirParametrosInsert($datos));
    }

    /**
     * Actualiza una fila existente en la tabla integrado por ID.
     *
     * @param array $datos Datos de la evaluación.
     * @param int   $id    ID de la fila a actualizar.
     * @return bool True si se actualizó correctamente.
     */
    private function actualizar($datos, $id)
    {
        $sql = "UPDATE " . db_table_prefix() . "second_stage_integrado SET
            descripcion_general = :descripcion,
            gobierno_corporativo = :gobierno,
            modelo_negocio = :modelo,
            riesgos_oportunidades = :riesgos,
            estrategia_recursos = :estrategia,
            desempeno = :desempeno,
            perspectivas_futuras = :perspectivas,
            bases_elaboracion = :bases,
            puntaje_total = :total,
            comentarios = :comentarios,
            aceptacion_reglamento = :aceptacion_reglamento,
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $datosMapeados = $this->construirParametrosUpdate($datos, $id);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datosMapeados);
    }

    /**
     * Construye el array de parámetros con prefijo ':' para INSERT.
     * Deriva alias de columna tomando el prefijo antes del primer '_'.
     *
     * @param array $datos Datos de la evaluación.
     * @return array Parámetros para PDO.
     */
    private function construirParametrosInsert($datos)
    {
        $campos = array(
            'descripcion_general',
            'gobierno_corporativo',
            'modelo_negocio',
            'riesgos_oportunidades',
            'estrategia_recursos',
            'desempeno',
            'perspectivas_futuras',
            'bases_elaboracion'
        );

        $params = array(
            ':persona' => $datos['persona_empresa_organizacion'],
            ':reporte' => $datos['nombre_anio_reporte'],
            ':juez' => $datos['juez'],
            ':categoria' => $datos['categoria'],
            ':comentarios' => $datos['comentarios'] ?? '',
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['parcial'] === '1' ? 0 : 1,
        );

        $params[':total'] = 0;
        foreach ($campos as $campo) {
            $valor = intval($datos[$campo] ?? 0);
            $prefijo = strpos($campo, '_') !== false ? substr($campo, 0, strpos($campo, '_')) : $campo;
            $params[':' . $prefijo] = $valor;
            $params[':total'] += $valor;
        }

        return $params;
    }

    /**
     * Construye el array de parámetros con prefijo ':' para UPDATE.
     * Deriva alias de columna tomando el prefijo antes del primer '_'.
     * Incluye el parámetro ':id'.
     *
     * @param array $datos Datos de la evaluación.
     * @param int   $id    ID de la fila a actualizar.
     * @return array Parámetros para PDO.
     */
    private function construirParametrosUpdate($datos, $id)
    {
        $campos = array(
            'descripcion_general',
            'gobierno_corporativo',
            'modelo_negocio',
            'riesgos_oportunidades',
            'estrategia_recursos',
            'desempeno',
            'perspectivas_futuras',
            'bases_elaboracion'
        );

        $params = array(
            ':comentarios' => $datos['comentarios'] ?? '',
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial' => isset($datos['parcial']) && $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => isset($datos['parcial']) && $datos['parcial'] === '1' ? 0 : 1,
            ':id' => $id,
        );

        $params[':total'] = 0;
        foreach ($campos as $campo) {
            $valor = intval($datos[$campo] ?? 0);
            $prefijo = strpos($campo, '_') !== false ? substr($campo, 0, strpos($campo, '_')) : $campo;
            $params[':' . $prefijo] = $valor;
            $params[':total'] += $valor;
        }

        return $params;
    }
}
