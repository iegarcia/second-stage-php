<?php
/**
 * Modelo Formulario - Gestiona la persistencia de formularios de evaluacion
 * 
 * @package SecondStagePHP
 * @subpackage Models
 */
class Formulario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca una evaluación existente por persona, iniciativa y juez.
     *
     * @param string $persona   Nombre del postulante.
     * @param string $iniciativa Nombre de la iniciativa.
     * @param string $juez      Nombre del juez.
     * @return array|false Fila de la BD o false si no existe.
     */
    public function obtenerPorClave($persona, $iniciativa, $juez) {
        $sql = "SELECT * FROM wp_second_stage_formulario 
                WHERE persona_empresa_organizacion = :persona 
                AND iniciativa = :iniciativa 
                AND juez = :juez 
                LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            ':persona' => $persona,
            ':iniciativa' => $iniciativa,
            ':juez' => $juez
        ));
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Guarda (inserta o actualiza) una evaluación de formulario.
     *
     * Si ya existe un registro para la misma clave (persona + iniciativa + juez),
     * actualiza; si no, inserta uno nuevo.
     *
     * @param array $datos Datos del formulario con todas las columnas.
     * @return bool True si se guardó correctamente.
     */
    public function guardar($datos) {
        $existente = $this->obtenerPorClave(
            $datos['persona_empresa_organizacion'],
            $datos['iniciativa'],
            $datos['juez']
        );

        if ($existente) {
            return $this->actualizar($datos, $existente['id']);
        } else {
            return $this->insertar($datos);
        }
    }

    /**
     * Inserta una nueva fila en la tabla formulario.
     *
     * @param array $datos Datos del formulario.
     * @return bool True si se insertó correctamente.
     */
    private function insertar($datos) {
        $sql = "INSERT INTO wp_second_stage_formulario (
            persona_empresa_organizacion, iniciativa, juez, categoria,
            puntaje_iniciativa_general, puntaje_gestion_ambiental,
            puntaje_gestion_social, puntaje_gestion_economica,
            puntaje_total, merece_premio,
            mencion_diversidad_justificacion, mencion_diversidad_puntaje,
            mencion_clima_justificacion, mencion_clima_puntaje,
            mencion_ia_justificacion, mencion_ia_puntaje,
            comentarios, aceptacion_reglamento, parcial, cerrado
        ) VALUES (
            :persona_empresa_organizacion, :iniciativa, :juez, :categoria,
            :puntaje_iniciativa_general, :puntaje_gestion_ambiental,
            :puntaje_gestion_social, :puntaje_gestion_economica,
            :puntaje_total, :merece_premio,
            :mencion_diversidad_justificacion, :mencion_diversidad_puntaje,
            :mencion_clima_justificacion, :mencion_clima_puntaje,
            :mencion_ia_justificacion, :mencion_ia_puntaje,
            :comentarios, :aceptacion_reglamento, :parcial, :cerrado
        )";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($this->mapearDatosInsert($datos));
    }

    /**
     * Actualiza una fila existente en la tabla formulario por ID.
     *
     * @param array $datos Datos del formulario.
     * @param int   $id    ID de la fila a actualizar.
     * @return bool True si se actualizó correctamente.
     */
    private function actualizar($datos, $id) {
        $sql = "UPDATE wp_second_stage_formulario SET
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
            mencion_ia_justificacion = :mencion_ia_justificacion,
            mencion_ia_puntaje = :mencion_ia_puntaje,
            comentarios = :comentarios,
            aceptacion_reglamento = :aceptacion_reglamento,
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $datosMapeados = $this->mapearDatosUpdate($datos);
        $datosMapeados[':id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datosMapeados);
    }

    /**
     * Convierte el array de datos en parámetros PDO con prefijo ':' para INSERT.
     * Normaliza parcial/cerrado a enteros.
     *
     * @param array $datos Datos del formulario.
     * @return array Parámetros con prefijo ':' para PDO.
     */
    private function mapearDatosInsert($datos) {
        return array(
            ':persona_empresa_organizacion' => $datos['persona_empresa_organizacion'],
            ':iniciativa' => $datos['iniciativa'],
            ':juez' => $datos['juez'],
            ':categoria' => $datos['categoria'],
            ':puntaje_iniciativa_general' => $datos['puntaje_iniciativa_general'],
            ':puntaje_gestion_ambiental' => $datos['puntaje_gestion_ambiental'],
            ':puntaje_gestion_social' => $datos['puntaje_gestion_social'],
            ':puntaje_gestion_economica' => $datos['puntaje_gestion_economica'],
            ':puntaje_total' => $datos['puntaje_total'],
            ':merece_premio' => $datos['merece_premio'],
            ':mencion_diversidad_justificacion' => $datos['mencion_diversidad_justificacion'],
            ':mencion_diversidad_puntaje' => $datos['mencion_diversidad_puntaje'],
            ':mencion_clima_justificacion' => $datos['mencion_clima_justificacion'],
            ':mencion_clima_puntaje' => $datos['mencion_clima_puntaje'],
            ':mencion_ia_justificacion' => $datos['mencion_ia_justificacion'] ?? '',
            ':mencion_ia_puntaje' => $datos['mencion_ia_puntaje'] ?? '',
            ':comentarios' => $datos['comentarios'],
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['cerrado'] ?? ($datos['parcial'] === '1' ? 0 : 1),
        );
    }

    /**
     * Convierte el array de datos en parámetros PDO con prefijo ':' para UPDATE.
     * Normaliza parcial/cerrado a enteros.
     *
     * @param array $datos Datos del formulario.
     * @return array Parámetros con prefijo ':' para PDO.
     */
    private function mapearDatosUpdate($datos) {
        return array(
            ':puntaje_iniciativa_general' => $datos['puntaje_iniciativa_general'],
            ':puntaje_gestion_ambiental' => $datos['puntaje_gestion_ambiental'],
            ':puntaje_gestion_social' => $datos['puntaje_gestion_social'],
            ':puntaje_gestion_economica' => $datos['puntaje_gestion_economica'],
            ':puntaje_total' => $datos['puntaje_total'],
            ':merece_premio' => $datos['merece_premio'],
            ':mencion_diversidad_justificacion' => $datos['mencion_diversidad_justificacion'],
            ':mencion_diversidad_puntaje' => $datos['mencion_diversidad_puntaje'],
            ':mencion_clima_justificacion' => $datos['mencion_clima_justificacion'],
            ':mencion_clima_puntaje' => $datos['mencion_clima_puntaje'],
            ':mencion_ia_justificacion' => $datos['mencion_ia_justificacion'] ?? '',
            ':mencion_ia_puntaje' => $datos['mencion_ia_puntaje'] ?? '',
            ':comentarios' => $datos['comentarios'],
            ':aceptacion_reglamento' => !empty($datos['aceptacion_reglamento']) ? 1 : 0,
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['cerrado'] ?? ($datos['parcial'] === '1' ? 0 : 1),
        );
    }
}
