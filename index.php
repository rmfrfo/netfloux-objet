<?php
declare(strict_types=1);

session_start();

require_once 'src/Core/ControllerInterface.php';
require_once 'src/Core/Database.php';
require_once 'src/Core/Model.php';

require_once 'src/Controller/CategoryController.php';
require_once 'src/Controller/MovieController.php';
require_once 'src/Controller/UserController.php';

require_once 'src/Model/CategoryModel.php';
require_once 'src/Model/MovieModel.php';
require_once 'src/Model/UserModel.php';

require_once 'src/Service/OmdbService.php';

$page = filter_input(INPUT_GET, 'page');

$route = [
  "movie" => MovieController::class,
  "category" => CategoryController::class,
  "user" => UserController::class,
];

$controller = null;

foreach ($route as $routeValue => $className) {
  if ($page === $routeValue) {
    $controller = new $className();
    $controller->manage();
    break;
  }
}

if ($controller === null) {
  $controller = new MovieController();
  $controller->manage();
}