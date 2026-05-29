<?php
// core/helpers.php — Funciones utilitarias globales

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function badgeClass(string $estado): string {
    return match($estado) {
        'pendiente'   => 'badge-pending',
        'en_revision' => 'badge-review',
        'resuelta'    => 'badge-resolved',
        'rechazada'   => 'badge-rejected',
        default       => 'badge-pending',
    };
}

function badgeLabel(string $estado): string {
    return match($estado) {
        'pendiente'   => 'En Trámite',
        'en_revision' => 'En Revisión',
        'resuelta'    => 'Resuelta',
        'rechazada'   => 'Rechazada',
        default       => 'En Trámite',
    };
}

// ¿La solicitud puede editarse? Solo si está pendiente o en_revision
function solicitudEditable(string $estado): bool {
    return in_array($estado, ['pendiente', 'en_revision']);
}

function url(string $c = '', string $a = '', array $params = []): string {
    $base = 'index.php';
    $q    = array_filter(array_merge(['c' => $c, 'a' => $a], $params));
    return $base . ($q ? '?' . http_build_query($q) : '');
}

function redirect(string $c, string $a = 'index', array $params = []): void {
    header('Location: ' . url($c, $a, $params));
    exit;
}

function isAdmin(): bool {
    return ($_SESSION['sasa_role'] ?? '') === 'admin';
}

function isSuperAdmin(): bool {
    return isAdmin() && ($_SESSION['sasa_admin_rol'] ?? '') === 'superadmin';
}

function isEstudiante(): bool {
    return ($_SESSION['sasa_role'] ?? '') === 'estudiante';
}

function requireLogin(): void {
    if (empty($_SESSION['sasa_uid'])) redirect('Auth', 'login');
}

function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) redirect('Auth', 'login');
}

function requireSuperAdmin(): void {
    requireAdmin();
    if (!isSuperAdmin()) redirect('Admin', 'dashboard');
}

function requireEstudiante(): void {
    requireLogin();
    if (!isEstudiante()) redirect('Auth', 'login');
}
