<?php

require_once __DIR__ . "/../persistencia/PrestamoPersistencia.php";
require_once __DIR__ . "/../persistencia/MaterialPersistencia.php";

class PrestamoLogica
{
    private PrestamoPersistencia $persistencia;
    private MaterialPersistencia $materialPersistencia;

    public function __construct()
    {
        $this->persistencia = new PrestamoPersistencia();
        $this->materialPersistencia = new MaterialPersistencia();
    }

    public function listarPrestamosActivos(): array
    {
        return $this->persistencia->obtenerActivos();
    }

    public function registrarPrestamo(int $estudianteId, int $materialId, string $fechaPrestamo = ""): array
    {
        $fecha = trim($fechaPrestamo) !== "" ? trim($fechaPrestamo) : date("Y-m-d");

        if ($estudianteId <= 0 || $materialId <= 0) {
            return [
                "ok" => false,
                "mensaje" => "Debés seleccionar un estudiante y un material válidos."
            ];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return [
                "ok" => false,
                "mensaje" => "La fecha del préstamo no tiene un formato válido (AAAA-MM-DD)."
            ];
        }

        $material = $this->materialPersistencia->buscarPorId($materialId);

        if (!$material) {
            return [
                "ok" => false,
                "mensaje" => "El material seleccionado no existe."
            ];
        }

        if (($material["estado"] ?? "") !== "disponible" || $this->persistencia->tienePrestamoActivo($materialId)) {
            return [
                "ok" => false,
                "mensaje" => "El material seleccionado ya se encuentra prestado y no está disponible."
            ];
        }

        $guardado = $this->persistencia->registrar($estudianteId, $materialId, $fecha);

        if (!$guardado) {
            return [
                "ok" => false,
                "mensaje" => "No se pudo registrar el préstamo."
            ];
        }

        $this->materialPersistencia->actualizarEstado($materialId, "prestado");

        return [
            "ok" => true,
            "mensaje" => "Préstamo registrado correctamente."
        ];
    }

    public function devolverPrestamo(int $prestamoId, string $fechaDevolucion = ""): array
    {
        $fecha = trim($fechaDevolucion) !== "" ? trim($fechaDevolucion) : date("Y-m-d");

        if ($prestamoId <= 0) {
            return [
                "ok" => false,
                "mensaje" => "El identificador del préstamo no es válido."
            ];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return [
                "ok" => false,
                "mensaje" => "La fecha de devolución no tiene un formato válido (AAAA-MM-DD)."
            ];
        }

        $prestamo = $this->persistencia->obtenerPorId($prestamoId);

        if (!$prestamo) {
            return [
                "ok" => false,
                "mensaje" => "No se encontró el préstamo indicado."
            ];
        }

        $actualizado = $this->persistencia->marcarDevuelto($prestamoId, $fecha);

        if (!$actualizado) {
            return [
                "ok" => false,
                "mensaje" => "No se pudo registrar la devolución. Verificá que el préstamo esté activo."
            ];
        }

        if (!empty($prestamo["material_id"])) {
            $this->materialPersistencia->actualizarEstado((int) $prestamo["material_id"], "disponible");
        }

        return [
            "ok" => true,
            "mensaje" => "Devolución registrada correctamente."
        ];
    }
}