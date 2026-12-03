<?php
declare(strict_types=1);
class MovieController implements ControllerInterface
{
  private string|null $errorMsg = null;
  private string|null $successMsg = null;
  private array $movies = [];
  private int $moviesCount = 0;
  private MovieModel $movieModel;
  private OmdbService $omdbService;
  private array $searchResults = [];
  private array $categories = [];
  private string $search = '';

  private CategoryModel $categoryModel;
  private array $omdbGenres = [
    'Action' => 'Action',
    'Adventure' => 'Aventure',
    'Comedy' => 'Comédie',
    'Drama' => 'Drame',
    'Horror' => 'Horreur',
    'Romance' => 'Romance',
    'Sci-Fi' => 'SF',
    'Thriller' => 'Thriller',
    'Western' => 'Western',
    'Fantasy' => 'Fantastique',
  ];
  public function __construct()
  {
    $this->movieModel = new MovieModel();
    $this->omdbService = new OmdbService();
    $this->categoryModel = new CategoryModel();
  }
  public function manage(): void
  {
    if (!isset($_SESSION['user'])) {
      header('Location: index.php?page=user&action=signin');
      exit();
    }
    $action = filter_input(INPUT_GET, "action");
    if ($action === 'list') {
      $this->getMoviesList();
      $this->showMoviesList();
    } else if ($action === 'addMovie') {
      $this->showAddMovie();
    } else if ($action === 'details') {
      $this->showMovieDetails();
    }
  }

  public function showMoviesList(): void
  {
    require_once 'src/View/list.php';
  }

  public function showAddMovie(): void
  {
    $this->omdbService = new OmdbService();
    $this->categoryModel = new CategoryModel();
    $categories = $this->categoryModel->getAll();

    if ($categories === null) {
      $this->errorMsg = "Impossible de récupérer les catégories.";
    } else if ($categories === false) {
      $this->errorMsg = "Aucune catégorie trouvée.";
    } else {
      $this->categories = $categories;
    }
    $imdbId = filter_input(INPUT_POST, 'imdbID');
    if (is_string($imdbId)) {
      $this->addMovieFromOmdb(trim($imdbId));
    }

    $this->searchOmdb();
    require_once 'src/View/addMovie.php';
  }

  public function getMoviesList(): void
  {
    try {
      $movies = $this->movieModel->getAll();
      if ($movies === null) {
        $this->errorMsg = "Impossible de récupérer la liste des films.";
      } else if ($movies === false) {
        $this->errorMsg = "Aucun film trouvé.";
      } else {
        $this->movies = $movies;
        $this->moviesCount = count($movies);
      }
    } catch (PDOException $e) {
      $this->errorMsg = "Erreur lors de la récupération des films : " . $e->getMessage();
    }
  }

  private function searchOmdb(): void
  {
    $search = filter_input(INPUT_GET, 'search');
    $this->search = is_string($search) ? trim($search) : '';

    if ($this->search === '') {
      return;
    }

    $this->searchResults = $this->omdbService->search($this->search);

    if (empty($this->searchResults)) {
      $this->errorMsg = "Aucun résultat trouvé pour la recherche : " . htmlspecialchars($this->search);
    }
  }

  private function addMovieFromOmdb(string $imdbId): void
  {
    $movie = $this->omdbService->getMovie($imdbId);

    if ($movie === null) {
      $this->errorMsg = "Impossible de récupérer les informations du film depuis OMDB.";
      return;
    }

    $category = $this->findCategory($movie['genres']);
    $added = $this->movieModel->addMovie($movie['title'], $movie['summary'], $movie['year'], $movie['time'], $movie['poster'], $category['id'] ?? null);
    if ($added) {
      $this->successMsg = "Film" . $movie['title'] . " ajouté " . ($category ? 'dans la catégorie ' . $category['name'] : 'sans catégorie') . ".";
    } else {
      $this->errorMsg = "Le film " . $movie['title'] . " n'a pas pu être ajouté.";
    }
  }

  private function findCategory(array $genres): array|null
  {
    foreach ($genres as $genre) {
      $categoryName = $this->omdbGenres[$genre] ?? null;

      foreach ($this->categories as $category) {
        if ($category['name'] === $categoryName) {
          return $category;
        }
      }
    }
    return null;
  }

  private function showMovieDetails(): void
  {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT);
    $watched = filter_input(INPUT_POST, 'save-watched', FILTER_VALIDATE_INT);

    $delete = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_BOOLEAN);
    if ($id === null || $id === false) {
      header('Location: index.php?page=movie&action=list');
      exit();
    }

    try {
      $movie = $this->movieModel->getMovieById($id);
      if ($movie === null) {
        $this->errorMsg = "Impossible de récupérer les détails du film.";
      } else if ($movie === false) {
        $this->errorMsg = "Film introuvable.";
      } else {
        $category_id = $movie['category'];
        $category = $this->movieModel->getMovieCategoryByMovieId($category_id);
        var_dump($category);
        // Mise à jour de la note si le formulaire a été soumis
        if ($note !== null && $note !== false) {
          $updated = $this->movieModel->updateMovieNote($id, $note);
          if ($updated) {
            $this->successMsg = "La note du film a été mise à jour.";
            $movie['note'] = $note;
          } else {
            $this->errorMsg = "Impossible de mettre à jour la note du film.";
          }
        }

        // Mise à jour du statut de "vu" si le formulaire a été soumis
        /// $watched is a integer!
        if (isset($watched)) {
          $updated = $this->movieModel->updateMovieWatched($id);
          if ($updated) {
            $this->successMsg = "Le statut du film a été mis à jour.";
            $movie['is_watched'] = $watched;
          } else {
            $this->errorMsg = "Impossible de mettre à jour le statut du film.";
          }
        }

        // Suppression du film si le formulaire a été soumis
        if ($delete) {
          $deleted = $this->movieModel->deleteMovie($id);
          if ($deleted) {
            $this->successMsg = "Le film a été supprimé.";
            header('Location: index.php?page=movie&action=list');
            exit();
          } else {
            $this->errorMsg = "Impossible de supprimer le film.";
          }
        }
      }
    } catch (PDOException $e) {
      $this->errorMsg = "Erreur lors de la récupération des détails du film : " . $e->getMessage();
    }

    require_once 'src/View/movieDetails.php';
  }
}