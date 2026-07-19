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

    public function obtenerPorNombreYJuez($persona, $juez)
    {
        $sql = "SELECT * FROM wp_second_stage_sostenibilidad
            WHERE persona_empresa_organizacion = :persona
            AND juez = :juez
            LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':persona' => $persona,
            ':juez'    => $juez,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos)
    {
        $existente = $this->obtenerPorNombreYJuez(
            $datos['persona_empresa_organizacion'],
            $datos['juez']
        );

        if ($existente) {
            return $this->actualizar($datos, $existente['id']);
        } else {
            return $this->insertar($datos);
        }
    }

    private function insertar($datos)
    {
        $sql = "INSERT INTO wp_second_stage_sostenibilidad (
            persona_empresa_organizacion, nombre_anio_reporte, juez, categoria,
            carta_gerencia_general, uso_lineamientos, aplicacion_metodologia,
            descripcion_metodologia, descripcion_valores, compromisos_direccion,
            politica_sostenibilidad, identificacion_grupos_interes, procesos_dialogo,
            alineado_ods, desempeno_economico, desempeno_ambiental, desempeno_social,
            sistema_gobernanza, relacion_variables_economicas, factor_equilibrio,
            factor_comparabilidad, factor_precision, factor_periodicidad, factor_claridad,
            factor_verificacion, puntaje_total, comentarios, parcial, cerrado
        ) VALUES (
            :persona, :reporte, :juez, :categoria,
            :carta, :uso, :aplicacion, :metodologia, :valores, :compromisos,
            :politica, :grupos, :dialogo, :ods, :economico, :ambiental, :social,
            :gobernanza, :relacion, :equilibrio, :comparabilidad, :precision,
            :periodicidad, :claridad, :verificacion, :total, :comentarios, :parcial, :cerrado
        )";

        $params = $this->construirParametrosInsert($datos);
        $stmt   = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    private function actualizar($datos, $id)
    {
        $sql = "UPDATE wp_second_stage_sostenibilidad SET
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
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $params = $this->construirParametrosUpdate($datos, $id);
        $stmt   = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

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

    private function mapearDatos($datos)
    {
        // Mapeo de nombres de campos largos a nombres cortos para placeholders SQL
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

        $mapeo = [
            ':persona'     => $datos['persona_empresa_organizacion'] ?? '',
            ':reporte'     => $datos['nombre_anio_reporte'] ?? '',
            ':juez'        => $datos['juez'] ?? '',
            ':categoria'   => $datos['categoria'] ?? '',
            ':comentarios' => $datos['comentarios'] ?? '',
            ':parcial'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado'     => isset($datos['parcial']) && $datos['parcial'] === '1' ? 0 : 1,
        ];

        $mapeo[':total'] = 0;
        foreach ($camposMapeo as $nombreLargo => $nombreCorto) {
            $valor                      = intval($datos[$nombreLargo] ?? 0);
            $mapeo[':' . $nombreCorto]  = $valor;
            $mapeo[':total']           += $valor;
        }

        return $mapeo;
    }
}
