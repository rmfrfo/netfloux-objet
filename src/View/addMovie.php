<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<div class="container">
  <h1>Ajouter un film</h1>
  <h2>Recherchez-le sur OMDB</h2>

  <form action="index.php" method="get">
    <input type="hidden" name="action" value="addMovie">
    <input type="hidden" name="page" value="movie">
    <div class="input-group">
      <input type="text" class="form-control" name="search" placeholder="Entrez le nom du film">
      <div class="input-group-append">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </div>
    </div>
  </form>
</div>

<?php if (!empty($this->searchResults)) { ?>
  <div class="row">
    <?php foreach ($this->searchResults as $movie) { ?>
      <div class="card" style="width: 18rem;">
        <img class="card-img-top" src="<?= htmlspecialchars($movie["Poster"]) ?>"
          alt="Affiche de <?= htmlspecialchars($movie["Title"]) ?>">
        <div class="card-body">
          <h5 class="card-title">
            <?= htmlspecialchars($movie["Title"]) ?>
          </h5>
          <p class="card-text">
            <?= htmlspecialchars($movie["Year"]) ?>
          </p>
          <form action="index.php?page=movie&action=addMovie" method="post">
            <input type="hidden" name="imdbID" value="<?= htmlspecialchars($movie["imdbID"]) ?>">
            <button type="submit" class="btn btn-primary">Ajouter</button>
          </form>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } ?>

<?php
require_once 'src/view/partial/_footer.php';
?>