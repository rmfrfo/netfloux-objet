<?php
declare(strict_types=1);

class Database
{
  private static PDO|null $pdo = null;

  public static function getConnection(): PDO
  {
    if (self::$pdo === null) {
      try {
        self::$pdo = new PDO('mysql:host=localhost;dbname=netfloux;charset=utf8', 'root', '', [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

      } catch (PDOException $e) {
        die('Echec connexion BDD:' . $e->getMessage());
      }
    }

    return self::$pdo;
  }
}