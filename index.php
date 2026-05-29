<?php
/**
 * SASA MVC v3.0 — Front Controller
 * ─────────────────────────────────
 * Punto de entrada único del sistema.
 * Toda URL pasa por aquí → Router → Controller → View
 *
 * URL pattern:  index.php?c=NombreController&a=accion&param=valor
 * Ejemplos:
 *   index.php                         → AuthController::login()
 *   index.php?c=Admin&a=dashboard     → AdminController::dashboard()
 *   index.php?c=Solicitud&a=index     → SolicitudController::index()
 */

define('ROOT',    __DIR__);
define('APP',     ROOT . '/app');
define('CORE',    ROOT . '/core');
define('CONFIG',  ROOT . '/config');

session_start();

// ── Autoloader ───────────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    $paths = [
        CORE . "/$class.php",
        APP  . "/controllers/{$class}.php",
        APP  . "/models/{$class}.php",
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) { require_once $path; return; }
    }
});

// ── Cargar config y helpers ──────────────────────────────────
require_once CONFIG . '/database.php';
require_once CORE   . '/helpers.php';

// ── Router ───────────────────────────────────────────────────
$controllerName = trim($_GET['c'] ?? 'Auth');
$action         = trim($_GET['a'] ?? 'login');

// Whitelist de controladores permitidos (seguridad)
$allowed = ['Auth', 'Admin', 'Solicitud', 'Estudiante', 'Reporte', 'Instalar'];
if (!in_array($controllerName, $allowed, true)) {
    $controllerName = 'Auth';
    $action         = 'login';
}

$controllerClass = $controllerName . 'Controller';
$controllerFile  = APP . '/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    die('<h2>Controlador no encontrado: ' . htmlspecialchars($controllerClass) . '</h2>');
}

require_once $controllerFile;

$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    die('<h2>Acción no encontrada: ' . htmlspecialchars($action) . '</h2>');
}

$controller->$action();
