<?php
/**
 * Incluye el script de SweetAlert2 en el <head> solo una vez por request.
 * Usa static flag para evitar duplicados si se llama múltiples veces.
 */
function includeSweetAlert()
{
    static $included = false;

    if ($included) {
        return;
    }

    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    $included = true;
}

/**
 * Muestra un mensaje tipo SweetAlert2 con redirección opcional al cerrar.
 *
 * @param string      $text        Texto del mensaje.
 * @param string      $icon        Icono de SweetAlert ('success', 'error', 'warning', 'info').
 * @param string|null $redirectUrl URL a redirigir al cerrar (null = BASE_URL).
 * @param int         $delayMs     Milisegundos antes de cerrar automáticamente (default 1500).
 */
function showMessage($text, $icon, $redirectUrl = null, $delayMs = 1500)
{
    includeSweetAlert();

    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $icon = htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');

    $redirectScript = '';
    if ($redirectUrl !== null && $redirectUrl !== '') {
        $redirectUrlSafe = htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8');
        // Sin redirección adicional - SweetAlert ya tiene timer; redirigir inmediatamente al cerrar
        $redirectScript = "window.location.href = '{$redirectUrlSafe}';";
    }

    echo "<script>
        Swal.fire({
            title: '{$text}',
            icon: '{$icon}',
            showConfirmButton: false,
            timer: {$delayMs},
            timerProgressBar: true,
            willClose: () => {
                {$redirectScript}
            }
        });
    </script>";
}

/**
 * Muestra mensaje informativo sobre el estado del formulario/reporte
 * 
 * @param bool $estaCerrado True si el formulario está cerrado
 * @param array|null $datosGuardados Array con datos guardados (debe tener 'id' y 'modificado_el')
 * @return void
 */
function mostrarEstado($estaCerrado, $datosGuardados)
{
    if ($estaCerrado) {
        $fecha = date('d/m/Y H:i', strtotime($datosGuardados['modificado_el'] ?? 'now'));
        echo '<div class="alert alert-warning mt-3">';
        echo '<strong> Evaluación ya enviada</strong><br>';
        echo 'Esta evaluación fue cerrada el <strong>' . $fecha . '</strong> y ya no puede ser modificada.';
        echo '</div>';
    } elseif (!empty($datosGuardados['id'])) {
        $fecha = date('d/m/Y H:i', strtotime($datosGuardados['modificado_el'] ?? 'now'));
        echo '<div class="alert alert-info mt-3">';
        echo '<strong> Hay datos guardados previamente.</strong> Los campos se han pre-llenado con la información guardada el <strong>' . $fecha . '</strong>';
        echo '</div>';
    }
}

/**
 * Marca una opción como seleccionada cuando el valor coincide con los datos guardados.
 *
 * @param string $field Nombre del campo
 * @param string|int $value Valor esperado de la opción
 * @param array $data Datos guardados
 * @return string
 */
function isSelected($field, $value, $data)
{
    return (($data[$field] ?? '') == $value) ? 'selected' : '';
}

/**
 * Procesa y guarda una evaluación usando el modelo correspondiente.
 *
 * @param object $modelo Instancia del modelo con método guardar()
 * @param array $formData Datos del formulario
 * @return array
 */
function procesarEvaluacion($modelo, $formData)
{
    $resultado = $modelo->guardar($formData);

    $esBorrador = isset($formData['parcial']) && $formData['parcial'] == '1';
    $tipo = $esBorrador ? 'borrador' : 'enviado';

    return [
        'success' => $resultado,
        'tipo' => $tipo,
    ];
}

/**
 * Acorta un texto a una longitud máxima agregando "..." si lo supera.
 * Equivalente al shortText() del sistema React original.
 *
 * @param string $texto Texto a acortar.
 * @param int    $longitudMaxima Longitud máxima antes de truncar (default 50).
 * @return string Texto original o truncado con "...".
 */
function shortText($texto, $longitudMaxima = 50)
{
    if (strlen($texto) <= $longitudMaxima) {
        return $texto;
    }
    return substr($texto, 0, $longitudMaxima - 3) . '...';
}
