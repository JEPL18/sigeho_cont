<?php
class ConfiguracionController extends Controller {

    public function index() {
        $this->requireAdmin('dashboard');

        $config  = new Configuracion($this->conn);
        $usuario = new Usuario($this->conn);
        $error = "";
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'guardar_fecha') {
            $nueva_fecha = trim($_POST['fecha_inicio_lapso']);

            if (empty($nueva_fecha)) {
                $error = "Debe seleccionar una fecha válida.";
            } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nueva_fecha) || !checkdate((int)substr($nueva_fecha, 5, 2), (int)substr($nueva_fecha, 8, 2), (int)substr($nueva_fecha, 0, 4))) {
                $error = "Debe seleccionar una fecha válida (AAAA-MM-DD).";
            } else {
                try {
                    $config->guardarFechaInicioLapso($nueva_fecha);
                    $success = "La fecha de inicio de lapso ha sido actualizada correctamente.";
                } catch(PDOException $e) {
                    error_log("SIGEHO Configuracion: " . $e->getMessage());
                    $error = "No se pudo actualizar la configuración. Inténtalo de nuevo.";
                }
            }
        }

        $fecha_actual = $config->fechaInicioLapso();

        $estado_2fa = $usuario->estado2fa($_SESSION['usuario_id']);

        $this->render('configuracion/index', [
            'error'        => $error,
            'success'      => $success,
            'fecha_actual' => $fecha_actual,
            'estado_2fa'   => $estado_2fa,
        ]);
    }
}
