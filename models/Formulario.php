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
        $this->crearTablaSiNoExiste();
    }

    private function crearTablaSiNoExiste() {
        $sql = "CREATE TABLE IF NOT EXISTS wp_second_stage_formulario (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->pdo->exec($sql);
    }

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

    private function insertar($datos) {
        $sql = "INSERT INTO wp_second_stage_formulario (
            persona_empresa_organizacion, iniciativa, juez, categoria,
            puntaje_iniciativa_general, puntaje_gestion_ambiental,
            puntaje_gestion_social, puntaje_gestion_economica,
            puntaje_total, merece_premio,
            mencion_diversidad_justificacion, mencion_diversidad_puntaje,
            mencion_clima_justificacion, mencion_clima_puntaje,
            comentarios, parcial, cerrado
        ) VALUES (
            :persona_empresa_organizacion, :iniciativa, :juez, :categoria,
            :puntaje_iniciativa_general, :puntaje_gestion_ambiental,
            :puntaje_gestion_social, :puntaje_gestion_economica,
            :puntaje_total, :merece_premio,
            :mencion_diversidad_justificacion, :mencion_diversidad_puntaje,
            :mencion_clima_justificacion, :mencion_clima_puntaje,
            :comentarios, :parcial, :cerrado
        )";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($this->mapearDatosInsert($datos));
    }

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
            comentarios = :comentarios,
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $datosMapeados = $this->mapearDatosUpdate($datos);
        $datosMapeados[':id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datosMapeados);
    }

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
            ':comentarios' => $datos['comentarios'],
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['cerrado'] ?? ($datos['parcial'] === '1' ? 0 : 1),
        );
    }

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
            ':comentarios' => $datos['comentarios'],
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['cerrado'] ?? ($datos['parcial'] === '1' ? 0 : 1),
        );
    }
}
