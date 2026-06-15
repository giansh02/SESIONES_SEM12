<?php

require_once __DIR__ . '/../config/database.php';

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function validar(string $user, string $pwd): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT id, usuario, password, nombre, rol FROM usuarios WHERE usuario = :usuario LIMIT 1"
        );
        $stmt->execute([':usuario' => $user]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($pwd, $usuario['password'])) {
            return $usuario;
        }

        return false;
    }
}
