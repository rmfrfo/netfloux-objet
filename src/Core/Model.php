<?php
declare(strict_types=1);
abstract class Model
{
  protected PDO $pdo;
  protected string $table;

  public function __construct()
  {
    $this->pdo = Database::getConnection();
  }

  public function getAll(): array|false|null
  {
    try {
      $request = $this->pdo->query('SELECT * FROM ' . $this->table);
      return $request->fetchAll();
    } catch (PDOException $e) {

    }
  }
}