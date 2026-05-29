<?php
require_once CORE . '/Controller.php';

class InstalController extends Controller {
    public function index(): void {
        $db     = Database::get();
        $pasos  = [];
        $ok     = true;

        try {
            $tablas    = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            $req       = ['administradores','estudiantes','solicitudes','tipos_solicitud','sedes','jornadas','programas'];
            $faltantes = array_diff($req, $tablas);
            if ($faltantes) { $pasos[] = ['err','Tablas faltantes: '.implode(', ',$faltantes)]; $ok=false; }
            else              $pasos[] = ['ok', 'Base de datos: todas las tablas existen'];
        } catch(Exception $e) { $pasos[]=['err','BD: '.$e->getMessage()]; $ok=false; }

        if ($ok) {
            $hA = password_hash('admin123', PASSWORD_BCRYPT);
            $hE = password_hash('est123',   PASSWORD_BCRYPT);
            $db->prepare("UPDATE administradores SET password=?")->execute([$hA]);
            $db->prepare("UPDATE estudiantes SET password=?")    ->execute([$hE]);
            $pasos[] = ['ok','Contraseñas de admins → <b>admin123</b>'];
            $pasos[] = ['ok','Contraseñas de estudiantes → <b>est123</b>'];

            $row = $db->query("SELECT password FROM administradores WHERE usuario='admin' LIMIT 1")->fetch();
            if ($row && password_verify('admin123', $row['password']))
                $pasos[] = ['ok','Login admin verificado ✓'];
            else { $pasos[] = ['err','Login admin falló']; $ok=false; }
        }
        $pasos[] = ['info','PHP '.PHP_VERSION.' — password_hash disponible'];
        $this->render('auth/instalar', compact('pasos','ok'));
    }
}
