<?php
$es_nuevo = ($modo === 'nuevo');
$form_action = $es_nuevo ? $this->url('horarios/nuevo') : $this->url('horarios/editar', ['id' => $id]);
$dias = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
?>
<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <h2 class="fw-bold mb-0 text-dark">
        <?php if ($es_nuevo): ?>
            <i class="bi bi-calendar-plus text-danger me-2"></i> Asignar Bloque de Clase
        <?php else: ?>
            <i class="bi bi-pencil-square text-primary me-2"></i> Editar Bloque de Clase
        <?php endif; ?>
    </h2>
    <a href="<?= $this->url('horarios'); ?>" class="btn btn-outline-secondary" aria-label="Volver a la gestión de horarios"><i class="bi bi-arrow-left"></i> Volver</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <?php if($error): ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success" role="alert"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <form action="<?= $form_action; ?>" method="POST">
    <?= csrf_field() ?>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sección</label>
                    <select name="seccion_id" class="form-select" aria-label="Seleccionar la sección" required>
                        <option value="" disabled <?= $es_nuevo ? 'selected' : ''; ?>>Seleccione la sección...</option>
                        <?php foreach($secciones as $s):
                            $texto_tray = ($s['trayecto'] == 0) ? 'Inicial' : 'T'.$s['trayecto'];
                        ?>
                            <option value="<?= $s['id']; ?>" data-alumnos="<?= $s['cantidad_alumnos']; ?>" <?= (!$es_nuevo && $datos['seccion_id'] == $s['id']) ? 'selected' : ''; ?>>
                                <?= $texto_tray . " - " . htmlspecialchars($s['codigo']) . " (" . $s['cantidad_alumnos'] . " Alumnos)"; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Materia</label>
                    <select name="materia_id" class="form-select" aria-label="Seleccionar la materia" required>
                        <option value="" disabled <?= $es_nuevo ? 'selected' : ''; ?>>Seleccione la materia...</option>
                        <?php foreach($materias as $m): ?>
                            <option value="<?= $m['id']; ?>" <?= (!$es_nuevo && $datos['materia_id'] == $m['id']) ? 'selected' : ''; ?>><?= htmlspecialchars($m['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold"><?= $es_nuevo ? 'Profesor (Solo Activos)' : 'Profesor'; ?></label>
                    <select name="profesor_id" class="form-select" aria-label="Seleccionar el profesor" required>
                        <option value="" disabled <?= $es_nuevo ? 'selected' : ''; ?>>Seleccione el docente...</option>
                        <?php foreach($profesores as $p): ?>
                            <option value="<?= $p['id']; ?>" <?= (!$es_nuevo && $datos['profesor_id'] == $p['id']) ? 'selected' : ''; ?>><?= htmlspecialchars($p['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold"><?= $es_nuevo ? 'Aula (Solo Operativas)' : 'Aula'; ?></label>
                    <select name="aula_id" class="form-select" aria-label="Seleccionar el aula" required>
                        <option value="" disabled <?= $es_nuevo ? 'selected' : ''; ?>>Seleccione el aula...</option>
                        <?php foreach($aulas as $a): ?>
                            <option value="<?= $a['id']; ?>" data-capacidad="<?= $a['capacidad']; ?>" <?= (!$es_nuevo && $datos['aula_id'] == $a['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($a['codigo']) . " (Cap: " . $a['capacidad'] . " alumnos)"; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-4 bg-light p-3 rounded">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Día</label>
                    <select name="dia_semana" class="form-select" aria-label="Seleccionar el día de la semana">
                        <?php foreach($dias as $d): ?>
                            <option value="<?= $d; ?>" <?= (!$es_nuevo && $datos['dia_semana'] == $d) ? 'selected' : ''; ?>>
                                <?= ($d == 'Miercoles') ? 'Miércoles' : (($d == 'Sabado') ? 'Sábado' : $d); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Hora Inicio</label>
                    <input type="time" name="hora_inicio" class="form-control"
                           value="<?= $es_nuevo ? '' : $datos['hora_inicio']; ?>"
                           aria-label="<?= $es_nuevo ? 'Ingresar hora de inicio' : 'Editar hora de inicio'; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Hora Fin</label>
                    <input type="time" name="hora_fin" class="form-control"
                           value="<?= $es_nuevo ? '' : $datos['hora_fin']; ?>"
                           aria-label="<?= $es_nuevo ? 'Ingresar hora de fin' : 'Editar hora de fin'; ?>" required>
                </div>
            </div>
            <?php if ($es_nuevo): ?>
                <p class="text-muted small mb-3">¿No sabes qué hueco usar? <a href="<?= $this->url('horarios/sugerir'); ?>">Sugerir huecos libres</a> y crea el horario desde la sugerencia.</p>
                <button type="submit" class="btn btn-danger w-100 fw-bold" style="background-color: #8B1A1A;" aria-label="Guardar asignación de bloque"><i class="bi bi-calendar-check"></i> Asignar Bloque</button>
            <?php else: ?>
                <button type="submit" class="btn btn-primary w-100 fw-bold" aria-label="Guardar cambios del bloque de horario"><i class="bi bi-save"></i> Actualizar Bloque</button>
            <?php endif; ?>
            <script>
            document.querySelector('form').addEventListener('submit', function(e) {
                var inicio = document.querySelector('input[name="hora_inicio"]').value;
                var fin = document.querySelector('input[name="hora_fin"]').value;
                if (inicio && fin && fin <= inicio) {
                    e.preventDefault();
                    alert('La hora de fin debe ser posterior a la hora de inicio.');
                    return;
                }
                var sec = document.querySelector('select[name="seccion_id"]');
                var aula = document.querySelector('select[name="aula_id"]');
                var alumnos = sec && sec.selectedOptions.length ? parseInt(sec.selectedOptions[0].dataset.alumnos || '0', 10) : 0;
                var capacidad = aula && aula.selectedOptions.length ? parseInt(aula.selectedOptions[0].dataset.capacidad || '0', 10) : 0;
                if (alumnos > 0 && capacidad > 0 && alumnos > capacidad) {
                    e.preventDefault();
                    alert('Capacidad excedida: el aula (' + capacidad + ' alumnos) no soporta la matrícula (' + alumnos + ' alumnos).');
                }
            });
            </script>
        </form>
    </div>
</div>
