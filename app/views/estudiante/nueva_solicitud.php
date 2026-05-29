<?php $pageTitle = 'Nueva Solicitud'; $activeNav = 'nueva'; ?>
<div style="max-width:780px;margin:0 auto;">
<!-- Barra de pasos -->
<div style="display:flex;align-items:center;margin-bottom:28px;">
<?php $steps=['Datos Personales','Tipo de Solicitud','Descripción','Confirmación'];
foreach($steps as $i=>$sn): $n=$i+1; ?>
<div style="display:flex;align-items:center;flex:<?= $i<3?'1':'0' ?>;">
    <div style="display:flex;flex-direction:column;align-items:center;">
        <div id="sc-<?= $n ?>" style="width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;background:<?= $n===1?'var(--navy)':'#e5e7eb' ?>;color:<?= $n===1?'#fff':'#9ca3af' ?>;transition:all .3s;"><?= $n ?></div>
        <div id="sl-<?= $n ?>" style="font-size:.7rem;margin-top:5px;text-align:center;font-weight:<?= $n===1?'600':'400' ?>;color:<?= $n===1?'var(--navy)':'#9ca3af' ?>;white-space:nowrap;"><?= $sn ?></div>
    </div>
    <?php if($i<3): ?><div id="line-<?= $n ?>" style="flex:1;height:2px;background:#e5e7eb;margin:0 4px;margin-bottom:18px;transition:background .4s;"></div><?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<form method="POST" action="<?= url('Estudiante','crearSolicitud') ?>" enctype="multipart/form-data">
<input type="hidden" name="id_tipo" id="f-tipo-hidden" value="">
<div class="section-card">

<!-- Paso 1 -->
<div id="step-1">
    <div class="section-card-header">Paso 1 — Datos del Estudiante</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div><label class="form-label">Tipo Documento</label><input class="form-control" value="<?= h($est['tipo_documento']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Documento</label><input class="form-control" value="<?= h($est['documento']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Nombres</label><input class="form-control" value="<?= h($est['nombres']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Apellidos</label><input class="form-control" value="<?= h($est['apellidos']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Correo</label><input class="form-control" value="<?= h($est['correo']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Teléfono</label><input class="form-control" value="<?= h($est['telefono']??'') ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Sede</label><input class="form-control" value="<?= h($est['sede']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Jornada</label><input class="form-control" value="<?= h($est['jornada']) ?>" readonly style="background:#f8f9fb;"></div>
        <div style="grid-column:1/-1;"><label class="form-label">Programa</label><input class="form-control" value="<?= h($est['programa']) ?>" readonly style="background:#f8f9fb;"></div>
        <div><label class="form-label">Semestre</label><input class="form-control" value="<?= h($est['semestre']) ?>°" readonly style="background:#f8f9fb;"></div>
    </div>
    <p style="font-size:.8rem;color:#9ca3af;margin-top:10px;">* Datos tomados de tu perfil. Para correcciones, contacta a Registro y Control.</p>
</div>

<!-- Paso 2 -->
<div id="step-2" style="display:none;">
    <div class="section-card-header">Paso 2 — Tipo de Solicitud</div>
    <p style="font-size:.88rem;color:#6b7280;margin-bottom:16px;">Selecciona el trámite que deseas realizar:</p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
    <?php foreach ($tipos as $t): ?>
    <div class="tipo-card" data-id="<?= $t['id_tipo'] ?>" data-nombre="<?= h($t['nombre_tipo']) ?>" onclick="selectTipo(this)"
        style="padding:12px 14px;border:1px solid #e5e7eb;border-radius:3px;cursor:pointer;transition:all .2s;">
        <div style="font-weight:600;font-size:.875rem;color:#1a2744;"><?= h($t['nombre_tipo']) ?></div>
        <div style="font-size:.78rem;color:#9ca3af;margin-top:3px;"><?= h($t['descripcion']??'') ?></div>
    </div>
    <?php endforeach; ?>
    </div>
    <div id="tipo-error" style="color:#dc2626;font-size:.82rem;margin-top:10px;display:none;">Selecciona un tipo de solicitud.</div>
</div>

<!-- Paso 3 -->
<div id="step-3" style="display:none;">
    <div class="section-card-header">Paso 3 — Descripción y Adjunto</div>
    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:3px;padding:12px 14px;margin-bottom:16px;font-size:.85rem;color:#92400e;">
        <strong>Trámite seleccionado:</strong> <span id="tipo-display" style="font-weight:700;"></span>
    </div>
    <div style="margin-bottom:16px;">
        <label class="form-label">Descripción detallada *</label>
        <textarea name="descripcion" id="f-descripcion" class="form-control" rows="4" placeholder="Explica el motivo de tu solicitud..."></textarea>
    </div>
    <div>
        <label class="form-label">Adjuntar documento de soporte (opcional)</label>
        <div style="border:2px dashed #d1d5db;border-radius:3px;padding:20px;text-align:center;cursor:pointer;" id="dropZone" onclick="document.getElementById('adjunto').click();">
            <svg width="28" height="28" fill="none" stroke="#9ca3af" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 8px;display:block;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <p style="font-size:.85rem;color:#6b7280;margin:0;">Haz clic o arrastra tu archivo aquí</p>
            <p style="font-size:.75rem;color:#9ca3af;margin:4px 0 0;">PDF, DOCX, JPG — Máx. 5MB</p>
            <div id="file-name" style="margin-top:8px;font-size:.8rem;color:#1a2744;font-weight:600;"></div>
        </div>
        <input type="file" name="adjunto" id="adjunto" style="display:none;" accept=".pdf,.docx,.jpg,.jpeg,.png" onchange="document.getElementById('file-name').textContent='📎 '+this.files[0].name;document.getElementById('dropZone').style.borderColor='#059669';">
    </div>
</div>

<!-- Paso 4 -->
<div id="step-4" style="display:none;">
    <div class="section-card-header">Paso 4 — Confirmación</div>
    <div style="background:#f0f7f4;border:1px solid #a7f3d0;border-radius:3px;padding:16px;margin-bottom:16px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <svg width="20" height="20" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span style="font-weight:700;color:#065f46;font-family:'Lora',serif;">Revisa antes de enviar</span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div><div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;">Estudiante</div><div style="font-weight:600;"><?= h($est['nombres'].' '.$est['apellidos']) ?></div></div>
            <div><div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;">Trámite</div><div style="font-weight:600;" id="c-tipo">—</div></div>
            <div><div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;">Sede</div><div style="font-weight:600;"><?= h($est['sede']) ?></div></div>
            <div><div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;">Programa</div><div style="font-weight:600;font-size:.83rem;"><?= h($est['programa']) ?></div></div>
            <div style="grid-column:1/-1;"><div style="font-size:.72rem;text-transform:uppercase;color:#6b7280;">Descripción</div><div id="c-desc" style="font-size:.87rem;color:#374151;"></div></div>
        </div>
    </div>
</div>

<!-- Navegación -->
<div style="display:flex;justify-content:space-between;padding-top:20px;border-top:1px solid #f3f4f6;margin-top:20px;">
    <button type="button" class="btn btn-ghost" id="btnPrev" onclick="prevStep()" style="display:none;">← Anterior</button>
    <div style="margin-left:auto;display:flex;gap:10px;">
        <button type="button" class="btn btn-navy" id="btnNext" onclick="nextStep()">Siguiente →</button>
        <button type="submit" class="btn btn-gold" id="btnSubmit" style="display:none;">Enviar Solicitud</button>
    </div>
</div>
</div>
</form>
</div>

<script>
let step=1,totalSteps=4,tipoId=null,tipoName='';
function updateSteps(){for(let i=1;i<=totalSteps;i++){const c=document.getElementById('sc-'+i),l=document.getElementById('sl-'+i);if(!c)continue;if(i<step){c.style.background='#059669';c.style.color='#fff';c.innerHTML='✓';l.style.color='#059669';l.style.fontWeight='600';const ln=document.getElementById('line-'+i);if(ln)ln.style.background='#059669';}else if(i===step){c.style.background='var(--navy)';c.style.color='#fff';c.innerHTML=i;l.style.color='var(--navy)';l.style.fontWeight='700';}else{c.style.background='#e5e7eb';c.style.color='#9ca3af';c.innerHTML=i;l.style.color='#9ca3af';l.style.fontWeight='400';}const p=document.getElementById('step-'+i);if(p)p.style.display=i===step?'':'none';}document.getElementById('btnPrev').style.display=step>1?'':'none';document.getElementById('btnNext').style.display=step<totalSteps?'':'none';document.getElementById('btnSubmit').style.display=step===totalSteps?'':'none';}
function nextStep(){if(step===2){if(!tipoId){document.getElementById('tipo-error').style.display='';return;}document.getElementById('tipo-display').textContent=tipoName;document.getElementById('f-tipo-hidden').value=tipoId;}if(step===3){document.getElementById('c-tipo').textContent=tipoName;document.getElementById('c-desc').textContent=document.getElementById('f-descripcion').value||'(Sin descripción)';}if(step<totalSteps){step++;updateSteps();}}
function prevStep(){if(step>1){step--;updateSteps();}}
function selectTipo(el){document.querySelectorAll('.tipo-card').forEach(c=>{c.style.background='';c.style.borderColor='#e5e7eb';});el.style.background='#f0f4ff';el.style.borderColor='var(--navy-mid)';tipoId=el.dataset.id;tipoName=el.dataset.nombre;document.getElementById('tipo-error').style.display='none';}
updateSteps();
</script>
