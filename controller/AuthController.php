<?php
require_once __DIR__ . '/../model/Usuario.php';

class AuthController
{
  public function login(string $nombre, string $clave): bool
  {
    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->login($nombre, $clave);
    if ($usuario) {
      $_SESSION['id_usuario'] = $usuario['id_usuario'];
      // Guardamos el nombre_usuario de tu tabla SQL
      $_SESSION['usuario'] = $usuario['nombre_usuario'];
      $_SESSION['rol'] = $usuario['rol'];
      return true;
    }
    return false;
  }

  public static function verificarSesion(): void{
    if (empty($_SESSION['id_usuario'])) {
      header('Location: login.php');
      exit;
    }
  }
}
?>