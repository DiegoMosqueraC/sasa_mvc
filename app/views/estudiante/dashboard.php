<?php $pageTitle = 'Mi Portal'; $activeNav = 'dashboard'; ?>

<div style="background:linear-gradient(135deg,#1a2744 0%,#243360 100%);border-radius:4px;padding:22px 28px;margin-bottom:22px;display:flex;justify-content:space-between;align-items:center;overflow:hidden;position:relative;">
    <div style="position:absolute;right:-40px;top:-40px;width:200px;height:200px;border-radius:50%;background:rgba(201,146,42,.08);pointer-events:none;"></div>
    <div>
        <div style="font-family:'Lora',serif;font-size:1.35rem;font-weight:700;color:#fff;margin-bottom:4px;">Bienvenido, <?= h($est['nombres']) ?></div>
        <div style="font-size:.85rem;color:rgba(255,255,255,.55);">
            <?= h($est['documento']) ?> &nbsp;·&nbsp; <?= h($est['programa']) ?> &nbsp;·&nbsp;
            <?= h($est['semestre']) ?>° Sem. &nbsp;·&nbsp; <?= h($est['sede']) ?> — <?= h($est['jornada']) ?>
        </div>
    </div>
    <a href="<?= url('Estudiante','nuevaSolicitud') ?>" style="background:var(--gold);color:#fff;padding:10px 20px;border-radius:3px;text-decoration:none;font-weight:600;font-size:.875rem;white-space:nowrap;flex-shrink:0;">+ Nueva Solicitud</a>
</div>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;">
    <div class="stat-card" style="border-left-color:#1a2744;">
        <div class="stat-num" style="color:#1a2744;" data-count="<?= (int)$kpis['total'] ?>">0</div>
        <div class="stat-label">Mis Solicitudes</div>
    </div>
    <div class="stat-card delay-1" style="border-left-color:#c9922a;">
        <div class="stat-num" style="color:#c9922a;" data-count="<?= (int)$kpis['pendiente']+(int)$kpis['en_revision'] ?>">0</div>
        <div class="stat-label">En Trámite</div>
    </div>
    <div class="stat-card delay-2" style="border-left-color:#059669;">
        <div class="stat-num" style="color:#059669;" data-count="<?= (int)$kpis['resuelta'] ?>">0</div>
        <div class="stat-label">Resueltas</div>
    </div>
    <div class="stat-card delay-3" style="border-left-color:#dc2626;">
        <div class="stat-num" style="color:#dc2626;" data-count="<?= (int)$kpis['rechazada'] ?>">0</div>
        <div class="stat-label">Rechazadas</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div class="section-card">
        <div class="section-card-header">Solicitudes Recientes <a href="<?= url('Estudiante','misSolicitudes') ?>" class="btn btn-ghost btn-sm">Ver todas</a></div>
        <?php if ($recientes): ?>
        <table class="data-table">
            <thead><tr><th>N°</th><th>Tipo</th><th>Fecha</th><th>Estado</th><th>Acción</th></tr></thead>
            <tbody>
            <?php foreach (array_slice($recientes,0,5) as $s): ?>
            <tr>
                <td style="color:#9ca3af;font-size:.8rem;">SOL-<?= str_pad($s['id_solicitud'],4,'0',STR_PAD_LEFT) ?></td>
                <td style="font-weight:500;"><?= h($s['nombre_tipo']) ?></td>
                <td style="font-size:.82rem;color:#6b7280;"><?= date('d/m/Y',strtotime($s['fecha_creacion'])) ?></td>
                <td><span class="badge <?= badgeClass($s['estado']) ?>"><?= badgeLabel($s['estado']) ?></span></td>
                <td>
                    <?php if (solicitudEditable($s['estado'])): ?>
                    <a href="<?= url('Estudiante','editarSolicitud',['id'=>$s['id_solicitud']]) ?>" class="btn btn-ghost btn-sm">✏ Editar</a>
                    <?php else: ?>
                    <a href="<?= url('Estudiante','verSolicitud',['id'=>$s['id_solicitud']]) ?>" class="btn btn-ghost btn-sm">👁 Ver</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="text-align:center;padding:30px;color:#9ca3af;">
            <p style="margin:0 0 12px;">Aún no tienes solicitudes.</p>
            <a href="<?= url('Estudiante','nuevaSolicitud') ?>" class="btn btn-navy btn-sm">Crear primera solicitud</a>
        </div>
        <?php endif; ?>
    </div>
    <div>
        <div class="section-card delay-1">
            <div class="section-card-header">Acciones Rápidas</div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <a href="<?= url('Estudiante','nuevaSolicitud') ?>" style="display:flex;align-items:center;gap:10px;padding:11px 14px;background:#f8f9fb;border:1px solid #e5e7eb;border-radius:3px;text-decoration:none;color:#1a2744;font-size:.875rem;font-weight:500;transition:background .18s;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    Nueva solicitud
                </a>
                <a href="<?= url('Estudiante','misSolicitudes') ?>" style="display:flex;align-items:center;gap:10px;padding:11px 14px;background:#f8f9fb;border:1px solid #e5e7eb;border-radius:3px;text-decoration:none;color:#1a2744;font-size:.875rem;font-weight:500;transition:background .18s;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
                    Ver mis solicitudes
                </a>
            </div>
        </div>
        <div class="section-card delay-2">
            <div class="section-card-header">Tipos de Trámite</div>
            <?php foreach ($tipos as $t): ?>
            <div style="display:flex;align-items:center;gap:6px;font-size:.82rem;color:#6b7280;margin-bottom:5px;">
                <span style="width:5px;height:5px;border-radius:50%;background:#c9922a;flex-shrink:0;"></span>
                <?= h($t['nombre_tipo']) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
