<?php $pageTitle = 'Editar Solicitud'; $activeNav = 'mis'; ?>

<div style="max-width:720px;margin:0 auto;">

<?php if ($msg==='saved'): ?>
<div style="background:#f0fdf4;border:2px solid #86efac;border-radius:4px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;gap:10px;">
    <svg width="18" height="18" fill="none" stroke="#059669" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span style="color:#065f46;font-weight:600;">Solicitud actualizada correctamente.</span>
</div>
<?php endif; ?>

<!-- Banner de estado -->
<div style="display:flex;align-items:center;gap:14px;background:#fff;border-radius:4px;padding:16px 20px;margin-bottom:20px;box-shadow:0 1px 4px rgba(0,0,0,.07);border-left:4px solid #c9922a;">
    <div style="flex:1;">
        <div style="font-family:'Lora',serif;font-size:1.05rem;font-weight:700;color:#1a2744;">
            SOL-<?= str_pad($sol['id_solicitud'],4,'0',STR_PAD_LEFT) ?> — <?= h($sol['nombre_tipo']) ?>
        </div>
        <div style="font-size:.82rem;color:#6b7280;margin-top:3px;">
            Enviada el <?= date('d/m/Y',strtotime($sol['fecha_creacion'])) ?>
        </div>
    </div>
    <div>
        <span class="editable-badge">✏ Editable</span>
        <span class="badge <?= badgeClass($sol['estado']) ?>" style="margin-left:8px;"><?= badgeLabel($sol['estado']) ?></span>
    </div>
</div>

<div class="section-card">
    <div class="section-card-header">Editar Contenido de la Solicitud</div>

    <form method="POST" action="<?= url('Estudiante','guardarEdicion') ?>" enctype="multipart/form-data">
        <input type="hidden" name="id_solicitud" value="<?= $sol['id_solicitud'] ?>">

        <div style="margin-bottom:16px;">
            <label class="form-label">Tipo de Solicitud *</label>
            <select name="id_tipo" class="form-control" required>
                <?php foreach ($tipos as $t): ?>
                <option value="<?= $t['id_tipo'] ?>" <?= $t['id_tipo']==$sol['id_tipo']?'selected':'' ?>><?= h($t['nombre_tipo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom:16px;">
            <label class="form-label">Descripción *</label>
            <textarea name="descripcion" class="form-control" rows="5" placeholder="Describe el motivo de tu solicitud..." required><?= h($sol['descripcion']??'') ?></textarea>
        </div>

        <?php if ($sol['archivo_adjunto']): ?>
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:3px;padding:12px;margin-bottom:14px;">
            <div style="font-size:.72rem;text-transform:uppercase;color:#1e40af;margin-bottom:4px;font-weight:700;">Archivo adjunto actual</div>
            <a href="../../<?= h($sol['archivo_adjunto']) ?>" target="_blank" style="color:#1e40af;font-size:.875rem;">📎 Ver archivo actual</a>
            <div style="font-size:.78rem;color:#6b7280;margin-top:4px;">Si subes un nuevo archivo, reemplazará el actual.</div>
        </div>
        <?php endif; ?>

        <div style="margin-bottom:20px;">
            <label class="form-label">Reemplazar Archivo Adjunto (opcional)</label>
            <div style="border:2px dashed #d1d5db;border-radius:3px;padding:16px;text-align:center;cursor:pointer;" onclick="document.getElementById('adjunto').click();" id="dropZone">
                <p style="font-size:.85rem;color:#6b7280;margin:0;">Haz clic para subir un nuevo archivo</p>
                <p style="font-size:.75rem;color:#9ca3af;margin:4px 0 0;">PDF, DOCX, JPG — Máx. 5MB</p>
                <div id="file-name" style="margin-top:6px;font-size:.8rem;color:#1a2744;font-weight:600;"></div>
            </div>
            <input type="file" name="adjunto" id="adjunto" style="display:none;" accept=".pdf,.docx,.jpg,.jpeg,.png"
                   onchange="document.getElementById('file-name').textContent='📎 '+this.files[0].name;document.getElementById('dropZone').style.borderColor='#059669';">
        </div>

        <div style="display:flex;gap:10px;padding-top:16px;border-top:1px solid #f3f4f6;">
            <a href="<?= url('Estudiante','misSolicitudes') ?>" class="btn btn-ghost">← Volver</a>
            <button type="submit" class="btn btn-navy" style="margin-left:auto;">Guardar Cambios</button>
        </div>
    </form>
</div>

<div class="section-card" style="background:#fef3c7;border:1px solid #fde68a;">
    <div style="display:flex;align-items:flex-start;gap:10px;">
        <svg width="18" height="18" fill="none" stroke="#92400e" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><circle cx="12" cy="16" r=".5" fill="#92400e"/></svg>
        <div style="font-size:.85rem;color:#92400e;">
            <strong>Nota importante:</strong> Solo puedes editar solicitudes que estén en estado <strong>En Trámite</strong> o <strong>En Revisión</strong>.
            Una vez que tu solicitud sea <strong>Resuelta</strong> o <strong>Rechazada</strong>, no podrás modificarla.
        </div>
    </div>
</div>
</div>
