<?php
$pageTitle = $pageTitle ?? 'SASA';
$activeNav = $activeNav ?? '';
$sesNombre = $_SESSION['sasa_nombre'] ?? 'Estudiante';
$initials  = implode('', array_map(fn($w)=>strtoupper($w[0]), array_slice(explode(' ',$sesNombre),0,2)));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= h($pageTitle) ?> — SASA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#1a2744;--navy-mid:#243360;--gold:#c9922a;--gold-light:#e8b45a;--sidebar-w:230px}
        *,*::before,*::after{box-sizing:border-box}
        body{font-family:'Source Sans 3',sans-serif;background:#f0f2f5;margin:0;min-height:100vh}
        h1,h2,h3{font-family:'Lora',serif}
        .sidebar{position:fixed;top:0;left:0;bottom:0;width:var(--sidebar-w);background:var(--navy);z-index:100;display:flex;flex-direction:column;overflow:hidden}
        .sidebar-brand{padding:20px 20px 16px;border-bottom:1px solid rgba(255,255,255,.08)}
        .sidebar-brand-name{font-family:'Lora',serif;font-size:1.3rem;font-weight:700;color:#fff}
        .sidebar-brand-sub{font-size:.72rem;color:rgba(255,255,255,.45);letter-spacing:.06em;text-transform:uppercase;margin-top:2px}
        .sidebar-gold-line{height:2px;background:linear-gradient(90deg,var(--gold),transparent)}
        .sidebar-nav{flex:1;padding:16px 0;overflow-y:auto}
        .nav-section-label{font-size:.67rem;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:8px 20px 4px;font-weight:600}
        .nav-item{display:flex;align-items:center;gap:10px;padding:9px 20px;color:rgba(255,255,255,.65);text-decoration:none;font-size:.9rem;font-weight:500;transition:background .18s,color .18s;border-left:3px solid transparent}
        .nav-item:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.9)}
        .nav-item.active{background:rgba(201,146,42,.12);color:var(--gold-light);border-left-color:var(--gold)}
        .sidebar-footer{padding:14px 20px;border-top:1px solid rgba(255,255,255,.08)}
        .user-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:var(--navy);flex-shrink:0}
        .user-name{font-size:.83rem;font-weight:600;color:#fff}
        .user-role{font-size:.7rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.05em}
        .logout-btn{display:flex;align-items:center;gap:6px;margin-top:10px;color:rgba(255,100,100,.7);font-size:.82rem;text-decoration:none;padding:5px 0;transition:color .2s}
        .logout-btn:hover{color:#ff6b6b}
        .sidebar-nav::-webkit-scrollbar{width:4px}
        .sidebar-nav::-webkit-scrollbar-thumb{background:rgba(255,255,255,.15);border-radius:2px}
        .main-wrap{margin-left:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .topbar-title{font-family:'Lora',serif;font-size:1.15rem;font-weight:600;color:var(--navy)}
        .topbar-breadcrumb{font-size:.78rem;color:#9ca3af;margin-top:2px}
        .page-content{flex:1;padding:28px}
        .stat-card{background:#fff;border-radius:4px;padding:20px 22px;box-shadow:0 1px 4px rgba(0,0,0,.07);border-left:4px solid transparent;transition:transform .2s,box-shadow .2s;animation:fade-up .5s ease both}
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 4px 14px rgba(0,0,0,.1)}
        .stat-card .stat-num{font-family:'Lora',serif;font-size:2.1rem;font-weight:700;line-height:1}
        .stat-card .stat-label{font-size:.8rem;text-transform:uppercase;letter-spacing:.07em;color:#6b7280;margin-top:4px}
        .stat-card .stat-sub{font-size:.8rem;color:#9ca3af;margin-top:6px}
        .data-table{width:100%;border-collapse:collapse}
        .data-table thead tr{background:#f8f9fb;border-bottom:2px solid #e5e7eb}
        .data-table th{padding:10px 14px;font-size:.73rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#6b7280;text-align:left}
        .data-table td{padding:11px 14px;font-size:.875rem;color:#374151;border-bottom:1px solid #f3f4f6}
        .data-table tr:hover td{background:#fafafa}
        .badge{display:inline-block;padding:2px 9px;border-radius:99px;font-size:.73rem;font-weight:700}
        .badge-pending{background:#fef3c7;color:#92400e}
        .badge-resolved{background:#d1fae5;color:#065f46}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .badge-review{background:#dbeafe;color:#1e40af}
        .form-label{display:block;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#4b5563;margin-bottom:5px}
        .form-control{width:100%;padding:9px 13px;border:1px solid #d1d5db;border-radius:3px;font-size:.9rem;font-family:'Source Sans 3',sans-serif;color:#1f2937;transition:border-color .2s,box-shadow .2s;outline:none;background:#fff}
        .form-control:focus{border-color:var(--navy-mid);box-shadow:0 0 0 3px rgba(36,51,96,.1)}
        .section-card{background:#fff;border-radius:4px;box-shadow:0 1px 4px rgba(0,0,0,.07);padding:22px 24px;margin-bottom:22px;animation:fade-up .4s ease both}
        .section-card-header{font-family:'Lora',serif;font-size:1.05rem;font-weight:600;color:var(--navy);border-bottom:1px solid #f3f4f6;padding-bottom:12px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between}
        .btn{padding:8px 18px;border-radius:3px;font-size:.875rem;font-weight:600;cursor:pointer;border:none;transition:all .2s;font-family:'Source Sans 3',sans-serif;text-decoration:none;display:inline-block}
        .btn-navy{background:var(--navy);color:#fff}.btn-navy:hover{background:var(--navy-mid)}
        .btn-gold{background:var(--gold);color:#fff}.btn-gold:hover{background:var(--gold-light)}
        .btn-ghost{background:transparent;color:var(--navy);border:1px solid #d1d5db}.btn-ghost:hover{background:#f3f4f6}
        .btn-sm{padding:5px 12px;font-size:.8rem}
        .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;display:none;align-items:center;justify-content:center;padding:20px}
        .modal-overlay.open{display:flex;animation:fade-in .2s ease}
        .modal-box{background:#fff;border-radius:4px;max-width:560px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.3);animation:modal-enter .25s cubic-bezier(.22,1,.36,1) both}
        .modal-header{padding:18px 22px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between}
        .modal-header h3{font-family:'Lora',serif;font-size:1.05rem;font-weight:600;color:var(--navy)}
        .modal-close{cursor:pointer;color:#9ca3af;font-size:1.3rem;border:none;background:none}
        .modal-body{padding:20px 22px}
        .modal-footer{padding:14px 22px;border-top:1px solid #f3f4f6;display:flex;gap:10px;justify-content:flex-end}
        #toast{position:fixed;bottom:24px;right:24px;z-index:999;min-width:280px;padding:13px 18px;border-radius:4px;font-size:.875rem;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.2);display:none;align-items:center;gap:10px}
        #toast.show{display:flex;animation:toast-in .3s ease}
        #toast.success{background:#065f46;color:#fff}
        #toast.error{background:#991b1b;color:#fff}
        #toast.info{background:var(--navy);color:#fff}
        @keyframes fade-up{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
        @keyframes fade-in{from{opacity:0}to{opacity:1}}
        @keyframes modal-enter{from{opacity:0;transform:scale(.94)}to{opacity:1;transform:scale(1)}}
        @keyframes toast-in{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
        .delay-1{animation-delay:.05s}.delay-2{animation-delay:.1s}.delay-3{animation-delay:.15s}
        .editable-badge{background:#fef3c7;color:#92400e;border:1px solid #fde68a;padding:3px 10px;border-radius:99px;font-size:.75rem;font-weight:700}
        .readonly-badge{background:#f3f4f6;color:#6b7280;border:1px solid #e5e7eb;padding:3px 10px;border-radius:99px;font-size:.75rem;font-weight:700}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-name">SASA</div>
        <div class="sidebar-brand-sub">Portal Estudiantil</div>
    </div>
    <div class="sidebar-gold-line"></div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Mi Portal</div>
        <a href="<?= url('Estudiante','dashboard') ?>" class="nav-item <?= $activeNav==='dashboard'?'active':'' ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Inicio
        </a>
        <a href="<?= url('Estudiante','nuevaSolicitud') ?>" class="nav-item <?= $activeNav==='nueva'?'active':'' ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Nueva Solicitud
        </a>
        <a href="<?= url('Estudiante','misSolicitudes') ?>" class="nav-item <?= $activeNav==='mis'?'active':'' ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
            Mis Solicitudes
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="user-avatar"><?= h($initials) ?></div>
            <div>
                <div class="user-name"><?= h($sesNombre) ?></div>
                <div class="user-role">Estudiante</div>
            </div>
        </div>
        <a href="<?= url('Auth','logout') ?>" class="logout-btn">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            Cerrar sesión
        </a>
    </div>
</aside>
<div class="main-wrap">
    <header class="topbar">
        <div>
            <div class="topbar-title"><?= h($pageTitle) ?></div>
            <div class="topbar-breadcrumb">Portal Estudiantil &rsaquo; <?= h($pageTitle) ?></div>
        </div>
        <div style="font-size:.8rem;color:#6b7280;"><?= date('d M Y') ?></div>
    </header>
    <div class="page-content">

<?= $content ?>

    </div>
    <footer style="background:#fff;border-top:1px solid #e5e7eb;padding:12px 28px;display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:.75rem;color:#9ca3af;">&copy; 2026 — SASA v3.0 MVC</span>
        <span style="font-size:.75rem;color:#d1d5db;">v3.0</span>
    </footer>
</div>
<div id="toast"></div>
<script>
function showToast(msg,type='success'){const t=document.getElementById('toast');t.className='show '+type;t.innerHTML=msg;setTimeout(()=>{t.className=''},3500);}
function animateCount(el,target){let s=0;const step=target/30;const ti=setInterval(()=>{s+=step;if(s>=target){el.textContent=target;clearInterval(ti);return;}el.textContent=Math.round(s);},30);}
document.querySelectorAll('[data-count]').forEach(el=>animateCount(el,parseInt(el.dataset.count)));
document.querySelectorAll('.stat-card').forEach((c,i)=>c.style.animationDelay=(i*.06)+'s');
</script>
</body>
</html>
