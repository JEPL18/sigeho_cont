<?php
class SeccionController extends Controller {

    public function index() {
        $this->requireLogin();

        $filtro_trayecto = -1;
        if (isset($_GET['trayecto']) && $_GET['trayecto'] !== '' && preg_match('/^\d+$/', $_GET['trayecto']) && (int)$_GET['trayecto'] <= 4) { $filtro_trayecto = (int)$_GET['trayecto']; }
        $filtro_trimestre = 0;
        if (isset($_GET['trimestre']) && $_GET['trimestre'] !== '' && preg_match('/^\d+$/', $_GET['trimestre']) && (int)$_GET['trimestre'] >= 1 && (int)$_GET['trimestre'] <= 3) { $filtro_trimestre = (int)$_GET['trimestre']; }

        $seccion = new Seccion($this->conn);
        $secciones = $seccion->filtrar($filtro_trayecto, $filtro_trimestre);
        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';

        $this->render('secciones/index', [
            'secciones'        => $secciones,
            'msg'              => $msg,
            'filtro_trayecto'  => $filtro_trayecto,
            'filtro_trimestre' => $filtro_trimestre,
        ]);
    }

    public function nuevo() {
        $this->requireAdmin('secciones');

        $seccion = new Seccion($this->conn);
        $error = ""; $success = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $codigo = trim(strtoupper($_POST['codigo']));
            $trayecto = $_POST['trayecto'];
            $trimestre_raw = $_POST['trimestre'] ?? '';
            $cantidad_raw = $_POST['cantidad_alumnos'] ?? '';

            if (empty($codigo) || $trayecto === '' || $trimestre_raw === '' || $cantidad_raw === '') {
                $error = "Todos los campos son obligatorios.";
            } elseif (!preg_match('/^[A-Za-z0-9\-]+$/', $codigo)) {
                $error = "El código solo admite letras, números y guiones.";
            } elseif (!preg_match('/^\d+$/', $trayecto) || (int)$trayecto < 0 || (int)$trayecto > 4) {
                $error = "El trayecto debe estar entre Inicial (0) y 4.";
            } elseif (!preg_match('/^\d+$/', $trimestre_raw) || (int)$trimestre_raw < 1 || (int)$trimestre_raw > 3) {
                $error = "El trimestre debe estar entre 1 y 3.";
            } elseif (!preg_match('/^\d+$/', $cantidad_raw) || (int)$cantidad_raw < 1 || (int)$cantidad_raw > 100) {
                $error = "La matrícula por sección debe estar entre 1 y 100 alumnos.";
            } else {
                $trayecto = (int)$trayecto;
                $trimestre = (int)$trimestre_raw;
                $cantidad_alumnos = (int)$cantidad_raw;
                try {
                    if ($seccion->existeCodigo($codigo)) {
                        $error = "Ya existe una sección registrada con ese código.";
                    } else {
                        $seccion->create($codigo, $trayecto, $trimestre, $cantidad_alumnos);
                        $this->bitacora("Creó sección: " . $codigo);
                        $success = "Sección registrada correctamente.";
                    }
                } catch(PDOException $e) {
                    error_log("SIGEHO Seccion guardar: " . $e->getMessage());
                    $error = "No se pudo guardar la sección. Inténtalo de nuevo.";
                }
            }
        }

        $this->render('secciones/form', [
            'modo'    => 'nuevo',
            'error'   => $error,
            'success' => $success,
            'datos'   => null,
        ]);
    }

    public function editar() {
        $this->requireAdmin('secciones');

        $seccion = new Seccion($this->conn);
        $error = ""; $success = "";

        if (!isset($_GET['id'])) { $this->redirect('secciones'); }
        $id = (int)$_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $codigo = trim(strtoupper($_POST['codigo']));
            $trayecto = $_POST['trayecto'];
            $trimestre_raw = $_POST['trimestre'] ?? '';
            $cantidad_raw = $_POST['cantidad_alumnos'] ?? '';

            if (empty($codigo) || $trayecto === '' || $trimestre_raw === '' || $cantidad_raw === '') {
                $error = "Todos los campos son obligatorios.";
            } elseif (!preg_match('/^[A-Za-z0-9\-]+$/', $codigo)) {
                $error = "El código solo admite letras, números y guiones.";
            } elseif (!preg_match('/^\d+$/', $trayecto) || (int)$trayecto < 0 || (int)$trayecto > 4) {
                $error = "El trayecto debe estar entre Inicial (0) y 4.";
            } elseif (!preg_match('/^\d+$/', $trimestre_raw) || (int)$trimestre_raw < 1 || (int)$trimestre_raw > 3) {
                $error = "El trimestre debe estar entre 1 y 3.";
            } elseif (!preg_match('/^\d+$/', $cantidad_raw) || (int)$cantidad_raw < 1 || (int)$cantidad_raw > 100) {
                $error = "La matrícula por sección debe estar entre 1 y 100 alumnos.";
            } else {
                $trayecto = (int)$trayecto;
                $trimestre = (int)$trimestre_raw;
                $cantidad_alumnos = (int)$cantidad_raw;
                try {
                    if ($seccion->existeCodigo($codigo, $id)) {
                        $error = "Este código ya pertenece a otra sección.";
                    } else {
                        $seccion->update($id, $codigo, $trayecto, $trimestre, $cantidad_alumnos);
                        $this->bitacora("Modificó sección: " . $codigo . " (ID " . $id . ")");
                        $success = "Sección actualizada correctamente.";
                    }
                } catch(PDOException $e) {
                    error_log("SIGEHO Seccion actualizar: " . $e->getMessage());
                    $error = "No se pudo actualizar la sección. Inténtalo de nuevo.";
                }
            }
        }

        $datos = $seccion->find($id);
        if (!$datos) { $this->redirect('secciones'); }

        $this->render('secciones/form', [
            'modo'    => 'editar',
            'error'   => $error,
            'success' => $success,
            'datos'   => $datos,
            'id'      => $id,
        ]);
    }

    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('secciones');
        }
        $this->requireAdmin('secciones');

        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];

            $datos = (new Seccion($this->conn))->find($id);

            try {
                $seccion = new Seccion($this->conn);
                $seccion->delete($id);
                $this->bitacora("Eliminó sección: " . ($datos['codigo'] ?? '') . " (ID " . $id . ")");
                $this->redirect('secciones', ['msg' => 'eliminado']);
            } catch(PDOException $e) {

                $this->redirect('secciones', ['msg' => 'error_uso']);
            }
        } else {
            $this->redirect('secciones');
        }
    }

    public function sugerir() {
        $this->requireAdmin('secciones');

        $seccion = new Seccion($this->conn);
        $aula = new Aula($this->conn);
        $error = "";
        $sugerencia = null;
        $matricula = 0;
        $capacidad = 0;
        $aula_id = 0;
        $trayecto = -1;
        $trimestre = 0;
        $prefijo = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = $_POST['accion'] ?? '';
            if ($accion === 'aplicar') {
                $matricula = (int)($_POST['matricula'] ?? 0);
                $capacidad = (int)($_POST['capacidad'] ?? 0);
                $trayecto_raw = $_POST['trayecto'] ?? '';
                $trimestre_raw = $_POST['trimestre'] ?? '';
                $prefijo = trim($_POST['prefijo'] ?? '');
                if ($matricula <= 0 || $capacidad <= 0 || $trayecto_raw === '' || !preg_match('/^\d+$/', $trayecto_raw) || (int)$trayecto_raw > 4 || $trimestre_raw === '' || !preg_match('/^\d+$/', $trimestre_raw) || (int)$trimestre_raw < 1 || (int)$trimestre_raw > 3 || $prefijo === '' || strlen($prefijo) > 10 || !preg_match('/^[A-Za-z0-9]+$/', $prefijo)) {
                    $error = "Para crear las secciones hacen falta matrícula, capacidad, trayecto, trimestre y prefijo válidos.";
                } else {
                    $trayecto = (int)$trayecto_raw;
                    $trimestre = (int)$trimestre_raw;
                    $capacidad = min($capacidad, 100);
                    $sugerencia = $seccion->sugerirCantidad($matricula, $capacidad);
                    if ($sugerencia === null) {
                        $error = "Matrícula y capacidad deben ser mayores que cero.";
                    } else {
                        try {
                            $creadas = $seccion->crearSugeridas($sugerencia['distribucion'], $trayecto, $trimestre, strtoupper($prefijo));
                            $this->bitacora("Creó " . count($creadas) . " secciones sugeridas: " . implode(', ', $creadas));
                            $this->redirect('secciones', ['msg' => 'secciones_creadas', 'n' => count($creadas)]);
                        } catch(PDOException $e) {
                            error_log("SIGEHO Seccion crear sugeridas: " . $e->getMessage());
                            $error = "No se pudieron crear las secciones. Inténtalo de nuevo.";
                        }
                    }
                }
            } else {
                $matricula = (int)($_POST['matricula'] ?? 0);
                $aula_id = (int)($_POST['aula_id'] ?? 0);
                if ($aula_id > 0) {
                    $datos_aula = $aula->find($aula_id);
                    if (!$datos_aula) {
                        $error = "Aula no encontrada.";
                    } elseif ($datos_aula['estado'] !== 'OPERATIVA') {
                        $error = "El aula no está OPERATIVA.";
                    } else {
                        $capacidad = (int)$datos_aula['capacidad'];
                    }
                } else {
                    $capacidad = (int)($_POST['capacidad'] ?? 0);
                }
                if ($error === '') {
                    if ($matricula <= 0 || $capacidad <= 0) {
                        $error = "Indica una matrícula proyectada y una capacidad por sección mayores que cero.";
                    } else {
                        $capacidad = min($capacidad, 100);
                        $sugerencia = $seccion->sugerirCantidad($matricula, $capacidad);
                    }
                }
            }
        }

        $aulas = $aula->catalogoOperativas();

        $this->render('secciones/sugerir', [
            'error'      => $error,
            'sugerencia' => $sugerencia,
            'matricula'  => $matricula,
            'capacidad'  => $capacidad,
            'aula_id'    => $aula_id,
            'aulas'      => $aulas,
            'trayecto'   => $trayecto,
            'trimestre'  => $trimestre,
            'prefijo'    => $prefijo,
        ]);
    }
}
