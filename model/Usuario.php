<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function login(string $identificador, string $clave): ?array {
        // Ajustado a: nombre_usuario, correo y estado
        $sql = 'SELECT * FROM usuario WHERE (nombre_usuario = :nombre OR correo = :correo) AND estado = "Activo" LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nombre' => $identificador, ':correo' => $identificador]);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            return null;
        }

        // Ajustado a la columna: contrasena
        if ($clave === $usuario['contrasena'] || password_verify($clave, $usuario['contrasena'])) {
            return $usuario;
        }

        return null;
    }
}
?>