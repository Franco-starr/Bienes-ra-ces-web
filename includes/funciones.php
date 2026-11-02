<?php

use Intervention\Image\ImageManagerStatic as Image;

define('TEMPLATES_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__ . '/funciones.php');
define('CARPETA_IMAGENES', __DIR__ . '/../public/imagenes/');

function incluirTemplate( string $nombre, bool $inicio = false ){
    include  TEMPLATES_URL ."/{$nombre}.php";
}

/**
 * Inicia la sesión una sola vez y con cookies endurecidas.
 */
function iniciarSesion(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = defined('APP_ENV') && APP_ENV === 'production';

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.use_strict_mode', '1');
    session_start();
}

/**
 * Cierra la sesión y elimina la cookie.
 */
function cerrarSesion(): void {
    iniciarSesion();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

/**
 * Exige sesión iniciada para acceder a una ruta privada.
 */
function requiereAutenticacion(): void {
    iniciarSesion();

    if (empty($_SESSION['login'])) {
        header('Location: /login');
        exit;
    }
}

/**
 * Devuelve el token CSRF de la sesión, generándolo si no existe.
 */
function csrfToken(): string {
    iniciarSesion();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Genera un token CSRF nuevo (por ejemplo, después del login).
 */
function regenerarCsrfToken(): void {
    iniciarSesion();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Campo oculto para incluir en todos los formularios POST.
 */
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . s(csrfToken()) . '">';
}

/**
 * Valida el token CSRF enviado en un POST.
 */
function verificarCsrf(): bool {
    iniciarSesion();

    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && $token !== ''
        && hash_equals(csrfToken(), $token);
}

function debuguear($variable) {
    if (!defined('APP_DEBUG') || !APP_DEBUG) {
        return;
    }

    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
    exit;
}

//escapar el HTML
function s($html) : string {
    return htmlspecialchars((string) $html, ENT_QUOTES, 'UTF-8');
}

//validar tipo de contenido
function validarTipoContenido(string $tipo): bool {
    $tipos = ['vendedor', 'propiedad'];
    return in_array($tipo, $tipos, true);
}

//mostrar mensajes
function mostrarNotificacion(int $codigo) {
    $mensaje = '';

    switch($codigo) {
        case 1:
            $mensaje = 'Creado correctamente';
            break;
        case 2:
            $mensaje = 'Actualizado correctamente';
            break;
        case 3:
            $mensaje = 'Eliminado correctamente';
            break;
        case 4:
            $mensaje = 'No se puede eliminar un vendedor con propiedades asignadas';
            break;
        case 5:
            $mensaje = 'No se pudo completar la operación';
            break;
        default:
            $mensaje = false;
    }

    return $mensaje;
}

function validarRedireccionar(string $url): int {

    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id) {
        header("Location: $url");
        exit;
    }

    return $id;

}

/**
 * Valida, redimensiona y guarda una imagen subida.
 * Devuelve el nombre generado o lanza una excepción con un mensaje apto para el usuario.
 */
function subirImagen(array $archivo, string $campo = 'imagen'): string {
    $error = $archivo['error'][$campo] ?? UPLOAD_ERR_NO_FILE;

    if ($error === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('No se seleccionó ninguna imagen.');
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Hubo un error al subir la imagen.');
    }

    $tmp  = $archivo['tmp_name'][$campo] ?? '';
    $size = (int) ($archivo['size'][$campo] ?? 0);

    if ($tmp === '' || !is_uploaded_file($tmp)) {
        throw new RuntimeException('El archivo subido no es válido.');
    }

    if ($size > 3 * 1024 * 1024) {
        throw new RuntimeException('La imagen no puede superar los 3 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmp);

    $extensiones = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $info = getimagesize($tmp);

    if (!isset($extensiones[$mime]) || $info === false) {
        throw new RuntimeException('El formato de imagen no es válido. Usá JPG, PNG o WebP.');
    }

    if ($info[0] > 6000 || $info[1] > 6000) {
        throw new RuntimeException('La imagen es demasiado grande. El máximo es 6000x6000 px.');
    }

    if (!is_dir(CARPETA_IMAGENES) && !@mkdir(CARPETA_IMAGENES, 0755, true) && !is_dir(CARPETA_IMAGENES)) {
        throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
    }

    if (!is_writable(CARPETA_IMAGENES)) {
        throw new RuntimeException('La carpeta de imágenes no tiene permisos de escritura.');
    }

    $nombre = bin2hex(random_bytes(16)) . '.' . $extensiones[$mime];
    $ruta   = CARPETA_IMAGENES . $nombre;

    try {
        $imagen = Image::make($tmp)->fit(800, 600);
        $imagen->save($ruta);
    } catch (\Throwable $e) {
        if (is_file($ruta)) {
            @unlink($ruta);
        }

        error_log('Error al procesar imagen: ' . $e->getMessage());
        throw new RuntimeException('No se pudo procesar la imagen.');
    }

    return $nombre;
}

/**
 * Elimina una imagen de la carpeta de subidas.
 */
function borrarImagen(string $nombre): void {
    if ($nombre === '') {
        return;
    }

    $ruta = CARPETA_IMAGENES . basename($nombre);

    if (is_file($ruta)) {
        @unlink($ruta);
    }
}
