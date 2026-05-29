<?php $pageTitle = 'Administradores del Sistema'; $activeNav = 'admins'; ?>

<?php $msgs=['added'=>['success','Administrador creado.'],'dup'=>['error','El usuario o correo ya existe.'],'edited'=>['success','Administrador actualizado.'],'deleted'=>['info','Administrador desactivado.'],'self'=>['error','No puedes eliminarte a ti mismo.']];
if($msg && isset($msgs[$msg])): ?><script>window.addEventListener('load',()=>showToast('<?= $msgs[$msg][1] ?>','<?= $msgs[$msg][0] ?>'));</script><?php endif; ?>

<div style="background:linear-gradient(90deg,#4c1d95,#6d28d9);border-radius:4px;padding:18px 22px;margin-bottom:22px;display:flex;align-items:center;gap:14px;">
    <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    <div>
        <div style="font-family:'Lora',serif;font-size:1.1rem;font-weight:700;color:#fff;">Panel Superadmin — Gestión de Administradores</div>
        <div style="font-size:.8rem;color:rgba(255,255,255,.6);">Solo la cuenta superadmin puede acceder a esta sección.</div>
    </div>
    <button class="btn btn-sm" style="margin-left:auto;background:#fff;color:#4c1d95;font-weight:700;" onclick="document.getElementById('modal-nuevo-admin').classList.add('open')">+ Nuevo Admin</button>
</div>

<div class="section-card">
    <div class="section-card-header">Listado de Administradores</div>
    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead><tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Registrado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($admins as $a): ?>
        <tr>
            <td style="font-weight:500;"><?= h($a['nombre']) ?></td>
            <td style="font-family:monospace;font-size:.85rem;"><?= h($a['usuario']) ?></td>
            <td style="font-size:.83rem;color:#6b7280;"><?= h($a['correo']) ?></td>
            <td>
                <span class="badge badge-<?= $a['rol'] ?>">
                    <?= $a['rol']==='superadmin'?'⚡ Superadmin':($a['rol']==='admin'?'Admin':'Soporte') ?>
                </span>
            </td>
            <td><span class="badge <?= $a['activo']?'badge-resolved':'badge-rejected' ?>"><?= $a['activo']?'Activo':'Inactivo' ?></span></td>
            <td style="font-size:.8rem;color:#6b7280;"><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
            <td style="white-space:nowrap;">
                <button class="btn btn-ghost btn-sm" onclick='abrirEditarAdmin(<?= json_encode($a) ?>)'>Editar</button>
                <?php if ($a['id_admin'] != $_SESSION['sasa_uid']): ?>
                <button class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border:none;" onclick="confirmarDelAdmin(<?= $a['id_admin'] ?>,'<?= h($a['nombre']) ?>')">Eliminar</button>
                <?php else: ?>
                <span style="font-size:.75rem;color:#9ca3af;">Tú</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Modal: Nuevo Admin -->
<div class="modal-overlay" id="modal-nuevo-admin">
    <div class="modal-box" style="max-width:500px;">
        <div class="modal-header"><h3>Nuevo Administrador</h3><button class="modal-close" onclick="document.getElementById('modal-nuevo-admin').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= url('Admin','agregarAdmin') ?>">
        <div class="modal-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div style="grid-column:1/-1;"><label class="form-label">Nombre Completo *</label><input type="text" name="nombre" class="form-control" required></div>
                <div><label class="form-label">Usuario *</label><input type="text" name="usuario" class="form-control" required placeholder="Sin espacios"></div>
                <div><label class="form-label">Contraseña *</label><input type="text" name="password" class="form-control" required></div>
                <div style="grid-column:1/-1;"><label class="form-label">Correo *</label><input type="email" name="correo" class="form-control" required></div>
                <div style="grid-column:1/-1;">
                    <label class="form-label">Rol *</label>
                    <select name="rol" class="form-control">
                        <option value="admin">Admin</option>
                        <option value="soporte">Soporte</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-nuevo-admin').classList.remove('open')">Cancelar</button>
            <button type="submit" class="btn btn-navy">Crear Administrador</button>
        </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Admin -->
<div class="modal-overlay" id="modal-editar-admin">
    <div class="modal-box" style="max-width:500px;">
        <div class="modal-header"><h3>Editar Administrador</h3><button class="modal-close" onclick="document.getElementById('modal-editar-admin').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= url('Admin','editarAdmin') ?>">
        <input type="hidden" name="id_admin" id="ea-id">
        <div class="modal-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div style="grid-column:1/-1;"><label class="form-label">Nombre Completo *</label><input type="text" name="nombre" id="ea-nombre" class="form-control" required></div>
                <div><label class="form-label">Usuario *</label><input type="text" name="usuario" id="ea-usuario" class="form-control" required></div>
                <div><label class="form-label">Nueva Contraseña</label><input type="text" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar"></div>
                <div style="grid-column:1/-1;"><label class="form-label">Correo *</label><input type="email" name="correo" id="ea-correo" class="form-control" required></div>
                <div>
                    <label class="form-label">Rol *</label>
                    <select name="rol" id="ea-rol" class="form-control">
                        <option value="admin">Admin</option>
                        <option value="soporte">Soporte</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Estado</label>
                    <select name="activo" id="ea-activo" class="form-control"><option value="1">Activo</option><option value="0">Inactivo</option></select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-editar-admin').classList.remove('open')">Cancelar</button>
            <button type="submit" class="btn btn-navy">Guardar Cambios</button>
        </div>
        </form>
    </div>
</div>

<!-- Modal: Confirmar eliminar admin -->
<div class="modal-overlay" id="modal-del-admin">
    <div class="modal-box" style="max-width:400px;">
        <div class="modal-header"><h3>Confirmar Eliminación</h3><button class="modal-close" onclick="document.getElementById('modal-del-admin').classList.remove('open')">&times;</button></div>
        <div class="modal-body"><p style="font-size:.9rem;color:#374151;">¿Desactivar al administrador <strong id="da-nombre"></strong>?</p></div>
        <form method="POST" action="<?= url('Admin','eliminarAdmin') ?>">
            <input type="hidden" name="id_admin" id="da-id">
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modal-del-admin').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-danger">Sí, desactivar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirEditarAdmin(a) {
    document.getElementById('ea-id').value     = a.id_admin;
    document.getElementById('ea-nombre').value = a.nombre;
    document.getElementById('ea-usuario').value= a.usuario;
    document.getElementById('ea-correo').value = a.correo;
    document.getElementById('ea-rol').value    = a.rol;
    document.getElementById('ea-activo').value = a.activo;
    document.getElementById('modal-editar-admin').classList.add('open');
}
function confirmarDelAdmin(id,nombre){
    document.getElementById('da-id').value=id;
    document.getElementById('da-nombre').textContent=nombre;
    document.getElementById('modal-del-admin').classList.add('open');
}
</script>
