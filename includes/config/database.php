<?php

function conectarDB() : mysqli {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $db = new mysqli(
            $_ENV['DB_HOST'],
            $_ENV['DB_USER'],
            $_ENV['DB_PASS'],
            $_ENV['DB_NAME']
        );

        $db->set_charset('utf8mb4');

        return $db;
    } catch (mysqli_sql_exception $e) {
        error_log('Error de conexión a MySQL: ' . $e->getMessage());
        http_response_code(500);
        exit('No se pudo conectar a la base de datos.');
    }
}
