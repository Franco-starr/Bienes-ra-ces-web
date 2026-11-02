<?php

namespace Controllers;

use MVC\Router;
use Model\Admin;


class LoginController {

    public static function login(Router $router) {
        $errores = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {
                $auth = new Admin($_POST);

                $errores = $auth->validar();

                if( empty($errores) ){
                    //Verificar si el usuario existe
                    $resultado = $auth->existeUsuario();

                    if(!$resultado) {
                        //El usuario no existe o hubo un error
                        $errores = Admin::getErrores();
                    } else {
                        //verificar el password
                        $autenticado = $auth->comprobarPassword($resultado);

                        if($autenticado) {
                            //Autenticar al usuario
                            $auth->autenticar();
                        } else {
                            //password incorrecto
                            $errores = Admin::getErrores();
                        }
                    }
                }
            } catch (\Throwable $e) {
                error_log('Error de autenticación: ' . $e->getMessage());
                $errores[] = 'No se pudo iniciar sesión';
            }
        }


        $router->render('auth/login', [
            'errores' => $errores
        ]);
    }

    public static function logout( Router $router ) {
        cerrarSesion();

        header('Location: /');
        exit;
    }


}
