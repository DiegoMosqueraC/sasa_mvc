<?php
// core/Controller.php — Clase base para todos los controladores

class Controller {

    /**
     * Renderiza una vista pasándole variables.
     * @param string $view   Ruta relativa desde app/views/ (ej: 'admin/dashboard')
     * @param array  $data   Variables disponibles en la vista
     * @param string $layout Layout a usar: 'admin', 'estudiante', o 'none'
     */
    protected function render(string $view, array $data = [], string $layout = 'none'): void {
        // Extraer variables para la vista
        extract($data);

        $viewFile = APP . '/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("Vista no encontrada: $viewFile");
        }

        if ($layout === 'none') {
            require $viewFile;
        } else {
            // Capturar el contenido de la vista
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Renderizar layout con el contenido incrustado
            require APP . '/views/shared/layout_' . $layout . '.php';
        }
    }

    /**
     * Envía respuesta JSON (para peticiones AJAX)
     */
    protected function json(array $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
