<?php $pageTitle = 'Mis Solicitudes'; $activeNav = 'mis'; ?>

<?php if ($msg==='created'): ?>
<div style="background:#f0fdf4;border:2px solid #86efac;border-radius:4px;padding:16px 20px;margin-bottom:18px;display:flex;align-items:center;gap:12px;">
    <svg width="22" height="22" fill="none" stroke="#059669" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <div>
        <div style="font-weight:700;color:#065f46;">¡Solicitud enviada exitosamente!</div>
        <div style="font-size:.85rem;color:#166534;">Número asignado: <strong>SOL-<?= str_pad($newId,4,'0',STR_PAD_LEFT) ?></strong> — El área administrativa revisará tu trámite pronto.</div>
    </div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;">
    <div class="stat-card" style="border-left-color:#1a2744;"><div class="stat-num" style="color:#1a2744;" data-count="<?= (int)$kpis['total'] ?>">0</div><div class="stat-label">Total</div></div>
    <div class="stat-card delay-1" style="border-left-color:#c9922a;"><div class="stat-num" style="color:#c9922a;" data-count="<?= (int)$kpis['pendiente']+(int)$kpis['en_revision'] ?>">0</div><div class="stat-label">En Trámite</div></div>
    <div class="stat-card delay-2" style="border-left-color:#059669;"><div class="stat-num" style="color:#059669;" data-count="<?= (int)$kpis['resuelta'] ?>">0</div><div class="stat-label">Resueltas</div></div>
    <div class="stat-card delay-3" style="border-left-color:#dc2626;"><div class="stat-num" style="color:#dc2626;" data-count="<?= (int)$kpis['rechazada'] ?>">0</div><div class="stat-label">Rechazadas</div></div>
</div>

<div class="section-card" style="margin-bottom:18px;">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <input type="hidden" name="c" value="Estudiante"><input type="hidden" name="a" value="misSolicitudes">
        <div style="flex:1;min-width:180px;"><label class="form-label">Buscar</label><input type="text" name="q" class="form-control" placeholder="Tipo de solicitud..." value="<?= h($filtros['q']) ?>"></div>
        <div>
            <label class="form-label">Estado</label>
            <select name="estado" class="form-control">
                <option value="">Todos</option>
                <?php foreach(['pendiente'=>'En Trámite','en_revision'=>'En Revisión','resuelta'=>'Resuelta','rechazada'=>'Rechazada'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= $filtros['estado']===$v?'selected':'' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:flex;gap:8px;"><button type="submit" class="btn btn-navy">Filtrar</button><a href="<?= url('Estudiante','misSolicitudes') ?>" class="btn btn-ghost">Limpiar</a></div>
        <div style="margin-left:auto;"><a href="<?= url('Estudiante','nuevaSolicitud') ?>" class="btn btn-gold">+ Nueva Solicitud</a></div>
    </form>
</div>

<div class="section-card">
    <div class="section-card-header">Historial de Solicitudes <span style="font-size:.8rem;color:#9ca3af;font-weight:400;"><?= count($solicitudes) ?> registro(s)</span></div>
    <?php if ($solicitudes): ?>
    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead><tr><th>N° Solicitud</th><th>Tipo de Trámite</th><th>Fecha Envío</th><th>Fecha Respuesta</th><th>Estado</th><th>Observación</th><th>Acción</th></tr></thead>
        <tbody>
        <?php foreach ($solicitudes as $s): ?>
        <tr>
            <td style="font-weight:700;color:#1a2744;font-size:.85rem;white-space:nowrap;">SOL-<?= str_pad($s['id_solicitud'],4,'0',STR_PAD_LEFT) ?></td>
            <td style="font-weight:500;"><?= h($s['nombre_tipo']) ?></td>
            <td style="font-size:.82rem;color:#6b7280;"><?= date('d/m/Y',strtotime($s['fecha_creacion'])) ?></td>
            <td style="font-size:.82rem;color:#6b7280;"><?= $s['fecha_respuesta']?date('d/m/Y',strtotime($s['fecha_respuesta'])):'<span style="color:#d1d5db;">—</span>' ?></td>
            <td><span class="badge <?= badgeClass($s['estado']) ?>"><?= badgeLabel($s['estado']) ?></span></td>
            <td style="font-size:.82rem;color:#6b7280;max-width:200px;"><?= $s['observacion']?h(mb_strimwidth($s['observacion'],0,55,'...')): '<span style="color:#d1d5db;">—</span>' ?></td>
            <td style="white-space:nowrap;">
                <?php if (solicitudEditable($s['estado'])): ?>
                <a href="<?= url('Estudiante','editarSolicitud',['id'=>$s['id_solicitud']]) ?>" class="btn btn-ghost btn-sm" style="border-color:#c9922a;color:#c9922a;">✏ Editar</a>
                <?php else: ?>
                <a href="<?= url('Estudiante','verSolicitud',['id'=>$s['id_solicitud']]) ?>" class="btn btn-ghost btn-sm">👁 Ver</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:40px;color:#9ca3af;"><p style="margin:0 0 12px;">No hay solicitudes con los filtros aplicados.</p><a href="<?= url('Estudiante','nuevaSolicitud') ?>" class="btn btn-navy btn-sm">Crear solicitud</a></div>
    <?php endif; ?>
</div>
