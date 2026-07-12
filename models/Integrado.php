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
        $this->crearTablaSiNoExiste();
    }

    private function crearTablaSiNoExiste()
    {
        $sql = "CREATE TABLE IF NOT EXISTS wp_second_stage_integrado (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->pdo->exec($sql);
    }

    public function obtenerPorClave($persona, $reporte, $juez)
    {
        $sql = "SELECT * FROM wp_second_stage_integrado 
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

    private function insertar($datos)
    {
        $sql = "INSERT INTO wp_second_stage_integrado (
            persona_empresa_organizacion, nombre_anio_reporte, juez, categoria,
            descripcion_general, gobierno_corporativo, modelo_negocio,
            riesgos_oportunidades, estrategia_recursos, desempeno,
            perspectivas_futuras, bases_elaboracion, puntaje_total,
            comentarios, parcial, cerrado
        ) VALUES (
            :persona, :reporte, :juez, :categoria,
            :descripcion, :gobierno, :modelo, :riesgos, :estrategia, :desempeno,
            :perspectivas, :bases, :total, :comentarios, :parcial, :cerrado
        )";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($this->construirParametrosInsert($datos));
    }

    private function actualizar($datos, $id)
    {
        $sql = "UPDATE wp_second_stage_integrado SET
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
            parcial = :parcial,
            cerrado = :cerrado
            WHERE id = :id";

        $datosMapeados = $this->construirParametrosUpdate($datos, $id);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datosMapeados);
    }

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
            ':comentarios' => $datos['comentarios'],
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
