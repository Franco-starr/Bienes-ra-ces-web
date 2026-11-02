<?php

namespace Model;

class ActiveRecord {

    //base de datos
    protected static $db;
    protected static $columnasDB = [];
    protected static $tabla = '';
    protected static $orden = 'id DESC';

    //errores
    protected static $errores = [];

    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $estacionamiento;
    public $creado;
    public $vendedorId;

     //definidir conexion a la base de datos
    public static function setDB($database) {
        self::$db = $database;
    }

    /**
     * Convierte un valor de entrada en un string seguro para el modelo.
     */
    protected static function valorEscalar($valor): string {
        return is_scalar($valor) ? (string) $valor : '';
    }

    public function __construct($args = [])
    {
        $this->id = '';
        $this->titulo = self::valorEscalar($args['titulo'] ?? '');
        $this->precio = self::valorEscalar($args['precio'] ?? '');
        $this->imagen = '';
        $this->descripcion = self::valorEscalar($args['descripcion'] ?? '');
        $this->habitaciones = self::valorEscalar($args['habitaciones'] ?? '');
        $this->wc = self::valorEscalar($args['wc'] ?? '');
        $this->estacionamiento = self::valorEscalar($args['estacionamiento'] ?? '');
        $this->creado = date('Y/m/d');
        $this->vendedorId = self::valorEscalar($args['vendedorId'] ?? '');
    }

    /**
     * Prepara y ejecuta una consulta con sentencias preparadas.
     */
    protected static function ejecutar(string $sql, array $params = [], string $tipos = ''): \mysqli_stmt {
        $stmt = self::$db->prepare($sql);

        if ($params !== []) {
            $tipos = $tipos !== '' ? $tipos : str_repeat('s', count($params));

            if (strlen($tipos) !== count($params)) {
                throw new \InvalidArgumentException('La cantidad de tipos no coincide con los parámetros.');
            }

            $argumentos = [$tipos];
            foreach ($params as $i => $valor) {
                $argumentos[] = &$params[$i];
            }

            call_user_func_array([$stmt, 'bind_param'], $argumentos);
        }

        $stmt->execute();

        return $stmt;
    }

    /**
     * Obtiene todas las filas de un statement y lo cierra.
     */
    protected static function obtenerResultados(\mysqli_stmt $stmt): array {
        $resultado = $stmt->get_result();
        $filas = $resultado->fetch_all(MYSQLI_ASSOC);
        $resultado->free();
        $stmt->close();

        return $filas;
    }

    protected function tiposAtributos(array $atributos): string {
        $tipos = '';

        foreach ($atributos as $valor) {
            if (is_int($valor)) {
                $tipos .= 'i';
            } elseif (is_float($valor)) {
                $tipos .= 'd';
            } else {
                $tipos .= 's';
            }
        }

        return $tipos;
    }

    public function guardar(): bool {
        if($this->id) {
            return $this->actualizar();
        }

        return $this->crear();
    }

    public function actualizar(): bool {
        $atributos = $this->prepararAtributos();

        if ($atributos === []) {
            return false;
        }

        $valores = [];
        foreach($atributos as $key => $value){
            $valores[] = "{$key} = ?";
        }

        $query = "UPDATE " . static::$tabla . " SET ";
        $query .= join(', ', $valores);
        $query .= " WHERE id = ? LIMIT 1 ";

        $params = array_values($atributos);
        $params[] = (int) $this->id;
        $tipos = $this->tiposAtributos($atributos) . 'i';

        $stmt = self::ejecutar($query, $params, $tipos);
        $stmt->close();

        return true;
    }


    public function crear(): bool {
        $atributos = $this->prepararAtributos();
        $columnas = array_keys($atributos);

        if ($columnas === []) {
            return false;
        }

        $placeholders = implode(', ', array_fill(0, count($columnas), '?'));

        $query = "INSERT INTO " . static::$tabla . " (";
        $query .= join(', ', $columnas);
        $query .= ") VALUES ({$placeholders})";

        $stmt = self::ejecutar($query, array_values($atributos), $this->tiposAtributos($atributos));
        $this->id = self::$db->insert_id;
        $stmt->close();

        return $this->id > 0;
    }

    //eliminar un registro
    public function eliminar(): bool {
        $query = "DELETE FROM " . static::$tabla . " WHERE id = ? LIMIT 1";

        $stmt = self::ejecutar($query, [(int) $this->id], 'i');
        $resultado = $stmt->affected_rows > 0;
        $stmt->close();

        //Eliminar la imagen
        if($resultado) {
           $this->borrarImagen();
        }

        return $resultado;
    }

    public function borrarImagen(): void {
        if ($this->imagen === '' || $this->imagen === null) {
            return;
        }

        $ruta = CARPETA_IMAGENES . basename($this->imagen);

        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }

    // identificar y unir los atributos de la base de datos
    public function atributos(): array {
        $atributos = [];
        foreach(static::$columnasDB as $columna){
            if($columna === 'id') continue;
            $valor = $this->$columna;
            if (is_string($valor)) {
                $valor = trim($valor);
            }
            $atributos[$columna] = $valor;
        }
        return $atributos;
    }

    /**
     * Los valores ya no se escapan con escape_string: se envían como parámetros.
     */
    public function prepararAtributos(): array {
        return $this->atributos();
    }

    //subida de imagen
    public function setImagen($imagen): void {
        $this->imagen = $imagen;
    }



    public static function getErrores() {
        return static::$errores;
    }

    public function validar() {
        static::$errores = [];

        return static::$errores;
    }

    //Lista de las propiedades
    public static function all(): array {
        $query = "SELECT * FROM  " . static::$tabla . " ORDER BY " . static::$orden;
        $resultado = self::consultarSQL($query);

        return $resultado;

    }

    //Obtiene determinado numero de registros
    public static function get(int $cantidad): array {
        $cantidad = max(1, $cantidad);
        $query = "SELECT * FROM  " . static::$tabla . " ORDER BY " . static::$orden . " LIMIT ?";
        $resultado = self::consultarSQL($query, [$cantidad], 'i');

        return $resultado;

    }

    //busca una propiedad por su id
    public static function find(int $id): ?static {
         $query = "SELECT * FROM " . static::$tabla . " WHERE id = ? LIMIT 1";
         $resultado = self::consultarSQL($query, [$id], 'i');

         return $resultado[0] ?? null;
    }

    public static function consultarSQL(string $query, array $params = [], string $tipos = ''): array {
        $stmt = self::ejecutar($query, $params, $tipos);
        $registros = self::obtenerResultados($stmt);

        //iterar los resultados
        $array = [];
        foreach($registros as $registro) {
            $array[] = static::crearObjeto($registro);
        }

        return $array;
    }

    protected static function crearObjeto($registro) {
        $objeto = new static;

        foreach($registro as $key => $value){
            if(property_exists($objeto, $key)){
                $objeto->$key = $value;
            }
        }
        return $objeto;
    }

    //sincroniza el objeto en memoria con los cambios realizados por el usuario
    public function sincronizar($args = []) {
        if (!is_array($args)) {
            return;
        }

        foreach($args as $key => $value){
            if (in_array($key, ['id', 'creado', 'imagen'], true)) {
                continue;
            }

            if(property_exists($this, $key) && !is_null($value)){
                $this->$key = self::valorEscalar($value);
            }
        }
    }

}
