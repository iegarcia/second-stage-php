<?php
/**
 * Modelo Innovacion - Gestiona la persistencia de evaluaciones de innovacion
 * 
 * @package SecondStagePHP
 * @subpackage Models
 */
class Innovacion {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->crearTablaSiNoExiste();
    }

    private function crearTablaSiNoExiste() {
        $sql = "CREATE TABLE IF NOT EXISTS wp_second_stage_innovacion (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->pdo->exec($sql);
    }

    public function obtenerPorClave($persona, $reporte, $juez) {
        $sql = "SELECT * FROM wp_second_stage_innovacion 
                WHERE persona_empresa_organizacion = :persona 
                AND nombre_anio_reporte = :reporte 
                AND juez = :juez 
                LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            ':persona' => $persona,
            ':reporte' => $reporte,
            ':juez' => $juez
        ));
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($datos) {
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

    private function insertar($datos) {
        $sql = "INSERT INTO wp_second_stage_innovacion (
            persona_empresa_organizacion, nombre_anio_reporte, juez, categoria,
            innovacion_lograda, puntaje_innovacion, comentarios,
            parcial, cerrado
        ) VALUES (
            :persona, :reporte, :juez, :categoria,
            :innovacion, :puntaje, :comentarios, :parcial, :cerrado
        )";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($this->mapearDatos($datos));
    }

    private function actualizar($datos, $id) {
        $sql = "UPDATE wp_second_stage_innovacion SET
            innovacion_lograda = :innovacion,
            puntaje_innovacion = :puntaje,
            comentarios = :comentarios,
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $datosMapeados = $this->mapearDatos($datos);
        $datosMapeados[':id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datosMapeados);
    }

    private function mapearDatos($datos) {
        return array(
            ':persona' => $datos['persona_empresa_organizacion'],
            ':reporte' => $datos['nombre_anio_reporte'],
            ':juez' => $datos['juez'],
            ':categoria' => $datos['categoria'],
            ':innovacion' => $datos['innovacion_lograda'],
            ':puntaje' => intval($datos['puntaje_innovacion'] ?? 0),
            ':comentarios' => $datos['comentarios'],
            ':parcial' => $datos['parcial'] === '1' ? 1 : 0,
            ':cerrado' => $datos['parcial'] === '1' ? 0 : 1,
        );
    }
}
