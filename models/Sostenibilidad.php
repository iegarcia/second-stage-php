<?php

/**
 * Modelo Sostenibilidad - Gestiona la persistencia de evaluaciones de sostenibilidad
 *
 * @package SecondStagePHP
 * @subpackage Models
 */
class Sostenibilidad
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Busca una evaluación de sostenibilidad por persona, reporte y juez.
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
    public function obtenerPorNombreYJuez($persona, $reporte, $juez)
    {
        $sql = "SELECT * FROM " . db_table_prefix() . "second_stage_sostenibilidad
            WHERE persona_empresa_organizacion = :persona
            AND nombre_anio_reporte = :reporte ";
        $params = [
            ':persona' => $persona,
            ':reporte' => $reporte,
        ];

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
     * Guarda (inserta o actualiza) una evaluación de sostenibilidad.
     *
     * Si ya existe un registro para la misma clave (persona + reporte + juez),
     * actualiza; si no, inserta uno nuevo.
     *
     * @param array $datos Datos de la evaluación.
     * @return bool True si se guardó correctamente.
     */
    public function guardar($datos)
    {
        $existente = $this->obtenerPorNombreYJuez(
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
     * Inserta una nueva fila en la tabla sostenibilidad.
     *
     * @param array $datos Datos de la evaluación.
     * @return bool True si se insertó correctamente.
     */
    private function insertar($datos)
    {
        $sql = "INSERT INTO " . db_table_prefix() . "second_stage_sostenibilidad (
            persona_empresa_organizacion, nombre_anio_reporte, juez, categoria,
            carta_gerencia_general, uso_lineamientos, aplicacion_metodologia,
            descripcion_metodologia, descripcion_valores, compromisos_direccion,
            politica_sostenibilidad, identificacion_grupos_interes, procesos_dialogo,
            alineado_ods, desempeno_economico, desempeno_ambiental, desempeno_social,
            sistema_gobernanza, relacion_variables_economicas, factor_equilibrio,
            factor_comparabilidad, factor_precision, factor_periodicidad, factor_claridad,
            factor_verificacion, puntaje_total, comentarios, aceptacion_reglamento, parcial, cerrado
        ) VALUES (
            :persona, :reporte, :juez, :categoria,
            :carta, :uso, :aplicacion, :metodologia, :valores, :compromisos,
            :politica, :grupos, :dialogo, :ods, :economico, :ambiental, :social,
            :gobernanza, :relacion, :equilibrio, :comparabilidad, :precision,
            :periodicidad, :claridad, :verificacion, :total, :comentarios, :aceptacion_reglamento, :parcial, :cerrado
        )";

        $params = $this->construirParametrosInsert($datos);
        $stmt   = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Actualiza una fila existente en la tabla sostenibilidad por ID.
     *
     * @param array $datos Datos de la evaluación.
     * @param int   $id    ID de la fila a actualizar.
     * @return bool True si se actualizó correctamente.
     */
    private function actualizar($datos, $id)
    {
        $sql = "UPDATE " . db_table_prefix() . "second_stage_sostenibilidad SET
            carta_gerencia_general = :carta,
            uso_lineamientos = :uso,
            aplicacion_metodologia = :aplicacion,
            descripcion_metodologia = :metodologia,
            descripcion_valores = :valores,
            compromisos_direccion = :compromisos,
            politica_sostenibilidad = :politica,
            identificacion_grupos_interes = :grupos,
            procesos_dialogo = :dialogo,
            alineado_ods = :ods,
            desempeno_economico = :economico,
            desempeno_ambiental = :ambiental,
            desempeno_social = :social,
            sistema_gobernanza = :gobernanza,
            relacion_variables_economicas = :relacion,
            factor_equilibrio = :equilibrio,
            factor_comparabilidad = :comparabilidad,
            factor_precision = :precision,
            factor_periodicidad = :periodicidad,
            factor_claridad = :claridad,
            factor_verificacion = :verificacion,
            puntaje_total = :total,
            comentarios = :comentarios,
            aceptacion_reglamento = :aceptacion_reglamento,
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $params = $this->construirParametrosUpdate($datos, $id);
        $stmt   = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Construye el array de parámetros con prefijo ':' para INSERT.
     * Mapea los nombres largos de columnas a alias cortos y calcula el puntaje total.
     *
     * @param array $datos Datos de la evaluación.
     * @return array Parámetros para PDO.
     */
    private function construirParametrosInsert($datos)
    {
        $camposMapeo = [
            'carta_gerencia_general'        => 'carta',
            'uso_lineamientos'              => 'uso',
            'aplicacion_metodologia'        => 'aplicacion',
            'descripcion_metodologia'       => 'metodologia',
            'descripcion_valores'           => 'valores',
            'compromisos_direccion'         => 'compromisos',
            'politica_sostenibilidad'       => 'politica',
            'identificacion_grupos_interes' => 'grupos',
            'procesos_dialogo'              => 'dialogo',
            'alineado_ods'                  => 'ods',
            'desempeno_economico'           => 'economico',
            'desempeno_ambiental'           => 'ambiental',
            'desempeno_social'              => 'social',
            'sistema_gobernanza'            => 'gobernanza',
            'relacion_variables_economicas' => 'relacion',
            'factor_equilibrio'             => 'equilibrio',
            'factor_comparabilidad'         => 'comparabilidad',
            'factor_precision'              => 'precision',
            'factor_periodicidad'           => 'periodicidad',
            'factor_claridad'               => 'claridad',
            'factor_verificacion'           => 'verificacion',
        ];

        $params = [
            ':persona'     => $datos['persona_empresa_organizacion'] ?? '',
            ':reporte'     => $datos['nombre_anio_reporte'] ?? '',
            ':juez'        => $datos['juez'] ?? '',
            ':categoria'   => $datos['categoria'] ?? '',
            ':comentarios' => $datos['comentarios'] ?? '',
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 0 : 1,
            ':total'       => 0,
        ];

        // Calcular total y agregar parámetros de criterios
        foreach ($camposMapeo as $nombreLargo => $nombreCorto) {
            $valor                       = intval($datos[$nombreLargo] ?? 0);
            $params[':' . $nombreCorto]  = $valor;
            $params[':total']           += $valor;
        }

        return $params;
    }

    /**
     * Construye el array de parámetros con prefijo ':' para UPDATE.
     * Mapea los nombres largos de columnas a alias cortos y calcula el puntaje total.
     * Incluye el parámetro ':id'.
     *
     * @param array $datos Datos de la evaluación.
     * @param int   $id    ID de la fila a actualizar.
     * @return array Parámetros para PDO.
     */
    private function construirParametrosUpdate($datos, $id)
    {
        $camposMapeo = [
            'carta_gerencia_general'        => 'carta',
            'uso_lineamientos'              => 'uso',
            'aplicacion_metodologia'        => 'aplicacion',
            'descripcion_metodologia'       => 'metodologia',
            'descripcion_valores'           => 'valores',
            'compromisos_direccion'         => 'compromisos',
            'politica_sostenibilidad'       => 'politica',
            'identificacion_grupos_interes' => 'grupos',
            'procesos_dialogo'              => 'dialogo',
            'alineado_ods'                  => 'ods',
            'desempeno_economico'           => 'economico',
            'desempeno_ambiental'           => 'ambiental',
            'desempeno_social'              => 'social',
            'sistema_gobernanza'            => 'gobernanza',
            'relacion_variables_economicas' => 'relacion',
            'factor_equilibrio'             => 'equilibrio',
            'factor_comparabilidad'         => 'comparabilidad',
            'factor_precision'              => 'precision',
            'factor_periodicidad'           => 'periodicidad',
            'factor_claridad'               => 'claridad',
            'factor_verificacion'           => 'verificacion',
        ];

        $params = [
            ':comentarios' => $datos['comentarios'] ?? '',
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 0 : 1,
            ':total'       => 0,
            ':id'          => $id,
        ];

        // Calcular total y agregar parámetros de criterios
        foreach ($camposMapeo as $nombreLargo => $nombreCorto) {
            $valor                       = intval($datos[$nombreLargo] ?? 0);
            $params[':' . $nombreCorto]  = $valor;
            $params[':total']           += $valor;
        }

        return $params;
    }
}
