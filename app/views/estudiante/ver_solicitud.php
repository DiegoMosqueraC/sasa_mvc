<?php $pageTitle = 'Detalle de Solicitud'; $activeNav = 'mis'; ?>

<div style="max-width:720px;margin:0 auto;">

<div style="display:flex;align-items:center;gap:14px;background:#fff;border-radius:4px;padding:16px 20px;margin-bottom:20px;box-shadow:0 1px 4px rgba(0,0,0,.07);border-left:4px solid <?= $sol['estado']==='resuelta'?'#059669':($sol['estado']==='rechazada'?'#dc2626':'#c9922a') ?>;">
    <div style="flex:1;">
        <div style="font-family:'Lora',serif;font-size:1.05rem;font-weight:700;color:#1a2744;">
            SOL-<?= str_pad($sol['id_solicitud'],4,'0',STR_PAD_LEFT) ?> — <?= h($sol['nombre_tipo']) ?>
        </div>
        <div style="font-size:.82rem;color:#6b7280;margin-top:3px;">
            Enviada el <?= date('d/m/Y', strtotime($sol['fecha_creacion'])) ?>
        </div>
    </div>
    <div>
        <span class="readonly-badge">🔒 Solo lectura</span>
        <span class="badge <?= badgeClass($sol['estado']) ?>" style="margin-left:8px;"><?= badgeLabel($sol['estado']) ?></span>
    </div>
</div>

<div class="section-card">
    <div class="section-card-header">Detalle de la Solicitud</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
        <div style="background:#f8f9fb;border-radius:3px;padding:12px;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Tipo de Trámite</div>
            <div style="font-weight:600;"><?= h($sol['nombre_tipo']) ?></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:12px;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Estado Final</div>
            <div><span class="badge <?= badgeClass($sol['estado']) ?>"><?= badgeLabel($sol['estado']) ?></span></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:12px;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Fecha de Envío</div>
            <div><?= date('d/m/Y H:i', strtotime($sol['fecha_creacion'])) ?></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:12px;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Fecha de Respuesta</div>
            <div><?= $sol['fecha_respuesta'] ? date('d/m/Y H:i', strtotime($sol['fecha_respuesta'])) : '<span style="color:#d1d5db;">Sin respuesta aún</span>' ?></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:12px;grid-column:1/-1;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Mi Descripción</div>
            <div style="font-size:.9rem;color:#374151;line-height:1.6;"><?= h($sol['descripcion'] ?? '(Sin descripción)') ?></div>
        </div>
        <?php if ($sol['archivo_adjunto']): ?>
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:3px;padding:12px;grid-column:1/-1;">
            <div style="font-size:.7rem;text-transform:uppercase;color:#1e40af;margin-bottom:4px;font-weight:700;">Archivo Adjunto</div>
            <a href="../../<?= h($sol['archivo_adjunto']) ?>" target="_blank" style="color:#1e40af;font-size:.875rem;">📎 Ver documento adjunto</a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($sol['resp_obs']): ?>
    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:3px;padding:14px;">
        <div style="font-size:.72rem;text-transform:uppercase;color:#92400e;margin-bottom:6px;font-weight:700;">
            Respuesta del Administrador
            <?php if ($sol['admin_nombre']): ?>
            — <?= h($sol['admin_nombre']) ?>
            <?php endif; ?>
            <?php if ($sol['fecha_respuesta']): ?>
            (<?= date('d/m/Y', strtotime($sol['fecha_respuesta'])) ?>)
            <?php endif; ?>
        </div>
        <div style="font-size:.9rem;color:#374151;line-height:1.6;"><?= h($sol['resp_obs']) ?></div>
    </div>
    <?php else: ?>
    <div style="background:#f8f9fb;border:1px solid #e5e7eb;border-radius:3px;padding:14px;text-align:center;color:#9ca3af;font-size:.875rem;">
        Aún no hay respuesta del administrador.
    </div>
    <?php endif; ?>

    <!-- Línea de tiempo -->
    <div style="margin-top:20px;padding-top:16px;border-top:1px solid #f3f4f6;">
        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af;margin-bottom:12px;font-weight:700;">Línea de Tiempo</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;gap:12px;align-items:flex-start;">
                <div style="width:10px;height:10px;border-radius:50%;background:#1a2744;margin-top:4px;flex-shrink:0;"></div>
                <div>
                    <div style="font-size:.82rem;color:#9ca3af;"><?= date('d/m/Y H:i', strtotime($sol['fecha_creacion'])) ?></div>
                    <div style="font-size:.875rem;font-weight:500;color:#374151;">Solicitud radicada</div>
                </div>
            </div>
            <?php if ($sol['fecha_respuesta']): ?>
            <div style="display:flex;gap:12px;align-items:flex-start;">
                <div style="width:10px;height:10px;border-radius:50%;background:<?= $sol['estado']==='resuelta'?'#059669':'#dc2626' ?>;margin-top:4px;flex-shrink:0;"></div>
                <div>
                    <div style="font-size:.82rem;color:#9ca3af;"><?= date('d/m/Y H:i', strtotime($sol['fecha_respuesta'])) ?></div>
                    <div style="font-size:.875rem;font-weight:500;color:#374151;"><?= badgeLabel($sol['estado']) ?></div>
                </div>
            </div>
            <?php else: ?>
            <div style="display:flex;gap:12px;align-items:flex-start;">
                <div style="width:10px;height:10px;border-radius:50%;background:#c9922a;margin-top:4px;flex-shrink:0;"></div>
                <div>
                    <div style="font-size:.82rem;color:#9ca3af;">...</div>
                    <div style="font-size:.875rem;font-weight:500;color:#374151;">En proceso de gestión</div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="margin-top:4px;">
    <a href="<?= url('Estudiante','misSolicitudes') ?>" class="btn btn-ghost">← Volver a Mis Solicitudes</a>
</div>

</div>
