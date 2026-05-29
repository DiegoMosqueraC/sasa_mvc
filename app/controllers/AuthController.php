<?php
// app/controllers/AuthController.php

require_once CORE . '/Controller.php';
require_once APP  . '/models/AuthModel.php';

class AuthController extends Controller {

    private AuthModel $model;

    public function __construct() {
        $this->model = new AuthModel();
    }

    public function login(): void {
        // Si ya está logueado, redirigir
        if (!empty($_SESSION['sasa_uid'])) {
            redirect($_SESSION['sasa_role'] === 'admin' ? 'Admin' : 'Estudiante', 'dashboard');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rol      = trim($_POST['rol']      ?? '');
            $usuario  = trim($_POST['usuario']  ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($rol === 'admin') {
                $admin = $this->model->findAdmin($usuario);
                if ($admin && password_verify($password, $admin['password'])) {
                    $_SESSION['sasa_uid']       = $admin['id_admin'];
                    $_SESSION['sasa_role']      = 'admin';
                    $_SESSION['sasa_nombre']    = $admin['nombre'];
                    $_SESSION['sasa_user']      = $admin['usuario'];
                    $_SESSION['sasa_admin_rol'] = $admin['rol']; // superadmin | admin | soporte
                    redirect('Admin', 'dashboard');
                }
            } else {
                $est = $this->model->findEstudiante($usuario);
                if ($est && password_verify($password, $est['password'])) {
                    $_SESSION['sasa_uid']      = $est['id_estudiante'];
                    $_SESSION['sasa_role']     = 'estudiante';
                    $_SESSION['sasa_nombre']   = $est['nombres'] . ' ' . $est['apellidos'];
                    $_SESSION['sasa_user']     = $est['documento'];
                    $_SESSION['sasa_programa'] = $est['programa'];
                    $_SESSION['sasa_sede']     = $est['sede'];
                    $_SESSION['sasa_jornada']  = $est['jornada'];
                    $_SESSION['sasa_semestre'] = $est['semestre'];
                    redirect('Estudiante', 'dashboard');
                }
            }
            $error = 'Usuario o contraseña incorrectos.';
        }

        $this->render('auth/login', ['error' => $error, 'post' => $_POST]);
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
