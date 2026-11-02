<?php


namespace Model;

use Model\ActiveRecord;

class Admin extends ActiveRecord {

    //base de datos
    protected static $tabla = 'usuario';
    protected static $columnasDB = ['id', 'email', 'password'];

    public $id;
    public $email;
    public $password;

    public function __construct( $args = [] )
    {
        $this->id = '';
        $this->email = self::valorEscalar($args['email'] ?? '');
        $this->password = self::valorEscalar($args['password'] ?? '');
    }


    public function validar() {
        static::$errores = [];

        $this->email = trim($this->email);

        if(!$this->email) {
            self::$errores[] = 'El email es obligatorio';
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            self::$errores[] = 'El email no es válido';
        }

        if(!$this->password) {
            self::$errores[] = 'El password es obligatorio';
        }

        return self::$errores;
    }

    public function existeUsuario(): ?array {
        //Revisar si un usuario existe o no
        $query = "SELECT id, email, password FROM " . static::$tabla . " WHERE email = ? LIMIT 1";

        try {
            $stmt = self::$db->prepare($query);
            $stmt->bind_param('s', $this->email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $resultado->free();
            $stmt->close();
        } catch (\mysqli_sql_exception $e) {
            error_log('Error al buscar usuario: ' . $e->getMessage());
            self::$errores[] = 'No se pudo iniciar sesión';
            return null;
        }

        if(!$usuario) {
            self::$errores[] = 'Credenciales incorrectas';
            return null;
        }

        return $usuario;
    }

    public function comprobarPassword(array $usuario): bool {
        $hash = $usuario['password'] ?? '';
        $autenticado = $hash !== '' && password_verify($this->password, $hash);

        if($autenticado){
            $this->id = $usuario['id'];
        } else {
            self::$errores[] = 'Credenciales incorrectas';
        }

        return $autenticado;
    }

    public function autenticar(): void {
        iniciarSesion();
        session_regenerate_id(true);

        //Llenar el arreglo de sesion
        $_SESSION['usuario_id'] = $this->id;
        $_SESSION['usuario'] = $this->email;
        $_SESSION['login'] = true;

        regenerarCsrfToken();

        header('Location: /admin');
        exit;
    }

}
