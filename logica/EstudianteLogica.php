<?php

require_once __DIR__ . "/../persistencia/EstudiantePersistencia.php";

class EstudianteLogica
{
    private EstudiantePersistencia $persistencia;

    public function __construct()
    {
        $this->persistencia = new EstudiantePersistencia();
    }

    public function listarEstudiantes(): array
    {
        return $this->persistencia->obtenerTodos();
    }

    public function buscarEstudiantePorCi(string $ci): ?array
    {
        $ciLimpia = trim($ci);

        if ($ciLimpia === "") {
            return null;
        }

        return $this->persistencia->buscarPorCi($ciLimpia);
    }

    public function registrarEstudiante(string $nombre, string $ci, string $grupo): array
    {
        $nombre = trim($nombre);
        $ci = trim($ci);
        $grupo = strtoupper(trim($grupo));

        if ($nombre === "" || $ci === "" || $grupo === "") {
            return [
                "ok" => false,
                "mensaje" => "El nombre, la cédula y el grupo son obligatorios."
            ];
        }

        if ($this->persistencia->buscarPorCi($ci) !== null) {
            return [
                "ok" => false,
                "mensaje" => "Ya existe un estudiante registrado con esa cédula."
            ];
        }

        $guardado = $this->persistencia->registrar($nombre, $ci, $grupo);

        if (!$guardado) {
            return [
                "ok" => false,
                "mensaje" => "No se pudo registrar el estudiante."
            ];
        }

        return [
            "ok" => true,
            "mensaje" => "Estudiante registrado correctamente."
        ];
    }
}