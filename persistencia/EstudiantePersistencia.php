<?php

require_once __DIR__ . "/conexion.php";

class EstudiantePersistencia
{
    private mysqli $db;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT id, nombre, ci, grupo FROM estudiantes ORDER BY nombre ASC";
        $resultado = $this->db->query($sql);

        if (!$resultado) {
            return [];
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorCi(string $ci): ?array
    {
        $sql = "SELECT id, nombre, ci, grupo FROM estudiantes WHERE ci = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $ci);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $stmt->close();

        return $fila ?: null;
    }

    public function registrar(string $nombre, string $ci, string $grupo): bool
    {
        $sql = "INSERT INTO estudiantes (nombre, ci, grupo) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sss", $nombre, $ci, $grupo);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }
}