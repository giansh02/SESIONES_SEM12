<?php

require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController
{
    private $model;

    public function login()
    {
require_once './views/login.php';
    }
      
    public function validar()
    {
        $user = $_POST['usuario'];
        $pwd = $_POST['password'];

        $model = new UsuarioModel();
        $usuario = $model->validar($user, $pwd);

        if ($usuario) {
            $_SESSION['usuario'] = $usuario ['usuario'];
            $_SESSION['nombre'] = $usuario ['nombre'];
            $_SESSION['rol'] = $usuario ['rol'];
            header('Location: index.php?action=dashboard');
            exit;
        } else {
            header('Location: index.php?error=1');
            exit;
        }
    }
    public function dashboard()
    {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?action=login');
            exit();
        }
        require_once './views/dashboard.php';
    }
}