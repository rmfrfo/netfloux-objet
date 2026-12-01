<?php
declare(strict_types=1);
class MovieController
{
  private string|null $errorMsg = null;
  private string|null $successMsg = null;
  private array|null $movies = null;
  private MovieModel $movieModel;

  public function __construct()
  {
    $this->movieModel = new MovieModel();
  }
  public function manage(): void
  {
    $action = filter_input(INPUT_GET, "action");
    if ($action === 'list') {
      $this->getMoviesList();
      $this->showMoviesList();
    }
  }

  public function showMoviesList(): void
  {
    require_once 'src/View/list.php';
  }

  public function getMoviesList(): void
  {
    try {
      $movies = $this->movieModel->getAll();
      var_dump($movies);
      $this->movies = $movies;
    } catch (PDOException $e) {
      $this->errorMsg = "Erreur lors de la récupération des films : " . $e->getMessage();
    }
  }
}