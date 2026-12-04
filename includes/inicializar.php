<?php

/**
 * Archivo de arranque de la aplicación.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/funciones.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, //En este caso hasta que se cierre el navegador
        'path'     => RUTA_BASE . '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Sugerencia de la IA evita la duplicacion de codigo. 
// se activa automaticamente al usar una clase.
spl_autoload_register(function (string $nombreClase): void {
    $archivo = __DIR__ . '/../clases/' . $nombreClase . '.php';

    if (is_file($archivo)) {
        require_once $archivo;
    }
});

/**
 * se muestra un mensaje de error amigable al usuario y se registra el error en el log del servidor.
 * Se usa para errores fatales, excepciones no atrapadas y errores de ajax.
 */
set_exception_handler(function (Throwable $excepcion): void {
    error_log(
        '[adivine] ' . $excepcion->getMessage()
        . ' en ' . $excepcion->getFile() . ':' . $excepcion->getLine()
    );

    // Si el error viene de ajax se envia en un JSON.
    if (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/ajax/') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode(
            ['ok' => false, 'mensaje' => 'Ocurrió un error inesperado. Probá de nuevo.'],
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">'
        . '<title>Error inesperado</title>'
        . '<link rel="stylesheet" href="' . RUTA_BASE . '/css/estilos.css"></head><body>'
        . '<header class="cabecera"><div class="contenedor cabecera-contenido">'
        . '<a class="marca" href="' . RUTA_BASE . '/index.php">' . NOMBRE_APP . '</a></div></header>'
        . '<main class="contenedor"><div class="tarjeta ancho-limitado">'
        . '<h1 class="titulo-pagina">Error inesperado</h1>'
        . '<p>La aplicación no pudo completar la operación. Probá de nuevo en unos instantes.</p>'
        . '<div class="acciones"><a class="boton" href="' . RUTA_BASE . '/index.php">Volver al inicio</a></div>'
        . '</div></main></body></html>';
    exit;
});
