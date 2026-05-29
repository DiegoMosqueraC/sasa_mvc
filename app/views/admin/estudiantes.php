<?php $pageTitle = 'Gestión de Estudiantes'; $activeNav = 'estudiantes'; ?>

<?php
$msgs = ['added'=>['success','Estudiante registrado exitosamente.'],'dup'=>['error','El documento o correo ya existe.'],'edited'=>['success','Estudiante actualizado.'],'deleted'=>['info','Estudiante desactivado del sistema.']];
if ($msg && isset($msgs[$msg])): ?>
<script>window.addEventListener('load',()=>showToast('<?= $msgs[$msg][1] ?>','<?= $msgs[$msg][0] ?>'));</script>
<?php endif; ?>

<!-- KPIs -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px;">
    <div class="stat-card" style="border-left-color:#1a2744;">
        <div class="stat-num" style="color:#1a2744;" data-count="<?= $totalActivos ?>">0</div>
        <div class="stat-label">Estudiantes Activos</div>
    </div>
    <div class="stat-card delay-1" style="border-left-color:#c9922a;">
        <div class="stat-num" style="color:#c9922a;" data-count="<?= count($estudiantes) ?>">0</div>
        <div class="stat-label">En esta vista</div>
    </div>
    <div class="stat-card delay-2" style="border-left-color:#059669;">
        <div class="stat-num" style="color:#059669;" data-count="<?= (int)$totalSolsAbiertas ?>">0</div>
        <div class="stat-label">Solicitudes Abiertas</div>
    </div>
</div>

<!-- Filtros + Botón agregar -->
<div class="section-card" style="margin-bottom:18px;">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <input type="hidden" name="c" value="Admin"><input type="hidden" name="a" value="estudiantes">
        <div style="flex:1;min-width:200px;">
            <label class="form-label">Buscar</label>
            <input type="text" name="q" class="form-control" placeholder="Documento, nombre o programa..." value="<?= h($filtros['q']) ?>">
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
            <a href="<?= url('Admin','estudiantes') ?>" class="btn btn-ghost">Limpiar</a>
        </div>
        <div style="margin-left:auto;">
            <button type="button" class="btn btn-gold" onclick="document.getElementById('modal-nuevo').classList.add('open')">+ Registrar Estudiante</button>
        </div>
    </form>
</div>

<!-- Tabla -->
<div class="section-card">
    <div class="section-card-header">Listado de Estudiantes</div>
    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead><tr><th>Documento</th><th>Nombre Completo</th><th>Programa</th><th>Sede / Jornada</th><th>Semestre</th><th>Sols. Abiertas</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($estudiantes as $e): ?>
        <tr>
            <td style="font-family:monospace;font-size:.85rem;"><?= h($e['documento']) ?></td>
            <td>
                <div style="font-weight:500;"><?= h($e['nombres'].' '.$e['apellidos']) ?></div>
                <div style="font-size:.75rem;color:#9ca3af;"><?= h($e['correo']) ?></div>
            </td>
            <td style="font-size:.83rem;max-width:160px;"><?= h($e['programa']) ?></td>
            <td style="font-size:.83rem;white-space:nowrap;"><?= h($e['sede']) ?> — <?= h($e['jornada']) ?></td>
            <td style="text-align:center;"><?= $e['semestre'] ?>°</td>
            <td style="text-align:center;">
                <?php if ($e['sols_abiertas']>0): ?>
                    <span class="badge badge-pending"><?= $e['sols_abiertas'] ?></span>
                <?php else: ?><span style="color:#d1d5db;">—</span><?php endif; ?>
            </td>
            <td><span class="badge <?= $e['activo']?'badge-resolved':'badge-rejected' ?>"><?= $e['activo']?'Activo':'Inactivo' ?></span></td>
            <td style="white-space:nowrap;">
                <button class="btn btn-ghost btn-sm" onclick='abrirEditar(<?= json_encode($e) ?>)'>Editar</button>
                <button class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border:none;" onclick="confirmarEliminar(<?= $e['id_estudiante'] ?>, '<?= h($e['nombres'].' '.$e['apellidos']) ?>')">Eliminar</button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$estudiantes): ?>
        <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:24px;">No hay estudiantes con los filtros aplicados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Modal: Nuevo Estudiante -->
<div class="modal-overlay" id="modal-nuevo">
    <div class="modal-box" style="max-width:620px;">
        <div class="modal-header">
            <h3>Registrar Nuevo Estudiante</h3>
            <button class="modal-close" onclick="document.getElementById('modal-nuevo').classList.remove('open')">&times;</button>
        </div>
        <form method="POST" action="<?= url('Admin','agregarEstudiante') ?>">
        <div class="modal-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label class="form-label">Tipo Documento</label>
                    <select name="tipo_documento" class="form-control"><option>CC</option><option>TI</option><option>Pasaporte</option><option>CE</option></select>
                </div>
                <div>
                    <label class="form-label">Número Documento *</label>
                    <input type="text" name="documento" class="form-control" required placeholder="Ej: 1098001">
                </div>
                <div>
                    <label class="form-label">Nombres *</label>
                    <input type="text" name="nombres" class="form-control" required>
                </div>
                <div>
                    <label class="form-label">Apellidos *</label>
                    <input type="text" name="apellidos" class="form-control" required>
                </div>
                <div>
                    <label class="form-label">Correo *</label>
                    <input type="email" name="correo" class="form-control" required>
                </div>
                <div>
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>
                <div style="grid-column:1/-1;">
                    <label class="form-label">Programa Académico *</label>
                    <select name="id_programa" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach($programas as $p): ?>
                        <option value="<?= $p['id_programa'] ?>"><?= h($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Sede *</label>
                    <select name="id_sede" class="form-control" required>
                        <?php foreach($sedes as $s): ?><option value="<?= $s['id_sede'] ?>"><?= h($s['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Jornada *</label>
                    <select name="id_jornada" class="form-control" required>
                        <?php foreach($jornadas as $j): ?><option value="<?= $j['id_jornada'] ?>"><?= h($j['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Semestre *</label>
                    <select name="semestre" class="form-control" required>
                        <?php for($i=1;$i<=10;$i++): ?><option value="<?= $i ?>"><?= $i ?>°</option><?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Contraseña *</label>
                    <input type="text" name="password" class="form-control" required placeholder="Contraseña inicial">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-nuevo').classList.remove('open')">Cancelar</button>
            <button type="submit" class="btn btn-navy">Registrar</button>
        </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Estudiante -->
<div class="modal-overlay" id="modal-editar">
    <div class="modal-box" style="max-width:620px;">
        <div class="modal-header">
            <h3>Editar Estudiante</h3>
            <button class="modal-close" onclick="document.getElementById('modal-editar').classList.remove('open')">&times;</button>
        </div>
        <form method="POST" action="<?= url('Admin','editarEstudiante') ?>">
        <input type="hidden" name="id_estudiante" id="edit-id">
        <div class="modal-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div><label class="form-label">Nombres *</label><input type="text" name="nombres" id="edit-nombres" class="form-control" required></div>
                <div><label class="form-label">Apellidos *</label><input type="text" name="apellidos" id="edit-apellidos" class="form-control" required></div>
                <div><label class="form-label">Correo *</label><input type="email" name="correo" id="edit-correo" class="form-control" required></div>
                <div><label class="form-label">Teléfono</label><input type="text" name="telefono" id="edit-telefono" class="form-control"></div>
                <div style="grid-column:1/-1;">
                    <label class="form-label">Programa Académico *</label>
                    <select name="id_programa" id="edit-programa" class="form-control" required>
                        <?php foreach($programas as $p): ?><option value="<?= $p['id_programa'] ?>"><?= h($p['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Sede *</label>
                    <select name="id_sede" id="edit-sede" class="form-control">
                        <?php foreach($sedes as $s): ?><option value="<?= $s['id_sede'] ?>"><?= h($s['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Jornada *</label>
                    <select name="id_jornada" id="edit-jornada" class="form-control">
                        <?php foreach($jornadas as $j): ?><option value="<?= $j['id_jornada'] ?>"><?= h($j['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Semestre *</label>
                    <select name="semestre" id="edit-semestre" class="form-control">
                        <?php for($i=1;$i<=10;$i++): ?><option value="<?= $i ?>"><?= $i ?>°</option><?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Estado</label>
                    <select name="activo" id="edit-activo" class="form-control"><option value="1">Activo</option><option value="0">Inactivo</option></select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-editar').classList.remove('open')">Cancelar</button>
            <button type="submit" class="btn btn-navy">Guardar Cambios</button>
        </div>
        </form>
    </div>
</div>

<!-- Modal: Confirmar eliminación -->
<div class="modal-overlay" id="modal-del">
    <div class="modal-box" style="max-width:420px;">
        <div class="modal-header"><h3>Confirmar Eliminación</h3><button class="modal-close" onclick="document.getElementById('modal-del').classList.remove('open')">&times;</button></div>
        <div class="modal-body">
            <p style="font-size:.9rem;color:#374151;">¿Desactivar al estudiante <strong id="del-nombre"></strong>? No se eliminarán sus solicitudes.</p>
        </div>
        <form method="POST" action="<?= url('Admin','eliminarEstudiante') ?>">
            <input type="hidden" name="id_estudiante" id="del-id">
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-del').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-danger">Sí, desactivar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirEditar(e) {
    document.getElementById('edit-id').value       = e.id_estudiante;
    document.getElementById('edit-nombres').value  = e.nombres;
    document.getElementById('edit-apellidos').value= e.apellidos;
    document.getElementById('edit-correo').value   = e.correo;
    document.getElementById('edit-telefono').value = e.telefono||'';
    document.getElementById('edit-programa').value = e.id_programa;
    document.getElementById('edit-sede').value     = e.id_sede;
    document.getElementById('edit-jornada').value  = e.id_jornada;
    document.getElementById('edit-semestre').value = e.semestre;
    document.getElementById('edit-activo').value   = e.activo;
    document.getElementById('modal-editar').classList.add('open');
}
function confirmarEliminar(id, nombre) {
    document.getElementById('del-id').value    = id;
    document.getElementById('del-nombre').textContent = nombre;
    document.getElementById('modal-del').classList.add('open');
}
</script>
