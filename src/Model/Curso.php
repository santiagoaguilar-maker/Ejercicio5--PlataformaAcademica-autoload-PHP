<?php

namespace Model;

class Curso
{
    private string $codigo;
    private string $nombre;
    private ?Docente $docenteAsignado = null;
    /** @var Estudiante[] */
    private array $estudiantesInscritos = [];

    public function __construct(string $codigo, string $nombre)
    {
        $this->codigo = strtoupper(trim($codigo));
        $this->nombre = trim($nombre);
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function asignarDocente(Docente $docente): void
    {
        $this->docenteAsignado = $docente;
        $docente->asignarCurso($this->nombre);
    }

    public function inscribirEstudiante(Estudiante $estudiante): void
    {
        $this->estudiantesInscritos[] = $estudiante;
        $estudiante->inscribirEnCurso($this->nombre);
    }

    /** @param float[] $notas */
    public function registrarCalificaciones(Estudiante $estudiante, array $notas): void
    {
        $estudiante->registrarNotasCurso($this->nombre, $notas);
    }

    public function mostrarInformacion(): string
    {
        $doc = $this->docenteAsignado ? $this->docenteAsignado->getNombre() : "Sin docente";
        return sprintf(
            "Curso %s - %s | Docente: %s | Inscritos: %d",
            htmlspecialchars($this->codigo),
            htmlspecialchars($this->nombre),
            htmlspecialchars($doc),
            count($this->estudiantesInscritos)
        );
    }
}