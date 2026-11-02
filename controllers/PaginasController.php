<?php

namespace Controllers;
use MVC\Router;
use Model\Propiedad;
use PHPMailer\PHPMailer\PHPMailer;

class PaginasController {
    public static function index(Router $router) {
        $propiedades = Propiedad::get(3);
        $inicio = true;

        $router->render('paginas/index', [
            'propiedades' => $propiedades,
            'inicio' => $inicio
        ]);
    }

    public static function nosotros(Router $router) {
        $router->render('paginas/nosotros');
    }

    public static function propiedades(Router $router) {
        $propiedades = Propiedad::all();
        $router->render('paginas/propiedades', [
            'propiedades' => $propiedades
        ]);
    }

    public static function propiedad(Router $router) {

        //validar el id
        $id = validarRedireccionar('/propiedades');
        $propiedad = Propiedad::find($id);

        if(!$propiedad) {
            http_response_code(404);
            $router->render('paginas/404');
            return;
        }

        $router->render('paginas/propiedad', [
            'propiedad' => $propiedad
        ]);


    }

    public static function blog(Router $router) {
        $router->render('paginas/blog', [

        ]);

    }

    public static function entrada(Router $router) {

        $router->render('paginas/entrada', [

        ]);

    }

    public static function contacto(Router $router) {

        $mensaje = null;
        $tipoMensaje = 'exito';

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $respuestas = is_array($_POST['contacto'] ?? null) ? $_POST['contacto'] : [];

            $nombre       = self::valor($respuestas, 'nombre');
            $mensajeTexto = self::valor($respuestas, 'mensaje');
            $opciones     = self::valor($respuestas, 'opciones');
            $contactar    = self::valor($respuestas, 'contactar');
            $telefono     = self::valor($respuestas, 'telefono');
            $email        = self::valor($respuestas, 'email');
            $fecha        = self::valor($respuestas, 'fecha');
            $hora         = self::valor($respuestas, 'hora');
            $presupuesto  = self::valor($respuestas, 'presupuesto');

            $errores = [];

            if($nombre === '') {
                $errores[] = 'El nombre es obligatorio.';
            }

            if($mensajeTexto === '') {
                $errores[] = 'El mensaje es obligatorio.';
            }

            if(!in_array($opciones, ['compra', 'Vende'], true)) {
                $errores[] = 'Seleccioná si compras o vendes.';
            }

            if($presupuesto === '' || filter_var($presupuesto, FILTER_VALIDATE_FLOAT) === false || (float) $presupuesto < 0) {
                $errores[] = 'El presupuesto no es válido.';
            }

            if(!in_array($contactar, ['telefono', 'email'], true)) {
                $errores[] = 'Elegí cómo querés ser contactado.';
            } elseif($contactar === 'telefono') {
                if(!preg_match('/^[0-9]{6,15}$/', $telefono)) {
                    $errores[] = 'El teléfono no es válido.';
                }
                if($fecha === '' || strtotime($fecha) === false) {
                    $errores[] = 'La fecha de contacto no es válida.';
                }
                if(!preg_match('/^[0-9]{2}:[0-9]{2}$/', $hora)) {
                    $errores[] = 'La hora de contacto no es válida.';
                }
            } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El email no es válido.';
            }

            if(!empty($errores)) {
                $mensaje = implode(' ', $errores);
                $tipoMensaje = 'error';
            } else {
                try {
                    //Crear una instancia de phpMailer
                    $mail = new PHPMailer(true);

                    //configurar el SMTP
                    $mail->isSMTP();
                    $mail->Host = $_ENV['SMTP_HOST'];
                    $mail->SMTPAuth = true;
                    $mail->Port = (int) $_ENV['SMTP_PORT'];
                    $mail->Username = $_ENV['SMTP_USER'];
                    $mail->Password = $_ENV['SMTP_PASS'];

                    $seguridad = $_ENV['SMTP_SECURE'] ?? 'tls';
                    $mail->SMTPSecure = $seguridad !== '' ? $seguridad : 'tls';

                    //configurar el contenido del email
                    $mail->setFrom($_ENV['SMTP_FROM'], $_ENV['SMTP_FROM_NAME'] ?? '');
                    $mail->addAddress($_ENV['SMTP_FROM'], $_ENV['SMTP_FROM_NAME'] ?? '');
                    $mail->Subject = 'Tienes un nuevo mensaje';

                    if($contactar === 'email' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $mail->addReplyTo($email, $nombre);
                    }

                    //habilitar html
                    $mail->isHTML(true);
                    $mail->CharSet = 'UTF-8';

                    //definir el contenido
                    $contenido = '<html>';
                    $contenido .= '<p>Tienes un nuevo mensaje</p>';
                    $contenido .= '<p>Nombre: ' . s($nombre) . '</p>';

                    //Enviar el telefono solo si elige ser contactado por telefono o email
                    if($contactar === 'telefono') {
                        $contenido .= '<p>Prefiere ser contactado por telefono</p>';
                        $contenido .= '<p>Telefono: ' . s($telefono) . '</p>';
                        $contenido .= '<p>Fecha contacto: ' . s($fecha) . '</p>';
                        $contenido .= '<p>Hora contacto: ' . s($hora) . '</p>';
                    } else {
                        //es email y se agrega su campo
                        $contenido .= '<p>Prefiere ser contactado por email</p>';
                        $contenido .= '<p>Email: ' . s($email) . '</p>';
                    }

                    $contenido .= '<p>Mensaje: ' . nl2br(s($mensajeTexto)) . '</p>';
                    $contenido .= '<p>Vende o compra: ' . s($opciones) . '</p>';
                    $contenido .= '<p>Precio o presupuesto: $' . s($presupuesto) . '</p>';
                    $contenido .= '</html>';

                    $mail->Body = $contenido;
                    $mail->AltBody = "Nombre: {$nombre}\nMensaje: {$mensajeTexto}\nVende o compra: {$opciones}\nPresupuesto: {$presupuesto}";

                    $mail->send();

                    $mensaje = "Mensaje enviado correctamente";
                    $tipoMensaje = 'exito';
                } catch (\Throwable $e) {
                    error_log('Error al enviar contacto: ' . $e->getMessage());
                    $mensaje = "El mensaje no se pudo enviar. Intentalo nuevamente.";
                    $tipoMensaje = 'error';
                }
            }

        }

        $router->render('paginas/contacto', [
            'mensaje' => $mensaje,
            'tipoMensaje' => $tipoMensaje
        ]);
    }

    private static function valor(array $datos, string $campo): string {
        return isset($datos[$campo]) && is_string($datos[$campo])
            ? trim($datos[$campo])
            : '';
    }

}
