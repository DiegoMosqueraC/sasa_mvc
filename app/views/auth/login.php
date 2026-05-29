<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>SASA — Ingreso al Sistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#1a2744;--navy-mid:#243360;--gold:#c9922a;--gold-light:#e8b45a}
        body{font-family:'Source Sans 3',sans-serif}
        h1,h2,h3{font-family:'Lora',serif}
        .login-bg{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-mid) 60%,#1e3a5f 100%);min-height:100vh;position:relative;overflow:hidden}
        .login-bg::before{content:'';position:absolute;top:-80px;left:-80px;width:380px;height:380px;border-radius:50%;background:rgba(201,146,42,.08);animation:pulse-circle 6s ease-in-out infinite}
        .login-bg::after{content:'';position:absolute;bottom:-100px;right:-60px;width:500px;height:500px;border-radius:50%;background:rgba(201,146,42,.05);animation:pulse-circle 8s ease-in-out infinite reverse}
        @keyframes pulse-circle{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.15);opacity:.7}}
        .login-card{background:#fff;border-radius:4px;box-shadow:0 24px 64px rgba(0,0,0,.35);animation:card-enter .6s cubic-bezier(.22,1,.36,1) both}
        @keyframes card-enter{from{opacity:0;transform:translateY(32px)}to{opacity:1;transform:translateY(0)}}
        .gold-bar{height:4px;background:linear-gradient(90deg,var(--gold),var(--gold-light))}
        .form-input{border:1px solid #d1d5db;border-radius:3px;padding:10px 14px;width:100%;font-size:.95rem;transition:border-color .2s,box-shadow .2s;outline:none;font-family:'Source Sans 3',sans-serif}
        .form-input:focus{border-color:var(--navy-mid);box-shadow:0 0 0 3px rgba(36,51,96,.12)}
        .btn-primary{background:var(--navy);color:#fff;padding:11px 24px;border-radius:3px;font-weight:600;font-size:.95rem;cursor:pointer;width:100%;transition:background .2s,transform .1s;border:none;font-family:'Source Sans 3',sans-serif}
        .btn-primary:hover{background:var(--navy-mid)}
        .btn-primary:active{transform:translateY(1px)}
        .role-tab{flex:1;padding:8px;text-align:center;font-size:.85rem;font-weight:600;letter-spacing:.04em;cursor:pointer;border:1px solid #d1d5db;transition:all .2s;text-transform:uppercase;background:#fff}
        .role-tab.active-tab{background:var(--navy);color:#fff;border-color:var(--navy)}
        .role-tab:first-child{border-radius:3px 0 0 3px}
        .role-tab:last-child{border-radius:0 3px 3px 0}
        .watermark-text{font-family:'Lora',serif;font-size:clamp(4rem,10vw,8rem);font-weight:700;color:rgba(255,255,255,.03);position:absolute;bottom:20px;left:50%;transform:translateX(-50%);white-space:nowrap;pointer-events:none;user-select:none}
        .logo-icon{width:60px;height:60px;background:linear-gradient(135deg,var(--navy),var(--navy-mid));border:2px solid var(--gold);border-radius:4px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;animation:logo-pop .5s .3s cubic-bezier(.34,1.56,.64,1) both}
        @keyframes logo-pop{from{opacity:0;transform:scale(.6)}to{opacity:1;transform:scale(1)}}
        .label-text{font-size:.8rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#4b5563;margin-bottom:5px;display:block}
        .hint-badge{font-size:.7rem;background:#f0f4ff;border:1px solid #c7d2fe;color:#3730a3;padding:2px 8px;border-radius:99px;display:inline-block}
        @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-6px)}40%,80%{transform:translateX(6px)}}
    </style>
</head>
<body>
<div class="login-bg flex flex-col items-center justify-center px-4">
    <div class="watermark-text">SASA</div>
    <div class="login-card w-full max-w-md relative z-10">
        <div class="gold-bar"></div>
        <div class="p-8 pb-6">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width:30px;height:30px;">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </div>
            <div class="text-center mb-6">
                <h1 style="font-size:1.5rem;font-weight:700;color:#1f2937;line-height:1.3;">Sistema de Solicitudes<br>Académicas</h1>
                <p style="font-size:.85rem;color:#6b7280;margin-top:4px;">Ingresa al portal institucional</p>
            </div>
            <form method="POST" id="loginForm">
                <input type="hidden" name="rol" id="hiddenRol" value="estudiante">
                <div style="display:flex;margin-bottom:20px;">
                    <button type="button" class="role-tab active-tab" onclick="setRole('estudiante',this)">Estudiante</button>
                    <button type="button" class="role-tab" onclick="setRole('admin',this)">Administrador</button>
                </div>
                <div style="margin-bottom:14px;">
                    <label class="label-text">Usuario</label>
                    <input type="text" name="usuario" class="form-input" id="inputUsuario" placeholder="Número de documento" required value="<?= h($post['usuario'] ?? '') ?>">
                </div>
                <div style="margin-bottom:14px;">
                    <label class="label-text">Contraseña</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <div style="text-align:center;margin-bottom:14px;">
                    <span class="hint-badge">Demo — Estudiante: <b>1098001</b> / <b>est123</b> &nbsp;|&nbsp; Admin: <b>admin</b> / <b>admin123</b></span>
                </div>
                <?php if ($error): ?>
                <p style="color:#dc2626;font-size:.85rem;text-align:center;margin-bottom:10px;"><?= h($error) ?></p>
                <?php endif; ?>
                <button type="submit" class="btn-primary">Ingresar al Sistema</button>
            </form>
        </div>
        <div style="padding:10px 32px;background:#f9fafb;border-top:1px solid #f3f4f6;text-align:center;font-size:.72rem;color:#9ca3af;border-radius:0 0 4px 4px;">
            &copy; 2026 — Institución Universitaria SASA
        </div>
    </div>
    <p style="color:rgba(255,255,255,.2);font-size:.72rem;margin-top:18px;z-index:10;">v3.0 MVC — Desarrollado por Diego Mosquera y Julian Erazo</p>
</div>
<script>
function setRole(role,btn){
    document.getElementById('hiddenRol').value=role;
    document.querySelectorAll('.role-tab').forEach(t=>t.classList.remove('active-tab'));
    btn.classList.add('active-tab');
    document.getElementById('inputUsuario').placeholder=role==='admin'?'Usuario administrador':'Número de documento';
}
<?php if ($error): ?>document.querySelector('.login-card').style.animation='shake 0.4s ease';<?php endif; ?>
</script>
</body>
</html>
