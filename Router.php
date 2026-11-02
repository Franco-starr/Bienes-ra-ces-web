<?php

namespace MVC;

class Router {

    public $rutasGET = [];
    public $rutasPOST = [];

    public function get($url, $fn) {
        $this->rutasGET[$url] = $fn;
    }

    public function post($url, $fn) {
        $this->rutasPOST[$url] = $fn;
    }


    public function comprobarRutas() {
        $auth = $_SESSION['login'] ?? false;

        // Arreglo de rutas protegidas
        $rutas_protegidas = [
            '/admin',
            '/propiedades/crear',
            '/propiedades/actualizar',
            '/propiedades/eliminar',
            '/vendedores/crear',
            '/vendedores/actualizar',
            '/vendedores/eliminar',
        ];

        $urlActual = rtrim(strtok($_SERVER['REQUEST_URI'], '?') ?: '/', '/');
        if ($urlActual === '') {
            $urlActual = '/';
        }

        $metodo = $_SERVER['REQUEST_METHOD'];

        //Proteger las rutas
        if (in_array($urlActual, $rutas_protegidas, true) && !$auth) {
            header('Location: /login');
            exit;
        }

        //Todos los POST requieren un token CSRF válido
        if ($metodo === 'POST' && !verificarCsrf()) {
            http_response_code(419);
            exit('Solicitud inválida. Volvé a intentarlo.');
        }

        if ($metodo === 'GET') {
            $fn = $this->rutasGET[$urlActual] ?? null;
        } elseif ($metodo === 'POST') {
            $fn = $this->rutasPOST[$urlActual] ?? null;
        } else {
            http_response_code(405);
            exit('Método no permitido.');
        }

        if ($fn) {
            //La URL existe y hay una funcion asociada
            call_user_func($fn, $this);
            return;
        }

        $existeEnOtroMetodo = isset($this->rutasGET[$urlActual]) || isset($this->rutasPOST[$urlActual]);

        if ($existeEnOtroMetodo) {
            http_response_code(405);
            exit('Método no permitido.');
        }

        http_response_code(404);
        $this->render('paginas/404');
    }

    //Muestra una vista
    public function render($view, $datos = []) {
        foreach($datos as $key => $value) {
            $$key = $value; //Variable de variable
        }

        ob_start(); //Almacena el codigo HTML en memoria
        include __DIR__ . "/views/$view.php";
        $contenido = ob_get_clean(); //Limpia el buffer

        include __DIR__ . "/views/layout.php";
    }

}
