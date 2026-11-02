<?php

namespace Controllers;
use MVC\Router;
use Model\Propiedad;
use Model\Vendedor;

class PropiedadController {

    public static function index(Router $router){

        $propiedades = Propiedad::all();
        $vendedores = Vendedor::all();

        // Muestra mensaje condicional
        $resultado = $_GET['resultado'] ?? null;

        $router->render('propiedades/admin', [
            'propiedades' => $propiedades,
            'resultado' => $resultado,
            'vendedores' => $vendedores
        ]);

    }
    public static function crear(Router $router){
        $propiedad = new Propiedad();
        $vendedores = Vendedor::all();
        $errores = [];
        $nuevaImagen = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $datos = is_array($_POST['propiedad'] ?? null) ? $_POST['propiedad'] : [];
            $propiedad = new Propiedad($datos);

            /** Subida de archivos **/
            if(self::hayImagen()) {
                try {
                    $nuevaImagen = subirImagen($_FILES['propiedad']);
                    $propiedad->imagen = $nuevaImagen;
                } catch (\Throwable $e) {
                    $errores[] = $e->getMessage();
                }
            }

            $errores = array_merge($errores, $propiedad->validar());

            //revisar que el arreglo de errores este vacio
            if(empty($errores)){
                try {
                    if($propiedad->guardar()) {
                        header('Location: /admin?resultado=1');
                        exit;
                    }

                    $errores[] = 'No se pudo guardar la propiedad.';
                } catch (\Throwable $e) {
                    error_log('Error al crear propiedad: ' . $e->getMessage());
                    $errores[] = 'No se pudo guardar la propiedad.';
                }
            }

            if(!empty($errores) && $nuevaImagen) {
                borrarImagen($nuevaImagen);
                $propiedad->imagen = '';
            }
        }

        $router->render('propiedades/crear', [
            'propiedad' => $propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }

    public static function actualizar(Router $router){

        $id = validarRedireccionar('/admin');

        $propiedad = Propiedad::find($id);

        if(!$propiedad) {
            header('Location: /admin');
            exit;
        }

        $errores = [];
        $vendedores = Vendedor::all();
        $nuevaImagen = null;
        $imagenAnterior = $propiedad->imagen;

        //Ejecutar el codigo despues de que el usuario envia el formulario
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            //asignar los atributos
            $datos = is_array($_POST['propiedad'] ?? null) ? $_POST['propiedad'] : [];
            $propiedad->sincronizar($datos);

            if(self::hayImagen()) {
                try {
                    $nuevaImagen = subirImagen($_FILES['propiedad']);
                    $propiedad->imagen = $nuevaImagen;
                } catch (\Throwable $e) {
                    $errores[] = $e->getMessage();
                }
            }

            $errores = array_merge($errores, $propiedad->validar());

            //revisar que el arreglo de errores este vacio
            if(empty($errores)){
                try {
                    if($propiedad->guardar()) {
                        if($nuevaImagen && $imagenAnterior !== $nuevaImagen) {
                            borrarImagen($imagenAnterior);
                        }

                        header('Location: /admin?resultado=2');
                        exit;
                    }

                    $errores[] = 'No se pudo actualizar la propiedad.';
                } catch (\Throwable $e) {
                    error_log('Error al actualizar propiedad: ' . $e->getMessage());
                    $errores[] = 'No se pudo actualizar la propiedad.';
                }
            }

            if(!empty($errores) && $nuevaImagen) {
                borrarImagen($nuevaImagen);
                $propiedad->imagen = $imagenAnterior;
            }
        }

        $router->render('propiedades/actualizar', [
            'propiedad' => $propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }

    public static function eliminar() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $tipo = $_POST['tipo'] ?? '';

            if($id && $tipo === 'propiedad') {
                try {
                    $propiedad = Propiedad::find($id);

                    if($propiedad && $propiedad->eliminar()) {
                        header('Location: /admin?resultado=3');
                        exit;
                    }
                } catch (\Throwable $e) {
                    error_log('Error al eliminar propiedad: ' . $e->getMessage());
                }
            }

            header('Location: /admin?resultado=5');
            exit;
        }
    }

    private static function hayImagen(): bool {
        $archivo = $_FILES['propiedad'] ?? null;

        if (!is_array($archivo) || !isset($archivo['error']['imagen'])) {
            return false;
        }

        return (int) $archivo['error']['imagen'] !== UPLOAD_ERR_NO_FILE;
    }

}
