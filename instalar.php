<?php
define('ROOT',   __DIR__);
define('APP',    ROOT . '/app');
define('CORE',   ROOT . '/core');
define('CONFIG', ROOT . '/config');

require_once CONFIG . '/database.php';
require_once CORE   . '/Database.php';
require_once CORE   . '/helpers.php';

$db     = Database::get();
$pasos  = [];
$ok     = true;

try {
    $tablas    = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $req       = ['administradores','estudiantes','solicitudes','tipos_solicitud','sedes','jornadas','programas'];
    $faltantes = array_diff($req, $tablas);
    if ($faltantes) { $pasos[]=['err','Tablas faltantes: '.implode(', ',$faltantes)]; $ok=false; }
    else              $pasos[]=['ok','Base de datos: todas las tablas existen ('.count($tablas).' tablas)'];
} catch(Exception $e) { $pasos[]=['err','Error BD: '.$e->getMessage()]; $ok=false; }

if ($ok) {
    $n = (int)$db->query("SELECT COUNT(*) FROM administradores")->fetchColumn();
    if ($n===0) { $pasos[]=['err','No hay administradores. Ejecuta sasa_install.sql primero.']; $ok=false; }
    else          $pasos[]=['ok',"Administradores en BD: $n"];
}

if ($ok) {
    $hA = password_hash('admin123', PASSWORD_BCRYPT);
    $hE = password_hash('est123',   PASSWORD_BCRYPT);
    $db->prepare("UPDATE administradores SET password=?")->execute([$hA]);
    $db->prepare("UPDATE estudiantes    SET password=?")->execute([$hE]);
    $pasos[]=['ok','Contraseñas de administradores → <b>admin123</b>'];
    $pasos[]=['ok','Contraseñas de estudiantes → <b>est123</b>'];

    $row = $db->query("SELECT password FROM administradores WHERE usuario='admin' LIMIT 1")->fetch();
    if ($row && password_verify('admin123',$row['password'])) $pasos[]=['ok','Login admin verificado ✓'];
    else { $pasos[]=['err','Verificación de login admin falló']; $ok=false; }

    $row2 = $db->query("SELECT password FROM estudiantes WHERE documento='1098001' LIMIT 1")->fetch();
    if ($row2 && password_verify('est123',$row2['password'])) $pasos[]=['ok','Login estudiante verificado ✓'];
    else { $pasos[]=['err','Verificación de login estudiante falló']; $ok=false; }
}
$pasos[]=['info','PHP '.PHP_VERSION.' — password_hash disponible'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Instalador SASA v3.0</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:'Source Sans 3',sans-serif;background:#f0f2f5;padding:40px 16px}
        .card{background:#fff;border-radius:6px;max-width:580px;margin:0 auto;box-shadow:0 4px 24px rgba(0,0,0,.12);overflow:hidden}
        .topbar{height:5px;background:linear-gradient(90deg,#1a2744,#c9922a)}.body{padding:32px}
        h1{font-family:'Lora',serif;color:#1a2744;font-size:1.5rem;margin-bottom:4px}.sub{color:#9ca3af;font-size:.85rem;margin-bottom:24px}
        .paso{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:4px;margin-bottom:8px;font-size:.875rem;line-height:1.5}
        .ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
        .err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
        .info{background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af}
        .result-ok{background:#f0fdf4;border:2px solid #86efac;border-radius:4px;padding:18px;margin-top:20px}
        .result-err{background:#fef2f2;border:2px solid #fca5a5;border-radius:4px;padding:18px;margin-top:20px}
        .creds{background:#1a2744;color:#fff;border-radius:4px;padding:18px;margin-top:16px;font-size:.9rem;line-height:2.4}
        .creds b{color:#e8b45a}
        .btn{display:inline-block;background:#1a2744;color:#fff;padding:12px 26px;border-radius:4px;text-decoration:none;font-weight:700;font-size:.9rem;margin-top:18px}
        .warn{font-size:.75rem;color:#9ca3af;margin-top:14px;line-height:1.6}
        h3{font-family:'Lora',serif;font-size:1.05rem;margin-bottom:6px}
    </style>
</head>
<body>
<div class="card">
    <div class="topbar"></div>
    <div class="body">
        <h1>Instalador SASA v3.0 MVC</h1>
        <p class="sub">Diagnóstico y activación de contraseñas</p>
        <?php foreach($pasos as [$tipo,$msg]): ?>
        <div class="paso <?= $tipo ?>">
            <span><?= $tipo==='ok'?'✅':($tipo==='err'?'❌':'ℹ️') ?></span>
            <span><?= $msg ?></span>
        </div>
        <?php endforeach; ?>
        <?php if($ok): ?>
        <div class="result-ok">
            <h3 style="color:#166534;">🎉 ¡Instalación completada con éxito!</h3>
            <p style="color:#166534;font-size:.875rem;margin-top:4px;">El sistema está listo para usarse.</p>
        </div>
        <div class="creds">
            👤 <b>Administrador</b><br>
            &nbsp;&nbsp;Usuario: <b>admin</b> &nbsp;|&nbsp; Contraseña: <b>admin123</b><br><br>
            🎓 <b>Estudiante</b><br>
            &nbsp;&nbsp;Usuario: <b>1098001</b> &nbsp;|&nbsp; Contraseña: <b>est123</b><br>
            <span style="color:rgba(255,255,255,.4);font-size:.78rem;">Otros: 1087342, 1093871, 1076543, 1065231</span>
        </div>
        <a href="index.php" class="btn">→ Ir al Login</a>
        <p class="warn">⚠ Puedes eliminar <code>instalar.php</code> una vez que hayas ingresado al sistema.</p>
        <?php else: ?>
        <div class="result-err">
            <h3 style="color:#991b1b;">Hay errores — revisa los puntos rojos</h3>
            <p style="color:#991b1b;font-size:.875rem;margin-top:6px;">
                1. Asegúrate de que MySQL esté corriendo en XAMPP<br>
                2. Importa <code>sasa_install.sql</code> en phpMyAdmin<br>
                3. Verifica la conexión en <code>config/database.php</code><br>
                4. Recarga esta página
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
