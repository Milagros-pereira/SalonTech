<?php

require_once __DIR__ . "/../persistencia/MaterialPersistencia.php";

class MaterialLogica
{
    private MaterialPersistencia $persistencia;

    public function __construct()
    {
        $this->persistencia = new MaterialPersistencia();
    }

    public function listarMateriales(): array
    {
        return $this->persistencia->obtenerTodos();
    }

    public function registrarMaterial(string $nombre, string $codigo, string $estado = "disponible"): array
    {
        $nombre = trim($nombre);
        $codigo = strtoupper(trim($codigo));
        $estadosPermitidos = ["disponible", "prestado"];

        if ($nombre === "" || $codigo === "") {
            return [
                "ok" => false,
                "mensaje" => "El nombre y el código del material son obligatorios."
            ];
        }

        if (!in_array($estado, $estadosPermitidos, true)) {
            return [
                "ok" => false,
                "mensaje" => "El estado del material no es válido."
            ];
        }

        if ($this->persistencia->existeCodigo($codigo)) {
            return [
                "ok" => false,
                "mensaje" => "Ya existe un material registrado con el código {$codigo}."
            ];
        }

        $guardado = $this->persistencia->registrar($nombre, $codigo, $estado);

        if (!$guardado) {
            return [
                "ok" => false,
                "mensaje" => "No se pudo registrar el material."
            ];
        }

        return [
            "ok" => true,
            "mensaje" => "Material registrado correctamente."
        ];
    }

    public function cambiarEstado(int $id, string $estado): bool
    {
        $estadosPermitidos = ["disponible", "prestado"];

        if ($id <= 0 || !in_array($estado, $estadosPermitidos, true)) {
            return false;
        }

        return $this->persistencia->actualizarEstado($id, $estado);
    }
}