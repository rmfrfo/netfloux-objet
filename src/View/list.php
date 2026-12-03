<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>
<div class="container">
  <h1>Liste des films
    (<?= $this->moviesCount ?>)
  </h1>
  <div style="display: flex; flex-wrap: wrap; justify-content: space-between;">
    <?php foreach ($this->movies as $movie) { ?>
      <div class="card" style="width: 18rem;">
        <img class="card-img-top"
          src="<?= htmlspecialchars($movie['poster'] ? $movie['poster'] : 'src/public/default_poster.jpg') ?>"
          alt="Image du film <?= htmlspecialchars($movie['title']) ?>" />
        <div class="card-body">
          <h5 class="card-title"><?= $movie["title"] ?></h5>
          <p class="card-text"><?= $movie["summary"] ?></p>
          <a href="index.php?page=movie&action=details&id=<?= $movie["id"] ?>" class="btn btn-primary">Voir les
            détails</a>
        </div>
      </div>

    <?php } ?>
  </div>
</div>


<?php
require_once 'src/view/partial/_footer.php';
?>