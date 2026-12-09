<?php

header('Content-Type: text/html; charset=UTF-8');

use Controller\AcademicaController;
use View\VistaAcademica;

// Une automáticamente las carpetas model/, controller/, view/ en la raíz (y también soporta src/)
spl_autoload_register(function (string $class) {
    $parts = explode("\\", $class);
    $file = array_pop($parts) . ".php";
    $folder = implode("/", $parts);
    $folderLower = strtolower($folder);

    $rutas = [
        __DIR__ . "/{$folderLower}/{$file}",
        __DIR__ . "/{$folder}/{$file}",
        __DIR__ . "/src/{$folder}/{$file}",
        __DIR__ . "/src/{$folderLower}/{$file}",
    ];

    foreach ($rutas as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }

    die("No se encontró el archivo para la clase {$class}. Rutas verificadas: " . implode(" | ", $rutas));
});

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CFT - Plataforma Académica</title>
</head>
<body>
<?php
$vista = new VistaAcademica();
$controller = new AcademicaController($vista);
$controller->ejecutar();
?>
</body>
</html>
Punto 5 · Centro de Formación Tecnológica — Plataforma Académica