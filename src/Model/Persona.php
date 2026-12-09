<?php

namespace Model;

use InvalidArgumentException;

abstract class Persona
{
    private string $nombre;
    private string $documento;
    private string $correo;

    private static int $totalPersonasRegistradas = 0;

    public function __construct(string $nombre, string $documento, string $correo)
    {
        if (trim($nombre) === '') {
            throw new InvalidArgumentException("El nombre no puede estar vacío.");
        }
        if (!self::validarDocumentoNumerico($documento)) {
            throw new InvalidArgumentException("El documento debe contener únicamente números.");
        }
        if (!self::validarCorreo($correo)) {
            throw new InvalidArgumentException("El correo electrónico no es válido.");
        }
        $this->nombre = trim($nombre);
        $this->documento = trim($documento);
        $this->correo = trim($correo);
        self::$totalPersonasRegistradas++;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDocumento(): string
    {
        return $this->documento;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }

    // Método estático para validar que el documento contenga únicamente números
    public static function validarDocumentoNumerico(string $documento): bool
    {
        return preg_match('/^\d+$/', trim($documento)) === 1;
    }

    // Método para validar formato de correo electrónico
    public static function validarCorreo(string $correo): bool
    {
        return filter_var(trim($correo), FILTER_VALIDATE_EMAIL) !== false;
    }

    // Método de clase para mostrar el total de personas registradas
    public static function getTotalPersonasRegistradas(): int
    {
        return self::$totalPersonasRegistradas;
    }

    abstract public function getRol(): string;

    abstract public function mostrarInformacion(): string;
}