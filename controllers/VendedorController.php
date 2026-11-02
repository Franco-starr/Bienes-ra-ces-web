<?php

namespace Controllers;
use MVC\Router;
use Model\Vendedor;

class VendedorController {
    public static function crear (Router $router) {

        $vendedor = new Vendedor();
        $errores = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            //crear una nueva instancia
            $datos = is_array($_POST['vendedor'] ?? null) ? $_POST['vendedor'] : [];
            $vendedor = new Vendedor($datos);

            // Validar que no haya campos vacios
            $errores = $vendedor->validar();

            //No hay errores
            if(empty($errores)){
                try {
                    if($vendedor->guardar()) {
                        header('Location: /admin?resultado=1');
                        exit;
                    }

                    $errores[] = 'No se pudo guardar el vendedor.';
                } catch (\Throwable $e) {
                    error_log('Error al crear vendedor: ' . $e->getMessage());
                    $errores[] = 'No se pudo guardar el vendedor.';
                }
            }

        }


        $router->render('vendedores/crear', [
            'errores' => $errores,
            'vendedor' => $vendedor
        ]);
    }


    public static function actualizar (Router $router) {

        $id = validarRedireccionar('/admin');
        $vendedor = Vendedor::find($id);

        if(!$vendedor) {
            header('Location: /admin');
            exit;
        }

        $errores = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //sincronizar objeto en memoria con lo que el usuario escribio
            $datos = is_array($_POST['vendedor'] ?? null) ? $_POST['vendedor'] : [];
            $vendedor->sincronizar($datos);

            //errores
            $errores = $vendedor->validar();

            //revisar que el arreglo de errores este vacio
            if(empty($errores)){
                try {
                    if($vendedor->guardar()) {
                        header('Location: /admin?resultado=2');
                        exit;
                    }

                    $errores[] = 'No se pudo actualizar el vendedor.';
                } catch (\Throwable $e) {
                    error_log('Error al actualizar vendedor: ' . $e->getMessage());
                    $errores[] = 'No se pudo actualizar el vendedor.';
                }
            }

        }


        $router->render('vendedores/actualizar', [
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }


    public static function eliminar ( Router $router ) {

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $tipo = $_POST['tipo'] ?? '';

            if($id && $tipo === 'vendedor') {
                try {
                    $vendedor = Vendedor::find($id);

                    if($vendedor && $vendedor->eliminar()) {
                        header('Location: /admin?resultado=3');
                        exit;
                    }
                } catch (\mysqli_sql_exception $e) {
                    error_log('No se pudo eliminar vendedor: ' . $e->getMessage());

                    if ((int) $e->getCode() === 1451) {
                        header('Location: /admin?resultado=4');
                        exit;
                    }
                } catch (\Throwable $e) {
                    error_log('Error al eliminar vendedor: ' . $e->getMessage());
                }
            }

            header('Location: /admin?resultado=5');
            exit;
        }
    }


}
