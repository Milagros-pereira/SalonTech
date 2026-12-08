<?php

require_once __DIR__ . "/conexion.php";

class MaterialPersistencia
{
    private mysqli $db;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM materiales";
        $resultado = $this->db->query($sql);

        if (!$resultado) {
            return [];
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM materiales WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado ? $resultado->fetch_assoc() : null;
        $stmt->close();

        return $fila ?: null;
    }

    public function existeCodigo(string $codigo): bool
    {
        $sql = "SELECT id FROM materiales WHERE codigo = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado && $resultado->num_rows > 0;
        $stmt->close();

        return $existe;
    }

    public function registrar(string $nombre, string $codigo, string $estado = "disponible"): bool
    {
        $sql = "INSERT INTO materiales (nombre, codigo, estado) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sss", $nombre, $codigo, $estado);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }

    public function actualizarEstado(int $id, string $estado): bool
    {
        $sql = "UPDATE materiales SET estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $estado, $id);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }
}