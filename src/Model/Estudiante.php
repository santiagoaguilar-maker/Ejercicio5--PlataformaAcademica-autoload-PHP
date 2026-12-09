<?php

namespace Model;

use InvalidArgumentException;

class Estudiante extends Persona
{
    private string $programa;
    /** @var array<string, float[]> */
    private array $notasPorCurso = [];

    public function __construct(
        string $nombre,
        string $documento,
        string $correo,
        string $programa
    ) {
        parent::__construct($nombre, $documento, $correo);
        $this->programa = trim($programa);
    }

    public function getPrograma(): string
    {
        return $this->programa;
    }

    public function inscribirEnCurso(string $nombreCurso): void
    {
        if (!isset($this->notasPorCurso[$nombreCurso])) {
            $this->notasPorCurso[$nombreCurso] = [];
        }
    }

    /** @param float[] $notas */
    public function registrarNotasCurso(string $nombreCurso, array $notas): void
    {
        if (count($notas) < 3) {
            throw new InvalidArgumentException("Se requieren mínimo 3 notas por estudiante y curso.");
        }
        foreach ($notas as $nota) {
            if ($nota < 0.0 || $nota > 5.0) {
                throw new InvalidArgumentException("Cada nota debe estar entre 0.0 y 5.0.");
            }
        }
        $this->inscribirEnCurso($nombreCurso);
        $this->notasPorCurso[$nombreCurso] = array_map('floatval', $notas);
    }

    public function calcularPromedioCurso(string $nombreCurso): float
    {
        $notas = $this->notasPorCurso[$nombreCurso] ?? [];
        if (count($notas) === 0) {
            return 0.0;
        }
        return round(array_sum($notas) / count($notas), 2);
    }

    public function calcularPromedioGeneral(): float
    {
        $promedios = [];
        foreach ($this->notasPorCurso as $curso => $notas) {
            if (count($notas) > 0) {
                $promedios[] = $this->calcularPromedioCurso($curso);
            }
        }
        if (count($promedios) === 0) {
            return 0.0;
        }
        return round(array_sum($promedios) / count($promedios), 2);
    }

    /** @return array<string, float[]> */
    public function getNotasPorCurso(): array
    {
        return $this->notasPorCurso;
    }

    public function getRol(): string
    {
        return "Estudiante";
    }

    public function mostrarInformacion(): string
    {
        $detalle = sprintf(
            "[Estudiante] %s | Doc: %s | Correo: %s | Programa: %s | Promedio General: %.2f",
            htmlspecialchars($this->getNombre()),
            htmlspecialchars($this->getDocumento()),
            htmlspecialchars($this->getCorreo()),
            htmlspecialchars($this->programa),
            $this->calcularPromedioGeneral()
        );

        foreach ($this->notasPorCurso as $curso => $notas) {
            $prom = $this->calcularPromedioCurso($curso);
            $lista = implode(", ", $notas);
            $detalle .= "<br>&nbsp;&nbsp;-> Curso: " . htmlspecialchars($curso) . " | Notas: [{$lista}] | Promedio: {$prom}";
        }
        return $detalle;
    }
}