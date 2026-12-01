<?php
declare(strict_types=1);
class UserModel extends Model
{
  protected string $table = 'user';

  public function getUserByEmail(string $email): array|false|null
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM user WHERE email = ?');
      $request->execute([$email]);

      $result = $request->fetch();
      return $result;
    } catch (PDOException $e) {
      var_dump($e->getMessage());
      return null;
    }
  }

  public function getUserByUsername(string $username): array|false|null
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM user WHERE username = ?');
      $request->execute([$username]);

      $result = $request->fetch();
      return $result;
    } catch (PDOException $e) {
      var_dump($e->getMessage());
      return null;
    }
  }

  public function addUser(string $email, string $password, string $username): string|false
  {
    try {
      $id = bin2hex(random_bytes(4));
      $request = $this->pdo->prepare('INSERT INTO user (id, email, `password`, username) VALUES (?, ?, ?, ?)');
      $request->execute([$id, $email, $password, $username]);

      return $id;
    } catch (PDOException $e) {
      var_dump($e->getMessage());
      return false;
    }
  }

  public function fetchUser(string $email, string $password): string|false
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM user WHERE email = ?');
      $request->execute([$email]);
      $user = $request->fetch();

      return $user;
    } catch (PDOException $e) {
      var_dump($e->getMessage());
      return false;
    }
  }
}