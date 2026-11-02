<?php

namespace Model;

class Vendedor extends ActiveRecord {
    protected static $columnasDB = ['id', 'nombre', 'apellido', 'telefono'];
    protected static $tabla = 'vendedores';

    public $id;
    public $nombre;
    public $apellido;
    public $telefono;

    public function __construct($args = [])
    {
        $this->id = '';
        $this->nombre = self::valorEscalar($args['nombre'] ?? '');
        $this->apellido = self::valorEscalar($args['apellido'] ?? '');
        $this->telefono = self::valorEscalar($args['telefono'] ?? '');
    }

    public function validar() {
        static::$errores = [];

        if(!$this->nombre){
            self::$errores[] = "Debes añadir un nombre";
        }
        if(!$this->apellido){
            self::$errores[] = "Debes añadir un apellido";
        }
        if(!$this->telefono){
            self::$errores[] = "Debes añadir un telefono";
        }

        if($this->telefono && !preg_match('/^[0-9]{8,10}$/', $this->telefono)) {
            self::$errores[] = "Formato de telefono no valido";
        }

        return self::$errores;
    }
}
