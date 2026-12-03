<?php
declare(strict_types=1);
class MovieModel extends Model
{
  protected string $table = 'movie';

  public function addMovie(string $title, string $summary, int $release_year, int|null $duration, string|null $poster, int|null $category): bool
  {
    try {
      $request = $this->pdo->prepare('INSERT INTO ' . $this->table . ' (title, summary, release_year, duration, poster, category) VALUES (?, ?, ?, ?, ?, ?)');
      return $request->execute([$title, $summary, $release_year, $duration, $poster, $category]);
    } catch (PDOException $e) {
      return false;
    }
  }

  public function getMovieCategoryByMovieId(int $id): array
  {
    try {
      $request = $this->pdo->prepare('SELECT c.* FROM category c LEFT JOIN movie m ON c.id = m.category WHERE m.id = ?');
      $request->execute([$id]);
      $category = $request->fetch(PDO::FETCH_ASSOC);
      return $category ?: [];
    } catch (PDOException $e) {
      return [];
    }
  }

  public function getMovieById(int $id): array|false|null
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM ' . $this->table . ' WHERE id = ?');
      $request->execute([$id]);
      $movie = $request->fetch(PDO::FETCH_ASSOC);
      return $movie ?: false;
    } catch (PDOException $e) {
      return null;
    }
  }

  public function updateMovieNote(int $id, int $note): bool|null
  {
    try {
      $request = $this->pdo->prepare('UPDATE ' . $this->table . ' SET note = ? WHERE id = ?');
      return $request->execute([$note, $id]);
    } catch (PDOException $e) {
      return null;
    }
  }

  public function updateMovieWatched(int $id): bool|null
  {
    try {
      $request = $this->pdo->prepare('UPDATE ' . $this->table . ' SET is_watched = NOT is_watched WHERE id = ?');
      return $request->execute([$id]);
    } catch (PDOException $e) {
      var_dump($e->getMessage());
      return null;
    }
  }

  public function deleteMovie(int $id): bool|null
  {
    try {
      $request = $this->pdo->prepare('DELETE FROM ' . $this->table . ' WHERE id = ?');
      return $request->execute([$id]);
    } catch (PDOException $e) {
      return null;
    }
  }
}
