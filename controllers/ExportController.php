<?php
require_once __DIR__ . '/RankingController.php';
require_once __DIR__ . '/../lib/fpdf/fpdf.php';
require_once __DIR__ . '/../services/db.php';

if (! defined('DB_PREFIX_EXPORT')) {
    define('DB_PREFIX_EXPORT', 'wp_second_stage_');
}

const TABLAS_PERMITIDAS = [
    'formulario'     => [
        'persona_empresa_organizacion',
        'iniciativa',
        'juez',
        'categoria',
        'puntaje_iniciativa_general',
        'puntaje_gestion_ambiental',
        'puntaje_gestion_social',
        'puntaje_gestion_economica',
        'puntaje_total',
        'merece_premio',
        'mencion_diversidad_justificacion',
        'mencion_diversidad_puntaje',
        'mencion_clima_justificacion',
        'mencion_clima_puntaje',
        'mencion_ia_justificacion',
        'mencion_ia_puntaje',
        'comentarios',
        'aceptacion_reglamento',
        'creado_el',
        'modificado_el',
    ],
    'usuarios'       => ['nombre', 'email', 'rol', 'categorias', 'creado_el'],
    'sostenibilidad' => [
        'persona_empresa_organizacion',
        'nombre_anio_reporte',
        'juez',
        'categoria',
        'carta_gerencia_general',
        'uso_lineamientos',
        'aplicacion_metodologia',
        'descripcion_metodologia',
        'descripcion_valores',
        'compromisos_direccion',
        'politica_sostenibilidad',
        'identificacion_grupos_interes',
        'procesos_dialogo',
        'alineado_ods',
        'desempeno_economico',
        'desempeno_ambiental',
        'desempeno_social',
        'sistema_gobernanza',
        'relacion_variables_economicas',
        'factor_equilibrio',
        'factor_comparabilidad',
        'factor_precision',
        'factor_periodicidad',
        'factor_claridad',
        'factor_verificacion',
        'puntaje_total',
        'comentarios',
        'aceptacion_reglamento',
        'creado_el',
        'modificado_el',
    ],
    'integrado'      => [
        'persona_empresa_organizacion',
        'nombre_anio_reporte',
        'juez',
        'categoria',
        'descripcion_general',
        'gobierno_corporativo',
        'modelo_negocio',
        'riesgos_oportunidades',
        'estrategia_recursos',
        'desempeno',
        'perspectivas_futuras',
        'bases_elaboracion',
        'puntaje_total',
        'comentarios',
        'aceptacion_reglamento',
        'creado_el',
        'modificado_el',
    ],
];

/**
 * Exporta el ranking de categorías a un archivo PDF
 * Solo incluye el ganador (propuesta con mayor puntaje) por categoría
 * Solo accesible para admin. Replica la lógica del sistema original (React)
 */
function exportarRankingPDF()
{
    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    $ranking = obtenerRankingPorCategoria();

    if (empty($ranking)) {
        echo "No hay datos para exportar";
        exit;
    }

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Helvetica', 'B', 12);

    $y          = 20;
    $lineHeight = 10;

    foreach ($ranking as $categoria => $propuestas) {
        // Encontrar el ganador de la categoría
        $ganador = $propuestas[0]; // Ya están ordenados por puntaje descendente

        // Acortar categoría si tiene " - Aplica a"
        $textoCategoria = $categoria;
        if (strpos($categoria, ' - Aplica a') !== false) {
            $partes         = explode(' - ', $categoria);
            $textoCategoria = trim($partes[0]);
        }

        // Si no es la primera categoría, dejar espacio
        if ($y > 20) {
            $y += $lineHeight;
        }

        // Categoría en negrita
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetY($y);
        $pdf->SetX(10);
        $pdf->Cell(0, $lineHeight, utf8_decode('Categoría: ' . $textoCategoria), 0, 1);

        // Nombre del ganador
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetX(10);
        $nombreCompleto = utf8_decode($ganador['name']);

        // Si el nombre es largo, dividirlo en varias líneas
        if (strlen($ganador['name']) > 80) {
            $pdf->MultiCell(0, $lineHeight, $nombreCompleto, 0, 'L');
            $y = $pdf->GetY();
        } else {
            $pdf->Cell(0, $lineHeight, $nombreCompleto, 0, 1);
            $y += $lineHeight;
        }

        // Puntaje máximo
        $pdf->SetX(10);
        $pdf->Cell(0, $lineHeight, utf8_decode('Puntaje máximo: ' . $ganador['value']), 0, 1);
        $y = $pdf->GetY();

        // Línea separadora
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(10, $y + 2, 200, $y + 2);
        $y += $lineHeight;
    }

    // Descargar el PDF
    $pdf->Output('D', 'puntajes_maximos.pdf');
}

/**
 * Escribe los datos de una tabla a un archivo CSV temporal y devuelve su ruta.
 * Devuelve null si la tabla no tiene datos.
 *
 * @param string $tabla Nombre de la tabla sin prefijo
 * @param array  $columnas Columnas a incluir
 * @return string|null Ruta al CSV temporal, o null si no hay datos
 */
function generarCSV($tabla, $columnas)
{
    global $pdo;

    // Casos especiales: query custom + transformación de valores
    if ($tabla === 'usuarios') {
        $stmt       = $pdo->query("SELECT * FROM " . DB_PREFIX_EXPORT . "usuarios WHERE rol != 0");
        $rolesTexto = [ROLE_JUEZ => 'Juez', ROLE_AUDITOR => 'Auditor'];
    } else {
        $stmt       = $pdo->query("SELECT * FROM " . DB_PREFIX_EXPORT . $tabla);
        $rolesTexto = [];
    }

    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($filas)) {
        return null;
    }

    $ruta = tempnam(sys_get_temp_dir(), 'bkp_') . '.csv';
    $fp   = fopen($ruta, 'w');
    fwrite($fp, "\xEF\xBB\xBF");
    fputcsv($fp, $columnas);

    foreach ($filas as $fila) {
        $filaFiltrada = [];
        foreach ($columnas as $col) {
            $valor = $fila[$col] ?? '';

            if ($tabla === 'usuarios' && $col === 'rol' && isset($rolesTexto[$valor])) {
                $valor = $rolesTexto[$valor];
            }

            $filaFiltrada[] = ($valor === null || $valor === '') ? 'n/a' : $valor;
        }
        fputcsv($fp, $filaFiltrada);
    }
    fclose($fp);

    return $ruta;
}

/**
 * Emite los datos de una tabla como CSV directo al navegador.
 * Solo accesible para admin.
 *
 * @param string $tabla Nombre de la tabla sin prefijo
 */
function exportarBackupCSV($tabla)
{
    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    if (! array_key_exists($tabla, TABLAS_PERMITIDAS)) {
        http_response_code(400);
        echo '400 - Tabla no soportada';
        exit;
    }

    $columnas = TABLAS_PERMITIDAS[$tabla];
    $rutaCSV  = generarCSV($tabla, $columnas);

    if ($rutaCSV === null) {
        echo 'No hay datos para exportar';
        exit;
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $tabla . '_' . date('Y-m-d') . '.csv"');
    header('Content-Length: ' . filesize($rutaCSV));

    readfile($rutaCSV);
    unlink($rutaCSV);
    exit;
}

/**
 * Empaqueta los CSVs de todas las tablas permitidas en un ZIP.
 * Solo accesible para admin. Descarga directa.
 */
/**
 * Genera el ZIP con CSVs de las tablas de evaluación.
 * Solo admin y auditor pueden descargar (juez no ve botón).
 * Auditor no recibe `usuarios.csv` (data personal: emails, roles).
 *
 * @return void Descarga el ZIP o termina con 403/500.
 */
function exportarBackupZIP()
{
    if (! isAdmin() && ! isAuditor()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    $archivos = [];

    // Auditor no recibe `usuarios` (data personal: emails, roles, categorías)
    $tablasPermitidas = TABLAS_PERMITIDAS;
    if (! isAdmin()) {
        unset($tablasPermitidas['usuarios']);
    }

    foreach ($tablasPermitidas as $tabla => $columnas) {
        $ruta = generarCSV($tabla, $columnas);
        if ($ruta !== null) {
            $archivos[$tabla . '.csv'] = $ruta;
        }
    }

    if (empty($archivos)) {
        $_SESSION['flash'] = [
            'type'    => 'info',
            'message' => 'No hay datos para exportar.',
        ];
        header('Location: ' . BASE_URL);
        exit;
    }

    if (! class_exists('ZipArchive')) {
        http_response_code(500);
        echo '500 - Extensión ZipArchive no disponible';
        exit;
    }

    $zip     = new ZipArchive();
    $rutaZip = tempnam(sys_get_temp_dir(), 'bkp_') . '.zip';
    $abierto = $zip->open($rutaZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);

    if ($abierto !== true) {
        http_response_code(500);
        echo '500 - No se pudo crear el archivo ZIP';
        exit;
    }

    foreach ($archivos as $nombreInterno => $rutaCsv) {
        $zip->addFile($rutaCsv, $nombreInterno);
    }
    $zip->close();

    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="backup_second_stage_' . date('Y-m-d') . '.zip"');
    header('Content-Length: ' . filesize($rutaZip));

    readfile($rutaZip);

    unlink($rutaZip);
    foreach ($archivos as $rutaCsv) {
        unlink($rutaCsv);
    }
    exit;
}

/**
 * Trunca SOLO las tablas de evaluaciones del sistema.
 * No toca wp_second_stage_usuarios.
 * Solo accesible para admin.
 *
 * Después de vaciar, redirige al panel con un flag de éxito vía flash.
 */
function limpiarBaseDatos()
{
    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    global $pdo;

    $tablas = [
        'formulario',
        'sostenibilidad',
        'integrado',
    ];

    $borradas = [];

    try {
        // TRUNCATE ejecuta commit implícito en MySQL.
        // No usamos beginTransaction/rollBack aquí.
        foreach ($tablas as $tabla) {
            $pdo->exec("TRUNCATE TABLE " . DB_PREFIX_EXPORT . $tabla);
            $borradas[] = $tabla;
        }
    } catch (PDOException $e) {
        error_log('limpiarBaseDatos failed: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'No se pudo limpiar la base de datos: ' . $e->getMessage(),
        ];
        header('Location: ' . BASE_URL . 'panel');
        exit;
    }

    $_SESSION['flash'] = [
        'type'    => 'success',
        'message' => 'Base de datos borrada.',
    ];

    header('Location: ' . BASE_URL . 'panel');
    exit;
}
