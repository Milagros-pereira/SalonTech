<?php

require_once __DIR__ . "/conexion.php";

class PrestamoPersistencia
{
    private mysqli $db;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function obtenerActivos(): array
    {
        $sql = "SELECT
                    p.id,
                    p.fecha_prestamo,
                    p.fecha_devolucion,
                    p.estado,
                    e.nombre AS estudiante_nombre,
                    e.ci AS estudiante_ci,
                    e.grupo AS estudiante_grupo,
                    m.nombre AS material_nombre,
                    m.codigo AS material_codigo
                FROM prestamos p
                INNER JOIN estudiantes e ON p.estudiante_id = e.id
                INNER JOIN materiales m ON p.material_id = m.id
                WHERE p.estado = 'activo'
                ORDER BY p.fecha_prestamo DESC, p.id DESC";

        $resultado = $this->db->query($sql);

        if (!$resultado) {
            return [];
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId(int $prestamoId): ?array
    {
        $sql = "SELECT * FROM prestamos WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $prestamoId);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado ? $resultado->fetch_assoc() : null;
        $stmt->close();

        return $fila ?: null;
    }

    public function tienePrestamoActivo(int $materialId): bool
    {
        $sql = "SELECT id FROM prestamos WHERE material_id = ? AND estado = 'activo' LIMIT 1";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $materialId);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado && $resultado->num_rows > 0;
        $stmt->close();

        return $existe;
    }

    public function registrar(int $estudianteId, int $materialId, string $fechaPrestamo): bool
    {
        $sql = "INSERT INTO prestamos (estudiante_id, material_id, fecha_prestamo, estado)
                VALUES (?, ?, ?, 'activo')";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("iis", $estudianteId, $materialId, $fechaPrestamo);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }

    public function marcarDevuelto(int $prestamoId, string $fechaDevolucion): bool
    {
        $sql = "UPDATE prestamos
                SET fecha_devolucion = ?, estado = 'devuelto'
                WHERE id = ? AND estado = 'activo'";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $fechaDevolucion, $prestamoId);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }
}