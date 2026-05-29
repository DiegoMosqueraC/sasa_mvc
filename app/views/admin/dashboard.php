<?php $pageTitle = 'Dashboard'; $activeNav = 'dashboard'; ?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;">
    <div class="stat-card" style="border-left-color:#1a2744;">
        <div class="stat-num" style="color:#1a2744;" data-count="<?= (int)$kpis['total'] ?>">0</div>
        <div class="stat-label">Solicitudes Totales</div>
        <div class="stat-sub"><?= (int)$kpis['pendiente'] ?> pendientes</div>
    </div>
    <div class="stat-card delay-1" style="border-left-color:#c9922a;">
        <div class="stat-num" style="color:#c9922a;" data-count="<?= (int)$kpis['pendiente']+(int)$kpis['en_revision'] ?>">0</div>
        <div class="stat-label">En Gestión</div>
        <div class="stat-sub">Pendientes + revisión</div>
    </div>
    <div class="stat-card delay-2" style="border-left-color:#059669;">
        <div class="stat-num" style="color:#059669;" data-count="<?= (int)$kpis['resuelta'] ?>">0</div>
        <div class="stat-label">Resueltas</div>
        <div class="stat-sub"><?= $kpis['total']>0?round($kpis['resuelta']/$kpis['total']*100):0 ?>% del total</div>
    </div>
    <div class="stat-card delay-3" style="border-left-color:#7c3aed;">
        <div class="stat-num" style="color:#7c3aed;" data-count="<?= $totalEst ?>">0</div>
        <div class="stat-label">Estudiantes</div>
        <div class="stat-sub">Activos en el sistema</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div class="section-card delay-1">
        <div class="section-card-header">
            Solicitudes Recientes
            <a href="<?= url('Admin','solicitudes') ?>" class="btn btn-ghost btn-sm">Ver todas</a>
        </div>
        <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>N°</th><th>Estudiante</th><th>Tipo de Solicitud</th><th>Fecha</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($recientes as $s): ?>
            <tr>
                <td style="color:#9ca3af;font-size:.8rem;">SOL-<?= str_pad($s['id_solicitud'],4,'0',STR_PAD_LEFT) ?></td>
                <td style="font-weight:500;"><?= h($s['nombre_est']) ?><br><span style="font-size:.75rem;color:#9ca3af;"><?= h($s['documento']) ?></span></td>
                <td><?= h($s['nombre_tipo']) ?></td>
                <td style="font-size:.82rem;color:#6b7280;"><?= date('d/m/Y', strtotime($s['fecha_creacion'])) ?></td>
                <td><span class="badge <?= badgeClass($s['estado']) ?>"><?= badgeLabel($s['estado']) ?></span></td>
                <td><a href="<?= url('Admin','solicitudes',['id'=>$s['id_solicitud']]) ?>" class="btn btn-ghost btn-sm">Gestionar</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$recientes): ?>
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:20px;">No hay solicitudes registradas.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div>
        <div class="section-card delay-2">
            <div class="section-card-header">Tipos más frecuentes</div>
            <?php
            $maxT = max(1, $porTipo ? max(array_column($porTipo,'total')) : 1);
            $cols = ['#1a2744','#c9922a','#059669','#7c3aed','#dc2626'];
            foreach (array_slice($porTipo,0,5) as $i=>$t):
                $pct = round($t['total']/$maxT*100);
            ?>
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:4px;">
                    <span style="font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:140px;"><?= h($t['nombre_tipo']) ?></span>
                    <span style="color:#6b7280;"><?= $t['total'] ?></span>
                </div>
                <div style="height:6px;background:#f3f4f6;border-radius:3px;overflow:hidden;">
                    <div style="height:100%;background:<?= $cols[$i%5] ?>;border-radius:3px;width:0%;" class="progress-bar" data-w="<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="section-card delay-3">
            <div class="section-card-header">Por Sede</div>
            <div style="display:flex;gap:10px;">
            <?php
            $sColors=['Cúcuta'=>'#1a2744','Ocaña'=>'#c9922a'];
            $totS=max(1,array_sum(array_column($porSede,'total')));
            foreach($porSede as $s):
                $c=$sColors[$s['sede']]??'#6b7280';
            ?>
            <div style="flex:1;text-align:center;background:#f8f9fb;border-radius:3px;padding:14px;">
                <div style="font-family:'Lora',serif;font-size:1.8rem;font-weight:700;color:<?= $c ?>;"><?= $s['total'] ?></div>
                <div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;margin-top:3px;"><?= h($s['sede']) ?></div>
                <div style="font-size:.75rem;color:#9ca3af;"><?= round($s['total']/$totS*100) ?>%</div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
