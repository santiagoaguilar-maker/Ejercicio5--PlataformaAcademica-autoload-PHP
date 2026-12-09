<?php

namespace Model;

class InstitucionEducativa
{
    private string $nombre;
    /** @var Estudiante[] */
    private array $estudiantes = [];
    /** @var Docente[] */
    private array $docentes = [];
    /** @var PersonalAdministrativo[] */
    private array $administrativos = [];
    /** @var Curso[] */
    private array $cursos = [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function agregarEstudiante(Estudiante $e): void
    {
        $this->estudiantes[] = $e;
    }

    public function agregarDocente(Docente $d): void
    {
        $this->docentes[] = $d;
    }

    public function agregarAdministrativo(PersonalAdministrativo $a): void
    {
        $this->administrativos[] = $a;
    }

    public function agregarCurso(Curso $c): void
    {
        $this->cursos[] = $c;
    }

    /** @return Estudiante[] */
    public function getEstudiantes(): array
    {
        return $this->estudiantes;
    }

    /** @return Docente[] */
    public function getDocentes(): array
    {
        return $this->docentes;
    }

    /** @return PersonalAdministrativo[] */
    public function getAdministrativos(): array
    {
        return $this->administrativos;
    }

    /** @return Curso[] */
    public function getCursos(): array
    {
        return $this->cursos;
    }
}