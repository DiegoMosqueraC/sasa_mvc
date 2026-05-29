<?php
// app/controllers/EstudianteController.php

require_once CORE . '/Controller.php';
require_once APP  . '/models/SolicitudModel.php';
require_once APP  . '/models/EstudianteModel.php';

class EstudianteController extends Controller {

    private SolicitudModel  $solModel;
    private EstudianteModel $estModel;

    public function __construct() {
        requireEstudiante();
        $this->solModel = new SolicitudModel();
        $this->estModel = new EstudianteModel();
    }

    public function dashboard(): void {
        $idEst     = (int)$_SESSION['sasa_uid'];
        $est       = $this->estModel->getById($idEst);
        $kpis      = $this->solModel->kpisPorEstudiante($idEst);
        $recientes = $this->solModel->getByEstudiante($idEst);
        $tipos     = $this->solModel->getTipos();
        $this->render('estudiante/dashboard', compact('est','kpis','recientes','tipos'), 'estudiante');
    }

    public function misSolicitudes(): void {
        $idEst       = (int)$_SESSION['sasa_uid'];
        $filtros     = ['q' => $_GET['q'] ?? '', 'estado' => $_GET['estado'] ?? ''];
        $solicitudes = $this->solModel->getByEstudiante($idEst, $filtros);
        $kpis        = $this->solModel->kpisPorEstudiante($idEst);
        $msg         = $_GET['msg'] ?? '';
        $newId       = (int)($_GET['new'] ?? 0);
        $this->render('estudiante/mis_solicitudes', compact('solicitudes','kpis','filtros','msg','newId'), 'estudiante');
    }

    public function nuevaSolicitud(): void {
        $idEst = (int)$_SESSION['sasa_uid'];
        $est   = $this->estModel->getById($idEst);
        $tipos = $this->solModel->getTipos();
        $this->render('estudiante/nueva_solicitud', compact('est','tipos'), 'estudiante');
    }

    public function crearSolicitud(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Estudiante', 'nuevaSolicitud');
        $idEst   = (int)$_SESSION['sasa_uid'];
        $idTipo  = (int)$_POST['id_tipo'];
        $desc    = trim($_POST['descripcion'] ?? '');
        $archivo = $this->subirArchivo();
        $idSol   = $this->solModel->crear($idEst, $idTipo, $desc, $archivo);
        redirect('Estudiante', 'misSolicitudes', ['msg' => 'created', 'new' => $idSol]);
    }

    public function editarSolicitud(): void {
        $idEst = (int)$_SESSION['sasa_uid'];
        $idSol = (int)($_GET['id'] ?? 0);
        $sol   = $this->solModel->getById($idSol);

        if (!$sol || (int)$sol['id_estudiante'] !== $idEst) {
            redirect('Estudiante', 'misSolicitudes');
        }
        if (!solicitudEditable($sol['estado'])) {
            redirect('Estudiante', 'verSolicitud', ['id' => $idSol]);
        }

        $tipos = $this->solModel->getTipos();
        $msg   = $_GET['msg'] ?? '';
        $this->render('estudiante/editar_solicitud', compact('sol','tipos','msg'), 'estudiante');
    }

    public function guardarEdicion(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('Estudiante', 'misSolicitudes');

        $idEst  = (int)$_SESSION['sasa_uid'];
        $idSol  = (int)$_POST['id_solicitud'];
        $idTipo = (int)$_POST['id_tipo'];
        $desc   = trim($_POST['descripcion'] ?? '');
        $archivo = (!empty($_FILES['adjunto']['name'])) ? $this->subirArchivo() : null;

        $ok = $this->solModel->editar($idSol, $idEst, $idTipo, $desc, $archivo);
        if ($ok) {
            redirect('Estudiante', 'editarSolicitud', ['id' => $idSol, 'msg' => 'saved']);
        } else {
            redirect('Estudiante', 'misSolicitudes', ['msg' => 'error']);
        }
    }

    public function verSolicitud(): void {
        $idEst = (int)$_SESSION['sasa_uid'];
        $idSol = (int)($_GET['id'] ?? 0);
        $sol   = $this->solModel->getById($idSol);

        if (!$sol || (int)$sol['id_estudiante'] !== $idEst) {
            redirect('Estudiante', 'misSolicitudes');
        }
        $this->render('estudiante/ver_solicitud', compact('sol'), 'estudiante');
    }

    private function subirArchivo(): ?string {
        if (empty($_FILES['adjunto']['name'])) return null;
        $uploadDir = ROOT . '/public/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext     = strtolower(pathinfo($_FILES['adjunto']['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
        if (!in_array($ext, $allowed) || $_FILES['adjunto']['size'] > 5*1024*1024) return null;
        $filename = 'sol_' . $_SESSION['sasa_uid'] . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['adjunto']['tmp_name'], $uploadDir . $filename)) {
            return 'public/uploads/' . $filename;
        }
        return null;
    }
}
