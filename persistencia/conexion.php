<?php

class Conexion
{
    private string $host = "localhost";
    private string $usuario = "root";
    private string $clave = "";
    private string $baseDatos = "salontech_db";

    public function conectar(): mysqli
    {
        $conexion = new mysqli(
            $this->host,
            $this->usuario,
            $this->clave,
            $this->baseDatos
        );

        if ($conexion->connect_error) {
            die("Error de conexión a la base de datos: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8mb4");

        return $conexion;
    }
}