<?php $pageTitle = 'Gestión de Solicitudes'; $activeNav = 'solicitudes'; ?>

<?php if ($msg === 'ok'): ?>
<script>window.addEventListener('load',()=>showToast('Solicitud actualizada correctamente.'));</script>
<?php endif; ?>

<!-- ── MODAL de gestión ─────────────────────────────────────────────── -->
<div id="mgmt-overlay" onclick="closeMgmt(event)" style="
    display:none;position:fixed;inset:0;z-index:900;
    background:rgba(15,23,42,.45);backdrop-filter:blur(3px);
    align-items:flex-start;justify-content:center;padding:40px 16px;overflow-y:auto;">

  <div id="mgmt-modal" style="
      background:#fff;border-radius:6px;width:100%;max-width:680px;
      box-shadow:0 20px 60px rgba(0,0,0,.25);
      transform:translateY(-20px);opacity:0;
      transition:transform .22s ease,opacity .22s ease;position:relative;">

    <!-- Cabecera -->
    <div style="display:flex;align-items:center;justify-content:space-between;
                padding:16px 20px;border-bottom:1px solid #e5e7eb;">
      <div style="display:flex;align-items:center;gap:10px;">
        <span style="font-size:.75rem;color:#9ca3af;font-family:monospace;" id="m-num"></span>
        <span id="m-badge"></span>
      </div>
      <button onclick="closeMgmt()" style="background:none;border:none;cursor:pointer;
              color:#9ca3af;font-size:1.3rem;line-height:1;padding:4px;">&times;</button>
    </div>

    <!-- Cuerpo -->
    <div style="padding:20px;">

      <!-- Grid de info -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
        <div style="background:#f8f9fb;border-radius:3px;padding:11px;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Estudiante</div>
          <div style="font-weight:600;" id="m-estudiante"></div>
          <div style="font-size:.8rem;color:#6b7280;" id="m-documento"></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:11px;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Tipo de Trámite</div>
          <div style="font-weight:600;" id="m-tipo"></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:11px;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Sede / Jornada</div>
          <div id="m-sede"></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:11px;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Fecha de Envío</div>
          <div id="m-fecha"></div>
        </div>
        <div style="background:#f8f9fb;border-radius:3px;padding:11px;grid-column:1/-1;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;">Descripción del Estudiante</div>
          <div style="font-size:.875rem;color:#374151;" id="m-desc"></div>
        </div>
        <div id="m-adjunto-wrap" style="display:none;background:#eff6ff;border:1px solid #bfdbfe;border-radius:3px;padding:11px;grid-column:1/-1;">
          <div style="font-size:.7rem;text-transform:uppercase;color:#1e40af;margin-bottom:3px;">Archivo Adjunto</div>
          <a id="m-adjunto-link" href="#" target="_blank" style="color:#1e40af;font-size:.875rem;">📎 Ver documento adjunto</a>
        </div>
      </div>

      <!-- Respuesta previa -->
      <div id="m-prev-wrap" style="display:none;background:#fef3c7;border:1px solid #fde68a;border-radius:3px;padding:12px;margin-bottom:16px;">
        <div style="font-size:.7rem;text-transform:uppercase;color:#92400e;margin-bottom:4px;font-weight:700;" id="m-prev-meta"></div>
        <div style="font-size:.875rem;color:#374151;" id="m-prev-obs"></div>
      </div>

      <!-- Formulario -->
      <form method="POST" action="<?= url('Admin','responderSolicitud') ?>">
        <input type="hidden" name="id_solicitud" id="m-id">
        <div style="margin-bottom:14px;">
          <label class="form-label">Nuevo Estado</label>
          <select name="nuevo_estado" id="m-estado" class="form-control" required>
            <option value="">— Seleccionar —</option>
            <option value="en_revision">En Revisión</option>
            <option value="resuelta">Resuelta</option>
            <option value="rechazada">Rechazada</option>
          </select>
        </div>
        <div style="margin-bottom:16px;">
          <label class="form-label">Observación para el estudiante</label>
          <textarea name="observacion" id="m-obs" class="form-control" rows="3"
                    placeholder="Explica la decisión o solicita documentación adicional..."></textarea>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
          <button type="button" onclick="closeMgmt()" class="btn btn-ghost">Cancelar</button>
          <button type="submit" class="btn btn-navy">Guardar Respuesta</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Filtros -->
<div class="section-card" style="margin-bottom:18px;">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <input type="hidden" name="c" value="Admin"><input type="hidden" name="a" value="solicitudes">
        <div style="flex:1;min-width:180px;">
            <label class="form-label">Buscar</label>
            <input type="text" name="q" class="form-control" placeholder="Documento, nombre o tipo..." value="<?= h($filtros['q']) ?>">
        </div>
        <div style="min-width:150px;">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-control">
                <option value="">Todos</option>
                <?php foreach(['pendiente'=>'En Trámite','en_revision'=>'En Revisión','resuelta'=>'Resuelta','rechazada'=>'Rechazada'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= $filtros['estado']===$v?'selected':'' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="min-width:130px;">
            <label class="form-label">Sede</label>
            <select name="sede" class="form-control">
                <option value="">Todas</option>
                <?php foreach($sedes as $s): ?>
                <option value="<?= $s['id_sede'] ?>" <?= $filtros['sede']==$s['id_sede']?'selected':'' ?>><?= h($s['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-navy">Filtrar</button>
            <a href="<?= url('Admin','solicitudes') ?>" class="btn btn-ghost">Limpiar</a>
        </div>
        <span style="margin-left:auto;font-size:.82rem;color:#6b7280;align-self:center;"><?= count($solicitudes) ?> resultado(s)</span>
    </form>
</div>

<!-- Tabla -->
<div class="section-card">
    <div class="section-card-header">Listado de Solicitudes</div>
    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead><tr><th>N° Sol.</th><th>Documento</th><th>Estudiante</th><th>Sede / Jornada</th><th>Tipo de Solicitud</th><th>Fecha</th><th>Estado</th><th style="text-align:center;" title="Días sin responder">Días</th><th>Acción</th></tr></thead>
        <tbody>
        <?php foreach ($solicitudes as $s): ?>
        <?php
            $dias = isset($s['dias_sin_responder']) ? $s['dias_sin_responder'] : null;
            $diasBadge = '';
            if ($dias !== null) {
                $diasInt = (int)$dias;
                if ($diasInt >= 7) {
                    $diasBadge = '<span title="'.$diasInt.' días sin respuesta — urgente" style="display:inline-flex;align-items:center;justify-content:center;min-width:26px;height:22px;padding:0 7px;background:#dc2626;color:#fff;border-radius:11px;font-size:.75rem;font-weight:700;">'.$diasInt.'</span>';
                } elseif ($diasInt >= 4) {
                    $diasBadge = '<span title="'.$diasInt.' días sin respuesta — atención" style="display:inline-flex;align-items:center;justify-content:center;min-width:26px;height:22px;padding:0 7px;background:#d97706;color:#fff;border-radius:11px;font-size:.75rem;font-weight:700;">'.$diasInt.'</span>';
                } else {
                    $diasBadge = '<span title="'.$diasInt.' días sin respuesta" style="display:inline-flex;align-items:center;justify-content:center;min-width:26px;height:22px;padding:0 7px;background:#059669;color:#fff;border-radius:11px;font-size:.75rem;font-weight:700;">'.$diasInt.'</span>';
                }
            }
            // Datos para el modal embebidos en data-*
            $adjunto     = $s['archivo_adjunto'] ?? '';
            $respObs     = $s['resp_obs']        ?? '';
            $adminNom    = $s['admin_nombre']     ?? 'Admin';
            $fechaResp   = !empty($s['fecha_respuesta']) ? date('d/m/Y', strtotime($s['fecha_respuesta'])) : '—';
        ?>
        <tr>
            <td style="color:#9ca3af;font-size:.8rem;">SOL-<?= str_pad($s['id_solicitud'],4,'0',STR_PAD_LEFT) ?></td>
            <td style="font-family:monospace;font-size:.85rem;"><?= h($s['documento']) ?></td>
            <td style="font-weight:500;"><?= h($s['nombre_est']) ?></td>
            <td style="font-size:.83rem;"><?= h($s['sede']) ?> — <?= h($s['jornada']) ?></td>
            <td><?= h($s['nombre_tipo']) ?></td>
            <td style="font-size:.82rem;color:#6b7280;white-space:nowrap;"><?= date('d/m/Y', strtotime($s['fecha_creacion'])) ?></td>
            <td><span class="badge <?= badgeClass($s['estado']) ?>"><?= badgeLabel($s['estado']) ?></span></td>
            <td style="text-align:center;"><?= $diasBadge ?: '<span style="color:#d1d5db;font-size:.8rem;">—</span>' ?></td>
            <td>
                <button type="button" class="btn btn-ghost btn-sm" onclick="openMgmt(this)"
                    data-id="<?= $s['id_solicitud'] ?>"
                    data-num="SOL-<?= str_pad($s['id_solicitud'],4,'0',STR_PAD_LEFT) ?>"
                    data-estudiante="<?= h($s['nombre_est']) ?>"
                    data-documento="<?= h($s['documento']) ?>"
                    data-tipo="<?= h($s['nombre_tipo']) ?>"
                    data-sede="<?= h($s['sede']) ?> — <?= h($s['jornada']) ?>"
                    data-fecha="<?= date('d/m/Y H:i', strtotime($s['fecha_creacion'])) ?>"
                    data-desc="<?= h($s['descripcion'] ?? '—') ?>"
                    data-adjunto="<?= h($adjunto) ?>"
                    data-estado="<?= h($s['estado']) ?>"
                    data-badge-class="<?= badgeClass($s['estado']) ?>"
                    data-badge-label="<?= badgeLabel($s['estado']) ?>"
                    data-resp-obs="<?= h($respObs) ?>"
                    data-admin-nom="<?= h($adminNom) ?>"
                    data-fecha-resp="<?= h($fechaResp) ?>"
                >Gestionar</button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$solicitudes): ?>
        <tr><td colspan="9" style="text-align:center;color:#9ca3af;padding:24px;">No hay solicitudes con los filtros aplicados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<script>
const overlay = document.getElementById('mgmt-overlay');
const modal   = document.getElementById('mgmt-modal');

function openMgmt(btn) {
    const d = btn.dataset;

    document.getElementById('m-num').textContent  = d.num;
    document.getElementById('m-badge').innerHTML  =
        `<span class="badge ${d.badgeClass}">${d.badgeLabel}</span>`;
    document.getElementById('m-id').value         = d.id;
    document.getElementById('m-estudiante').textContent = d.estudiante;
    document.getElementById('m-documento').textContent  = d.documento;
    document.getElementById('m-tipo').textContent       = d.tipo;
    document.getElementById('m-sede').textContent       = d.sede;
    document.getElementById('m-fecha').textContent      = d.fecha;
    document.getElementById('m-desc').textContent       = d.desc;

    // Adjunto
    const adjWrap = document.getElementById('m-adjunto-wrap');
    if (d.adjunto) {
        document.getElementById('m-adjunto-link').href = '../../' + d.adjunto;
        adjWrap.style.display = 'block';
    } else {
        adjWrap.style.display = 'none';
    }

    // Respuesta previa
    const prevWrap = document.getElementById('m-prev-wrap');
    if (d.respObs) {
        document.getElementById('m-prev-meta').textContent =
            `Respuesta previa (${d.adminNom} — ${d.fechaResp})`;
        document.getElementById('m-prev-obs').textContent = d.respObs;
        prevWrap.style.display = 'block';
    } else {
        prevWrap.style.display = 'none';
    }

    // Estado y observación
    const sel = document.getElementById('m-estado');
    sel.value = d.estado !== 'pendiente' ? d.estado : '';
    document.getElementById('m-obs').value = d.respObs || '';

    // Mostrar overlay y animar modal
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
        modal.style.transform = 'translateY(0)';
        modal.style.opacity   = '1';
    });
}

function closeMgmt(e) {
    if (e && e.target !== overlay) return; // solo cierra si clic en fondo
    modal.style.transform = 'translateY(-20px)';
    modal.style.opacity   = '0';
    setTimeout(() => {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }, 200);
}

// Cerrar con Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && overlay.style.display === 'flex') closeMgmt();
});
</script>
