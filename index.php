<?php
session_start();
require_once './controllers/UsuarioController.php';

$controller = new UsuarioController();

$action = $_GET['action'] ?? 'login';
switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'validar':
        $controller->validar();
        break;
    case 'dashboard':
        $controller->dashboard();
        break;
    default:
        $controller->login();
        break;
}