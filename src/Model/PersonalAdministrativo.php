<?php

namespace Model;

class PersonalAdministrativo extends Persona
{
    private string $cargo;
    private string $area;
    /** @var string[] */
    private array $procesosGestionados = [];

    public function __construct(
        string $nombre,
        string $documento,
        string $correo,
        string $cargo,
        string $area
    ) {
        parent::__construct($nombre, $documento, $correo);
        $this->cargo = trim($cargo);
        $this->area = trim($area);
    }

    public function gestionarProcesoAcademico(string $proceso): void
    {
        $limpio = trim($proceso);
        if ($limpio !== '' && !in_array($limpio, $this->procesosGestionados, true)) {
            $this->procesosGestionados[] = $limpio;
        }
    }

    public function getRol(): string
    {
        return "Personal Administrativo";
    }

    public function mostrarInformacion(): string
    {
        $procesos = empty($this->procesosGestionados)
            ? "Sin procesos registrados"
            : implode(", ", $this->procesosGestionados);

        return sprintf(
            "[Administrativo] %s | Doc: %s | Correo: %s | Cargo: %s (%s) | Procesos: %s",
            htmlspecialchars($this->getNombre()),
            htmlspecialchars($this->getDocumento()),
            htmlspecialchars($this->getCorreo()),
            htmlspecialchars($this->cargo),
            htmlspecialchars($this->area),
            htmlspecialchars($procesos)
        );
    }
}