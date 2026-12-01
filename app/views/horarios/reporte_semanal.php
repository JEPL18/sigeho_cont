<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3 area-no-imprimir">
    <h2 class="fw-bold mb-0"><i class="bi bi-file-earmark-text text-danger me-2"></i> Reporte semanal por profesor</h2>
    <a href="<?= $this->url('horarios'); ?>" class="btn btn-outline-secondary" aria-label="Volver a la gestión de horarios"><i class="bi bi-arrow-left"></i> Volver</a>
</div>

<?php if (!$fecha_configurada): ?>
    <div class="alert alert-warning shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Para usar el reporte semanal primero configura la fecha de inicio del lapso en <a href="<?= $this->url('configuracion'); ?>" class="alert-link">Configuración</a>. Las semanas del trimestre se calculan desde esa fecha.
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-4 area-no-imprimir">
    <div class="card-body">
        <form method="GET" action="<?= $this->url('horarios/reporteSemanal'); ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold text-dark">Profesor:</label>
                <select name="profesor_id" class="form-select border-secondary" required>
                    <option value="" disabled <?= !$profesor_seleccionado ? 'selected' : ''; ?>>Seleccione...</option>
                    <?php foreach($profesores as $p): ?>
                        <option value="<?= $p['id']; ?>" <?= ($profesor_seleccionado == $p['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($p['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-dark">Turno:</label>
                <select name="turno" class="form-select border-secondary">
                    <option value="" <?= ($turno_seleccionado == '') ? 'selected' : ''; ?>>Todos</option>
                    <option value="MATUTINO" <?= ($turno_seleccionado == 'MATUTINO') ? 'selected' : ''; ?>>Matutino</option>
                    <option value="VESPERTINO" <?= ($turno_seleccionado == 'VESPERTINO') ? 'selected' : ''; ?>>Vespertino</option>
                    <option value="NOCTURNO" <?= ($turno_seleccionado == 'NOCTURNO') ? 'selected' : ''; ?>>Nocturno</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-dark">Semana:</label>
                <select name="semana" class="form-select border-secondary">
                    <?php for ($s = 1; $s <= 12; $s++): ?>
                        <option value="<?= $s; ?>" <?= ($semana_seleccionada == $s) ? 'selected' : ''; ?>>Semana <?= $s; ?><?= ($s == $semana_actual) ? ' (actual)' : ''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-dark">Periodo:</label>
                <select name="periodo" class="form-select border-secondary">
                    <option value="1" <?= ($periodo_seleccionado == 1) ? 'selected' : ''; ?>>1 semana</option>
                    <option value="2" <?= ($periodo_seleccionado == 2) ? 'selected' : ''; ?>>2 semanas</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100" style="background-color: #8B1A1A;">
                    <i class="bi bi-file-earmark-text me-1"></i> Generar reporte
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($profesor_seleccionado && $datos_profesor && $fecha_configurada): ?>
    <?php
    $dias = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
    $nombres_dias = ['Lunes' => 'LUNES', 'Martes' => 'MARTES', 'Miercoles' => 'MIÉRCOLES', 'Jueves' => 'JUEVES', 'Viernes' => 'VIERNES', 'Sabado' => 'SÁBADO'];
    ?>
    <?php foreach ($semanas as $k => $sem): ?>
    <div class="card shadow-sm border-0 mb-5" <?= ($k > 0) ? 'style="page-break-before: always;"' : ''; ?>>
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center area-no-imprimir">
            <p class="mb-0 fw-bold text-dark">Semana <?= $sem['numero']; ?>: <?= $sem['inicio']; ?> al <?= $sem['fin']; ?></p>
            <div class="btn-group">
                <button class="btn btn-outline-danger btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir / Guardar PDF</button>
                <button class="btn btn-success btn-sm" onclick="exportarExcel('tablaReporteSemana<?= $sem['numero']; ?>', 'Reporte_Semana<?= $sem['numero']; ?>_<?= preg_replace('/[^A-Za-z0-9]/', '_', $datos_profesor['nombre']); ?>')"><i class="bi bi-file-earmark-excel"></i> Exportar Excel</button>
            </div>
        </div>

        <div class="card-body overflow-auto p-4 bg-white" id="area-impresion">
            <h3 class="d-none d-print-block" style="font-family: Arial, sans-serif; font-weight: bold;">Reporte semanal &mdash; Profesor: <?= htmlspecialchars($datos_profesor['nombre']); ?> &mdash; Semana <?= $sem['numero']; ?> (<?= $sem['inicio']; ?> al <?= $sem['fin']; ?>)</h3>

            <div class="encabezado-siace">
                <h3 style="color: #cc0000; font-weight: bold; margin: 0; font-family: Arial, sans-serif;">
                    TURNO: <?= htmlspecialchars($turno_seleccionado == '' ? 'TODOS' : $turno_seleccionado); ?> &mdash; SEMANA <?= $sem['numero']; ?> (<?= $sem['inicio']; ?> AL <?= $sem['fin']; ?>)
                </h3>
            </div>

            <div class="table-responsive">
            <table class="tabla-siace" id="tablaReporteSemana<?= $sem['numero']; ?>">
                <tr>
                    <th style="width: 13%;">HORA</th>
                    <?php foreach ($dias as $d): ?>
                        <th style="width: 14.5%;"><?= $nombres_dias[$d]; ?> <?= $sem['fechas'][$d]; ?></th>
                    <?php endforeach; ?>
                </tr>

                <?php if (empty($sem['segmentos'])): ?>
                    <tr><td colspan="7" class="py-5" style="color: #666; font-size: 0.9rem;">No hay clases asignadas para este profesor en este turno.</td></tr>
                <?php else: ?>
                    <?php foreach ($sem['segmentos'] as $i => $seg): ?>
                        <tr>
                            <td class="celda-hora-siace"><?= $seg['texto']; ?></td>

                            <?php foreach ($dias as $d): ?>
                                <?php if (isset($sem['celdas'][$i][$d])):
                                    $clase = $sem['celdas'][$i][$d]['clase'];
                                ?>
                                    <td class="celda-datos-siace" rowspan="<?= $sem['celdas'][$i][$d]['rowspan']; ?>">
                                        <span class="materia-siace">
                                            (<?= htmlspecialchars($clase['seccion']); ?>) - <?= htmlspecialchars($clase['materia']); ?>
                                        </span>
                                        <span class="texto-siace">Seccion: <?= htmlspecialchars($clase['seccion']); ?></span>
                                        <span class="texto-siace">AULA: <?= htmlspecialchars($clase['aula']); ?></span>
                                    </td>
                                <?php elseif (!isset($sem['ocupadas'][$i][$d])): ?>
                                    <td></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
            </div>

            <?php if (!empty($sem['segmentos'])): ?>
                <p class="mt-3 mb-0 fw-bold text-dark">Total de la semana: <?= $sem['total_horas']; ?> &mdash; <?= $sem['total_clases']; ?> clases.</p>
                <p class="mb-0 text-muted">
                    <?php
                    $partes = [];
                    foreach ($dias as $d) {
                        if (isset($sem['horas_por_dia'][$d])) {
                            $partes[] = $d . ': ' . $sem['horas_por_dia'][$d];
                        }
                    }
                    echo htmlspecialchars(implode(' | ', $partes));
                    ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <script>
    function exportarExcel(tableID, filename = ''){
        var downloadLink;
        var dataType = 'application/vnd.ms-excel;charset=UTF-8';
        var tableSelect = document.getElementById(tableID);
        var html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="UTF-8"></head><body>' + tableSelect.outerHTML + '</body></html>';
        var blob = new Blob(['\ufeff', html], { type: dataType });
        filename = filename ? filename + '.xls' : 'Reporte_Semanal.xls';
        downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        if(navigator.msSaveOrOpenBlob){
            navigator.msSaveOrOpenBlob(blob, filename);
        }else{
            downloadLink.href = URL.createObjectURL(blob);
            downloadLink.download = filename;
            downloadLink.click();
        }
    }
    </script>
<?php elseif ($profesor_seleccionado && !$datos_profesor): ?>
    <div class="alert alert-warning text-center py-4 border-0 shadow-sm area-no-imprimir">
        <h3 class="text-muted">Ese profesor no existe.</h3>
    </div>
<?php else: ?>
    <div class="alert alert-secondary text-center py-5 border-0 shadow-sm area-no-imprimir">
        <i class="bi bi-file-earmark-text fs-1 text-muted d-block mb-3"></i>
        <h3 class="text-muted">Selecciona un profesor para generar su reporte semanal.</h3>
    </div>
<?php endif; ?>
