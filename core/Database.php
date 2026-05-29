<?php
// core/Database.php — Conexión PDO singleton

class Database {
    private static ?PDO $instance = null;

    public static function get(): PDO {
        if (self::$instance !== null) return self::$instance;

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die('
            <div style="font-family:sans-serif;padding:40px;max-width:600px;margin:60px auto;background:#fff1f2;border:2px solid #fca5a5;border-radius:8px;">
                <h2 style="color:#dc2626;margin:0 0 8px;">Error de conexión a la base de datos</h2>
                <p>Verifica que MySQL esté corriendo y que <code>sasa_db</code> exista.</p>
                <p style="color:#6b7280;font-size:.85rem;">Ejecuta <b>sasa_install.sql</b> en phpMyAdmin y luego abre <b>instalar.php</b></p>
                <p style="color:#9ca3af;font-size:.8rem;margin-top:12px;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
            </div>');
        }
        return self::$instance;
    }
}
