<?php

namespace View;

use Model\InstitucionEducativa;
use Model\Persona;

class VistaAcademica
{
    public function mostrarTitulo(string $titulo): void
    {
        echo "<h2>=== {$titulo} ===</h2>";
    }

    public function mostrarSeparador(): void
    {
        echo str_repeat('-', 60) . "<br>";
    }

    public function mostrarError(string $mensaje): void
    {
        echo "<p style='color:#b91c1c; font-weight:bold;'>{$mensaje}</p>";
        echo '<p><a href="index.php">Volver a intentar</a></p>';
    }

    public function formularioCantidades(): void
    {
        echo '<form method="POST">';
        echo 'Cantidad de estudiantes a registrar: <input type="number" name="cant_est" min="1" max="20" required><br><br>';
        echo 'Cantidad de docentes a registrar: <input type="number" name="cant_doc" min="1" max="10" required><br><br>';
        echo 'Cantidad de personal administrativo: <input type="number" name="cant_adm" min="1" max="10" required><br><br>';
        echo '<button type="submit">Continuar al Registro</button>';
        echo '</form>';
    }

    public function formularioRegistroCompleto(int $cantEst, int $cantDoc, int $cantAdm): void
    {
        echo '<form method="POST">';
        echo "<input type='hidden' name='cant_est_ok' value='{$cantEst}'>";
        echo "<input type='hidden' name='cant_doc_ok' value='{$cantDoc}'>";
        echo "<input type='hidden' name='cant_adm_ok' value='{$cantAdm}'>";

        echo "<h3>Registro de Docentes</h3>";
        for ($i = 0; $i < $cantDoc; $i++) {
            echo "Docente #" . ($i + 1) . ": ";
            echo "Nombre <input type='text' name='doc_nombre[]' required> ";
            echo "Documento <input type='text' name='doc_documento[]' required> ";
            echo "Correo <input type='email' name='doc_correo[]' required> ";
            echo "Especialidad <input type='text' name='doc_especialidad[]' required><br><br>";
        }

        echo "<h3>Registro de Estudiantes (con mínimo 3 notas para el curso)</h3>";
        for ($i = 0; $i < $cantEst; $i++) {
            echo "Estudiante #" . ($i + 1) . ": ";
            echo "Nombre <input type='text' name='est_nombre[]' required> ";
            echo "Documento <input type='text' name='est_documento[]' required> ";
            echo "Correo <input type='email' name='est_correo[]' required> ";
            echo "Programa <input type='text' name='est_programa[]' required><br>";
            echo "&nbsp;&nbsp;Notas (mínimo 3, de 0.0 a 5.0): ";
            echo "<input type='number' step='0.1' min='0' max='5' name='est_nota1[]' required> ";
            echo "<input type='number' step='0.1' min='0' max='5' name='est_nota2[]' required> ";
            echo "<input type='number' step='0.1' min='0' max='5' name='est_nota3[]' required><br><br>";
        }

        echo "<h3>Registro de Personal Administrativo</h3>";
        for ($i = 0; $i < $cantAdm; $i++) {
            echo "Administrativo #" . ($i + 1) . ": ";
            echo "Nombre <input type='text' name='adm_nombre[]' required> ";
            echo "Documento <input type='text' name='adm_documento[]' required> ";
            echo "Correo <input type='email' name='adm_correo[]' required> ";
            echo "Cargo <input type='text' name='adm_cargo[]' required> ";
            echo "Área <input type='text' name='adm_area[]' required> ";
            echo "Proceso <input type='text' name='adm_proceso[]' required><br><br>";
        }

        echo "<h3>Curso a Crear</h3>";
        echo "Código: <input type='text' name='curso_codigo' value='POO-101' required> ";
        echo "Nombre: <input type='text' name='curso_nombre' value='Programación Orientada a Objetos' required><br><br>";
        echo '<button type="submit">Guardar y Mostrar Plataforma Académica</button>';
        echo '</form>';
    }

    public function mostrarTodaLaInformacion(InstitucionEducativa $institucion): void
    {
        $this->mostrarTitulo($institucion->getNombre());

        echo "<h3>Docentes</h3>";
        foreach ($institucion->getDocentes() as $docente) {
            echo $docente->mostrarInformacion() . "<br>";
        }
        $this->mostrarSeparador();

        echo "<h3>Estudiantes y Promedios</h3>";
        foreach ($institucion->getEstudiantes() as $estudiante) {
            echo $estudiante->mostrarInformacion() . "<br>";
        }
        $this->mostrarSeparador();

        echo "<h3>Personal Administrativo</h3>";
        foreach ($institucion->getAdministrativos() as $admin) {
            echo $admin->mostrarInformacion() . "<br>";
        }
        $this->mostrarSeparador();

        echo "<h3>Cursos</h3>";
        foreach ($institucion->getCursos() as $curso) {
            echo $curso->mostrarInformacion() . "<br>";
        }
        $this->mostrarSeparador();

        echo "<strong>Total de personas registradas (método de clase): "
            . Persona::getTotalPersonasRegistradas() . "</strong><br><br>";
        echo '<a href="index.php">Nuevo registro</a>';
    }
}
