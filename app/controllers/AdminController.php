<?php
// app/controllers/AdminController.php

require_once CORE . '/Controller.php';
require_once APP  . '/models/SolicitudModel.php';
require_once APP  . '/models/EstudianteModel.php';
require_once APP  . '/models/AdminModel.php';

class AdminController extends Controller {

    private SolicitudModel $solModel;
    private EstudianteModel $estModel;
    private AdminModel $adminModel;

    public function __construct() {
        requireAdmin();
        $this->solModel   = new SolicitudModel();
        $this->estModel   = new EstudianteModel();
        $this->adminModel = new AdminModel();
    }

    // ── Dashboard ────────────────────────────────────────────
    public function dashboard(): void {
        $kpis      = $this->solModel->kpis();
        $recientes = $this->solModel->recientes(8);
        $porTipo   = (new ReporteModel())->porTipo();
        $porSede   = (new ReporteModel())->porSede();
        $totalEst  = $this->estModel->totalActivos();

        $this->render('admin/dashboard', compact('kpis','recientes','porTipo','porSede','totalEst'),  'admin');
    }

    // ── Solicitudes ──────────────────────────────────────────
    public function solicitudes(): void {
        $filtros     = ['q' => $_GET['q'] ?? '', 'estado' => $_GET['estado'] ?? '', 'sede' => $_GET['sede'] ?? ''];
        $solicitudes = $this->solModel->getAll($filtros);
        $sedes       = $this->estModel->getSedes();
        $detalle     = null;
        $msg         = $_GET['msg'] ?? '';

        if (!empty($_GET['id'])) {
            $detalle = $this->solModel->getById((int)$_GET['id']);
        }

        $this->render('admin/solicitudes', compact('solicitudes','sedes','filtros','detalle','msg'), 'admin');
    }

    public function responderSolicitud(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'solicitudes');

        $idSol  = (int)$_POST['id_solicitud'];
        $estado = $_POST['nuevo_estado'];
        $obs    = trim($_POST['observacion']);
        $idAdm  = (int)$_SESSION['sasa_uid'];

        $this->solModel->responder($idSol, $estado, $obs, $idAdm);
        redirect('Admin', 'solicitudes', ['msg' => 'ok']);
    }

    // ── Estudiantes ──────────────────────────────────────────
    public function estudiantes(): void {
        $filtros     = ['q' => $_GET['q'] ?? '', 'sede' => $_GET['sede'] ?? ''];
        $estudiantes = $this->estModel->getAll($filtros);
        $programas   = $this->estModel->getProgramas();
        $sedes       = $this->estModel->getSedes();
        $jornadas    = $this->estModel->getJornadas();
        $totalActivos        = $this->estModel->totalActivos();
        $totalSolsAbiertas   = $this->solModel->kpis()['pendiente'] + $this->solModel->kpis()['en_revision'];
        $msg         = $_GET['msg'] ?? '';

        $this->render('admin/estudiantes',
            compact('estudiantes','programas','sedes','jornadas','totalActivos','totalSolsAbiertas','filtros','msg'),
            'admin'
        );
    }

    public function agregarEstudiante(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'estudiantes');

        $ok = $this->estModel->agregar([
            'documento'      => trim($_POST['documento']),
            'tipo_documento' => $_POST['tipo_documento'],
            'nombres'        => trim($_POST['nombres']),
            'apellidos'      => trim($_POST['apellidos']),
            'correo'         => trim($_POST['correo']),
            'telefono'       => trim($_POST['telefono'] ?? ''),
            'id_programa'    => (int)$_POST['id_programa'],
            'id_sede'        => (int)$_POST['id_sede'],
            'id_jornada'     => (int)$_POST['id_jornada'],
            'semestre'       => (int)$_POST['semestre'],
            'password'       => trim($_POST['password']),
        ]);
        redirect('Admin', 'estudiantes', ['msg' => $ok ? 'added' : 'dup']);
    }

    public function editarEstudiante(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'estudiantes');

        $this->estModel->editar((int)$_POST['id_estudiante'], [
            'nombres'     => trim($_POST['nombres']),
            'apellidos'   => trim($_POST['apellidos']),
            'correo'      => trim($_POST['correo']),
            'telefono'    => trim($_POST['telefono'] ?? ''),
            'id_programa' => (int)$_POST['id_programa'],
            'id_sede'     => (int)$_POST['id_sede'],
            'id_jornada'  => (int)$_POST['id_jornada'],
            'semestre'    => (int)$_POST['semestre'],
            'activo'      => isset($_POST['activo']) ? 1 : 0,
        ]);
        redirect('Admin', 'estudiantes', ['msg' => 'edited']);
    }

    public function eliminarEstudiante(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'estudiantes');
        $this->estModel->eliminar((int)$_POST['id_estudiante']);
        redirect('Admin', 'estudiantes', ['msg' => 'deleted']);
    }

    // ── Administradores (solo superadmin) ────────────────────
    public function admins(): void {
        requireSuperAdmin();
        $admins = $this->adminModel->getAll();
        $msg    = $_GET['msg'] ?? '';
        $this->render('admin/admins', compact('admins', 'msg'), 'admin');
    }

    public function agregarAdmin(): void {
        requireSuperAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'admins');

        $ok = $this->adminModel->agregar([
            'nombre'   => trim($_POST['nombre']),
            'correo'   => trim($_POST['correo']),
            'usuario'  => trim($_POST['usuario']),
            'password' => trim($_POST['password']),
            'rol'      => $_POST['rol'],
        ]);
        redirect('Admin', 'admins', ['msg' => $ok ? 'added' : 'dup']);
    }

    public function editarAdmin(): void {
        requireSuperAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'admins');

        $this->adminModel->editar((int)$_POST['id_admin'], [
            'nombre'   => trim($_POST['nombre']),
            'correo'   => trim($_POST['correo']),
            'usuario'  => trim($_POST['usuario']),
            'rol'      => $_POST['rol'],
            'activo'   => isset($_POST['activo']) ? 1 : 0,
            'password' => trim($_POST['password'] ?? ''),
        ]);
        redirect('Admin', 'admins', ['msg' => 'edited']);
    }

    public function eliminarAdmin(): void {
        requireSuperAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Admin', 'admins');

        $ok = $this->adminModel->eliminar((int)$_POST['id_admin'], (int)$_SESSION['sasa_uid']);
        redirect('Admin', 'admins', ['msg' => $ok ? 'deleted' : 'self']);
    }
}

// Necesario para el dashboard
require_once APP . '/models/ReporteModel.php';
