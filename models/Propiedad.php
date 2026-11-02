<?php

namespace Model;

class Propiedad extends ActiveRecord {
    protected static $columnasDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedorId'];
    protected static $tabla = 'propiedades';
    protected static $orden = 'creado DESC, id DESC';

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
    public $vendedorNombre;
    public $vendedorApellido;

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
        $this->vendedorNombre = '';
        $this->vendedorApellido = '';
    }

    public function nombreVendedor(): string {
        return trim($this->vendedorNombre . ' ' . $this->vendedorApellido);
    }

    public static function all(): array {
        $query = "SELECT p.*, v.nombre AS vendedorNombre, v.apellido AS vendedorApellido
                  FROM propiedades p
                  LEFT JOIN vendedores v ON v.id = p.vendedorId
                  ORDER BY p.creado DESC, p.id DESC";

        return static::consultarSQL($query);
    }

    public static function get(int $cantidad): array {
        $cantidad = max(1, $cantidad);
        $query = "SELECT p.*, v.nombre AS vendedorNombre, v.apellido AS vendedorApellido
                  FROM propiedades p
                  LEFT JOIN vendedores v ON v.id = p.vendedorId
                  ORDER BY p.creado DESC, p.id DESC
                  LIMIT ?";

        return static::consultarSQL($query, [$cantidad], 'i');
    }

    public static function find(int $id): ?static {
        $query = "SELECT p.*, v.nombre AS vendedorNombre, v.apellido AS vendedorApellido
                  FROM propiedades p
                  LEFT JOIN vendedores v ON v.id = p.vendedorId
                  WHERE p.id = ?
                  LIMIT 1";

        $resultado = static::consultarSQL($query, [$id], 'i');

        return $resultado[0] ?? null;
    }

    public static function getErrores() {
        return self::$errores;
    }

    public function validar() {
        static::$errores = [];

        if(!$this->titulo){
            self::$errores[] = "Debes añadir un titulo";
        }

        if(!$this->precio) {
            self::$errores[] = "El precio es obligatorio.";
        } elseif (!is_numeric($this->precio) || (float) $this->precio <= 0) {
            self::$errores[] = "El precio debe ser un número mayor a 0.";
        }

        if( strlen($this->descripcion) < 50 ) {
            self::$errores[] = "La descripcion es obligatoria y debe tener al menos 50 caracteres";
        }

        if(!$this->habitaciones) {
            self::$errores[] = "El numero de habitaciones es obligatorio.";
        } elseif (filter_var($this->habitaciones, FILTER_VALIDATE_INT) === false || (int) $this->habitaciones < 1) {
            self::$errores[] = "El numero de habitaciones debe ser un entero mayor a 0.";
        }

        if(!$this->wc) {
            self::$errores[] = "El numero de baños es obligatorio.";
        } elseif (filter_var($this->wc, FILTER_VALIDATE_INT) === false || (int) $this->wc < 1) {
            self::$errores[] = "El numero de baños debe ser un entero mayor a 0.";
        }

        if(!$this->estacionamiento) {
            self::$errores[] = "El numero de lugares de estacionamiento es obligatorio.";
        } elseif (filter_var($this->estacionamiento, FILTER_VALIDATE_INT) === false || (int) $this->estacionamiento < 1) {
            self::$errores[] = "El numero de lugares de estacionamiento debe ser un entero mayor a 0.";
        }

        if(!$this->vendedorId) {
            self::$errores[] = "Elige al vendedor.";
        } elseif (filter_var($this->vendedorId, FILTER_VALIDATE_INT) === false || (int) $this->vendedorId < 1) {
            self::$errores[] = "El vendedor seleccionado no es válido.";
        }


        if(!$this->imagen) {
            self::$errores[] = "LA IMAGEN ES OBLIGATORIA";
        }


        return static::$errores;
    }
}
