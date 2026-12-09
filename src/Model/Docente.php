<?php

namespace Model;

class Docente extends Persona
{
    private string $especialidad;
    /** @var string[] */
    private array $cursosDictados = [];

    public function __construct(
        string $nombre,
        string $documento,
        string $correo,
        string $especialidad
    ) {
        parent::__construct($nombre, $documento, $correo);
        $this->especialidad = trim($especialidad);
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }

    public function asignarCurso(string $nombreCurso): void
    {
        if (!in_array($nombreCurso, $this->cursosDictados, true)) {
            $this->cursosDictados[] = $nombreCurso;
        }
    }

    /** @param float[] $notas */
    public function registrarCalificaciones(Curso $curso, Estudiante $estudiante, array $notas): void
    {
        $curso->registrarCalificaciones($estudiante, $notas);
    }

    public function getRol(): string
    {
        return "Docente";
    }

    public function mostrarInformacion(): string
    {
        $cursos = empty($this->cursosDictados)
            ? "Sin cursos asignados"
            : implode(", ", $this->cursosDictados);

        return sprintf(
            "[Docente] %s | Doc: %s | Correo: %s | Especialidad: %s | Cursos: %s",
            htmlspecialchars($this->getNombre()),
            htmlspecialchars($this->getDocumento()),
            htmlspecialchars($this->getCorreo()),
            htmlspecialchars($this->especialidad),
            htmlspecialchars($cursos)
        );
    }
}