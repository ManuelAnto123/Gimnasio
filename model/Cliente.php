<?php

require_once __DIR__ . '/../config/Database.php';

class Cliente
{
  private PDO $pdo;

  public function __construct()
  {
    $database = new Database();
    $this->pdo = $database->conectar();
  }

  public function listar(): array
  {
    // CORRECCIÓN: La tabla se llama 'clientes' (plural)
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function obtenerPorId(int $idCliente): ?array
  {
    $sql = "SELECT * FROM clientes WHERE id_cliente = :id_cliente LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'id_cliente' => $idCliente
    ]);

    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    return $cliente ?: null;
  }

  public function dniExiste(string $dni, ?int $idExcluir = null): bool
  {
    if ($idExcluir !== null) {
      $sql = "SELECT id_cliente FROM clientes WHERE dni = :dni AND id_cliente != :id_cliente LIMIT 1";
      $params = ['dni' => $dni, 'id_cliente' => $idExcluir];
    } else {
      $sql = "SELECT id_cliente FROM clientes WHERE dni = :dni LIMIT 1";
      $params = ['dni' => $dni];
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return (bool) $stmt->fetch();
  }

  public function registrar(array $datos): int
  {
    // CORRECCIÓN: Tabla 'clientes', columnas 'nombres' y 'apellidos' (en plural)
    // Se eliminó 'direccion' porque no existe en tu tabla SQL
    $sql = "INSERT INTO clientes (
          nombres,
          apellidos,
          dni,
          telefono,
          correo
        ) VALUES (
          :nombres,
          :apellidos,
          :dni,
          :telefono,
          :correo
        )";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
      'nombres'   => $datos['nombres'],
      'apellidos' => $datos['apellidos'],
      'dni'       => $datos['dni'],
      'telefono'  => $datos['telefono'],
      'correo'    => $datos['correo']
    ]);

    return (int) $this->pdo->lastInsertId();
  }

  public function actualizar(int $idCliente, array $datos): bool
  {
    // CORRECCIÓN: Tabla 'clientes', columnas 'nombres' y 'apellidos'
    $sql = "UPDATE clientes SET
          nombres   = :nombres,
          apellidos = :apellidos,
          dni       = :dni,
          telefono  = :telefono,
          correo    = :correo
        WHERE id_cliente = :id_cliente";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
      'nombres'    => $datos['nombres'],
      'apellidos'  => $datos['apellidos'],
      'dni'        => $datos['dni'],
      'telefono'   => $datos['telefono'],
      'correo'     => $datos['correo'],
      'id_cliente' => $idCliente
    ]);
  }

  public function eliminar(int $idCliente): bool
  {
    // CORRECCIÓN: Tabla 'clientes'
    $sql = "DELETE FROM clientes WHERE id_cliente = :id_cliente";
    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
      'id_cliente' => $idCliente
    ]);
  }
}