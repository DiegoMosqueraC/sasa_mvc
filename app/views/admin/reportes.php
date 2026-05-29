<?php $pageTitle = 'Reportes y Estadísticas'; $activeNav = 'reportes';
$colores=['#1a2744','#c9922a','#059669','#7c3aed','#dc2626','#0891b2','#d97706','#6b7280','#0f766e','#be185d','#92400e','#1d4ed8','#374151'];
$colJ=['Diurna'=>'#1a2744','Nocturna'=>'#c9922a','Distancia'=>'#059669','Virtual'=>'#7c3aed'];
$mesesEs=['January'=>'Ene','February'=>'Feb','March'=>'Mar','April'=>'Abr','May'=>'May','June'=>'Jun','July'=>'Jul','August'=>'Ago','September'=>'Sep','October'=>'Oct','November'=>'Nov','December'=>'Dic'];
?>

<!-- Filtro de fechas para el resumen -->
<div class="section-card" style="margin-bottom:20px;padding:14px 18px;">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <input type="hidden" name="c" value="Reporte"><input type="hidden" name="a" value="index">
        <div style="display:flex;align-items:center;gap:8px;margin-right:4px;">
            <span style="font-size:.8rem;font-weight:600;color:#1a2744;text-transform:uppercase;letter-spacing:.06em;">📅 Filtrar resumen por fechas</span>
        </div>
        <div>
            <label class="form-label">Desde</label>
            <input type="date" name="resumen_inicio" class="form-control" value="<?= h($filtroFechaInicio) ?>">
        </div>
        <div>
            <label class="form-label">Hasta</label>
            <input type="date" name="resumen_fin" class="form-control" value="<?= h($filtroFechaFin) ?>">
        </div>
        <div style="display:flex;gap:8px;align-self:flex-end;">
            <button type="submit" class="btn btn-navy">Aplicar</button>
            <a href="<?= url('Reporte','index') ?>" class="btn btn-ghost">Limpiar</a>
        </div>
        <?php if ($filtrandoFechas): ?>
        <div style="align-self:center;background:#fef3c7;border:1px solid #fde68a;border-radius:4px;padding:5px 12px;font-size:.8rem;color:#92400e;font-weight:500;">
            ⚠ Datos del <?= date('d/m/Y', strtotime($filtroFechaInicio)) ?> al <?= date('d/m/Y', strtotime($filtroFechaFin)) ?>
        </div>
        <?php endif; ?>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="stat-card" style="border-left-color:#1a2744;">
        <div class="stat-num" style="color:#1a2744;" data-count="<?= $total ?>">0</div>
        <div class="stat-label">Total <?= $filtrandoFechas ? 'en rango' : date('Y') ?></div>
        <div class="stat-sub"><?= (int)$kpis['pendiente'] ?> pendientes</div>
    </div>
    <div class="stat-card delay-1" style="border-left-color:#059669;">
        <div class="stat-num" style="color:#059669;"><?= $tasaRes ?>%</div>
        <div class="stat-label">Tasa Resolución</div>
        <div class="stat-sub"><?= (int)$kpis['resuelta'] ?> de <?= $total ?></div>
    </div>
    <div class="stat-card delay-2" style="border-left-color:#c9922a;">
        <div class="stat-num" style="color:#c9922a;"><?= $kpis['dias_promedio']??'—' ?></div>
        <div class="stat-label">Días Promedio Resp.</div>
    </div>
    <div class="stat-card delay-3" style="border-left-color:#7c3aed;">
        <div class="stat-num" style="color:#7c3aed;" data-count="<?= (int)$kpis['pendiente']+(int)$kpis['en_revision'] ?>">0</div>
        <div class="stat-label">En Gestión Ahora</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="section-card">
        <div class="section-card-header">Solicitudes por Tipo <?= $filtrandoFechas ? '<span style="font-size:.72rem;color:#c9922a;font-weight:400;">(rango filtrado)</span>' : '' ?></div>
        <?php if ($byTipo): foreach ($byTipo as $i=>$t):
            $pct=round($t['total']/$maxTipo*100); $c=$colores[$i%count($colores)]; ?>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <div style="width:11px;height:11px;border-radius:2px;background:<?= $c ?>;flex-shrink:0;"></div>
            <div style="flex:1;min-width:0;">
                <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:3px;">
                    <span style="font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= h($t['nombre_tipo']) ?></span>
                    <span style="color:#6b7280;flex-shrink:0;margin-left:6px;"><?= $t['total'] ?> (<?= $pct ?>%)</span>
                </div>
                <div style="height:7px;background:#f3f4f6;border-radius:4px;overflow:hidden;">
                    <div style="height:100%;background:<?= $c ?>;border-radius:4px;width:0%;" class="progress-bar" data-w="<?= $pct ?>%"></div>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
        <p style="color:#9ca3af;text-align:center;padding:20px;">Sin datos para el rango seleccionado.</p>
        <?php endif; ?>
    </div>

    <div>
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-card-header">Por Jornada <?= $filtrandoFechas ? '<span style="font-size:.72rem;color:#c9922a;font-weight:400;">(rango filtrado)</span>' : '' ?></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <?php foreach ($byJornada as $j):
                $c=$colJ[$j['jornada']]??'#6b7280';
                $pct=round($j['total']/$totalJ*100); ?>
            <div style="background:#f8f9fb;border-radius:3px;padding:12px;border-left:3px solid <?= $c ?>;">
                <div style="font-size:1.5rem;font-family:'Lora',serif;font-weight:700;color:<?= $c ?>;"> <?= $j['total'] ?></div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.06em;color:#6b7280;margin-top:2px;"><?= h($j['jornada']) ?></div>
                <div style="height:3px;background:#e5e7eb;border-radius:2px;margin-top:8px;overflow:hidden;">
                    <div style="height:100%;background:<?= $c ?>;width:0%;" class="progress-bar" data-w="<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
        <div class="section-card">
            <div class="section-card-header">Por Sede <?= $filtrandoFechas ? '<span style="font-size:.72rem;color:#c9922a;font-weight:400;">(rango filtrado)</span>' : '' ?></div>
            <div style="display:flex;gap:12px;">
            <?php $sColors=['Cúcuta'=>'#1a2744','Ocaña'=>'#c9922a'];
            foreach ($bySede as $s): $c=$sColors[$s['sede']]??'#6b7280'; ?>
            <div style="flex:1;text-align:center;background:#f8f9fb;border-radius:3px;padding:16px;">
                <div style="font-family:'Lora',serif;font-size:2rem;font-weight:700;color:<?= $c ?>"><?= $s['total'] ?></div>
                <div style="font-size:.75rem;text-transform:uppercase;color:#6b7280;margin-top:4px;"><?= h($s['sede']) ?></div>
                <div style="font-size:.8rem;color:#9ca3af;margin-top:4px;"><?= round($s['total']/$totalS*100) ?>%</div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="section-card" style="margin-bottom:20px;">
    <div class="section-card-header">Tendencia Mensual — <?= date('Y') ?></div>
    <?php if ($tendencia): ?>
    <div style="display:flex;align-items:flex-end;gap:8px;height:130px;padding:0 8px;">
    <?php foreach ($tendencia as $m):
        $h2=round($m['total']/$maxMes*100);
        $lbl=$mesesEs[$m['mes_nombre']]??substr($m['mes_nombre'],0,3); ?>
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
            <span style="font-size:.75rem;font-weight:700;color:#374151;"><?= $m['total'] ?></span>
            <div style="width:100%;background:#1a2744;border-radius:3px 3px 0 0;height:0%;" class="bar-chart" data-h="<?= $h2 ?>%"></div>
            <span style="font-size:.72rem;color:#9ca3af;"><?= $lbl ?></span>
        </div>
    <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="color:#9ca3af;text-align:center;padding:20px;">Sin datos de tendencia para <?= date('Y') ?>.</p>
    <?php endif; ?>
</div>

<div class="section-card">
    <div class="section-card-header">Exportar Consolidado Real</div>
    <p style="font-size:.875rem;color:#6b7280;margin-bottom:16px;">Descarga el historial directamente desde la base de datos.</p>
    <form method="GET" action="<?= url('Reporte','exportarCSV') ?>" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:flex-end;margin-bottom:16px;">
        <div><label class="form-label">Fecha Inicio</label><input type="date" name="fecha_inicio" class="form-control" value="<?= date('Y-m-01') ?>"></div>
        <div><label class="form-label">Fecha Fin</label><input type="date" name="fecha_fin" class="form-control" value="<?= date('Y-m-d') ?>"></div>
        <div>
            <label class="form-label">Estado</label>
            <select name="estado_exp" class="form-control">
                <option value="">Todos</option>
                <option value="pendiente">En Trámite</option>
                <option value="en_revision">En Revisión</option>
                <option value="resuelta">Resuelta</option>
                <option value="rechazada">Rechazada</option>
            </select>
        </div>
        <div><button type="submit" class="btn btn-navy">⬇ Exportar CSV</button></div>
    </form>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php foreach([['En Trámite',$kpis['pendiente'],'badge-pending'],['En Revisión',$kpis['en_revision'],'badge-review'],['Resueltas',$kpis['resuelta'],'badge-resolved'],['Rechazadas',$kpis['rechazada'],'badge-rejected']] as $e): ?>
        <div style="background:#f8f9fb;border-radius:3px;padding:10px 18px;display:flex;align-items:center;gap:10px;border:1px solid #e5e7eb;">
            <span class="badge <?= $e[2] ?>"><?= $e[0] ?></span>
            <span style="font-family:'Lora',serif;font-size:1.3rem;font-weight:700;color:#1a2744;"><?= (int)$e[1] ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>
