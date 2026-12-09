<?php

namespace Controller;

use InvalidArgumentException;
use Model\Curso;
use Model\Docente;
use Model\Estudiante;
use Model\InstitucionEducativa;
use Model\PersonalAdministrativo;
use View\VistaAcademica;

class AcademicaController
{
    private VistaAcademica $vista;

    public function __construct(VistaAcademica $vista)
    {
        $this->vista = $vista;
    }

    public function ejecutar(): void
    {
        $this->vista->mostrarTitulo("Centro de Formación Tecnológica");

        if (isset($_POST['cant_est_ok'], $_POST['cant_doc_ok'], $_POST['cant_adm_ok'])) {
            $cantEst = (int) $_POST['cant_est_ok'];
            $cantDoc = (int) $_POST['cant_doc_ok'];
            $cantAdm = (int) $_POST['cant_adm_ok'];

            $cft = new InstitucionEducativa("Centro de Formación Tecnológica");
            $docentes = [];
            $estudiantes = [];

            try {
                for ($i = 0; $i < $cantDoc; $i++) {
                    $docente = new Docente(
                        $_POST['doc_nombre'][$i] ?? '',
                        $_POST['doc_documento'][$i] ?? '',
                        $_POST['doc_correo'][$i] ?? '',
                        $_POST['doc_especialidad'][$i] ?? ''
                    );
                    $docentes[] = $docente;
                    $cft->agregarDocente($docente);
                }

                for ($i = 0; $i < $cantEst; $i++) {
                    $estudiante = new Estudiante(
                        $_POST['est_nombre'][$i] ?? '',
                        $_POST['est_documento'][$i] ?? '',
                        $_POST['est_correo'][$i] ?? '',
                        $_POST['est_programa'][$i] ?? ''
                    );
                    $estudiantes[] = $estudiante;
                    $cft->agregarEstudiante($estudiante);
                }

                for ($i = 0; $i < $cantAdm; $i++) {
                    $admin = new PersonalAdministrativo(
                        $_POST['adm_nombre'][$i] ?? '',
                        $_POST['adm_documento'][$i] ?? '',
                        $_POST['adm_correo'][$i] ?? '',
                        $_POST['adm_cargo'][$i] ?? '',
                        $_POST['adm_area'][$i] ?? ''
                    );
                    $admin->gestionarProcesoAcademico($_POST['adm_proceso'][$i] ?? '');
                    $cft->agregarAdministrativo($admin);
                }

                $curso = new Curso(
                    $_POST['curso_codigo'] ?? 'POO-101',
                    $_POST['curso_nombre'] ?? 'Programación Orientada a Objetos'
                );
                if (!empty($docentes)) {
                    $curso->asignarDocente($docentes[0]);
                }

                foreach ($estudiantes as $idx => $est) {
                    $curso->inscribirEstudiante($est);
                    $notas = [
                        (float) ($_POST['est_nota1'][$idx] ?? 0),
                        (float) ($_POST['est_nota2'][$idx] ?? 0),
                        (float) ($_POST['est_nota3'][$idx] ?? 0),
                    ];
                    if (!empty($docentes)) {
                        $docentes[0]->registrarCalificaciones($curso, $est, $notas);
                    } else {
                        $curso->registrarCalificaciones($est, $notas);
                    }
                }

                $cft->agregarCurso($curso);
                $this->vista->mostrarTodaLaInformacion($cft);
            } catch (InvalidArgumentException $e) {
                $this->vista->mostrarError("Error de validación: " . $e->getMessage());
            }
            return;
        }

        if (isset($_POST['cant_est'], $_POST['cant_doc'], $_POST['cant_adm'])) {
            $this->vista->formularioRegistroCompleto(
                max(1, (int) $_POST['cant_est']),
                max(1, (int) $_POST['cant_doc']),
                max(1, (int) $_POST['cant_adm'])
            );
            return;
        }

        $this->vista->formularioCantidades();
    }
}
