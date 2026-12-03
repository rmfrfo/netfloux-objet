<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';

function formatTime(int $time): string
{
  $hours = intdiv($time, 60);
  $minutes = $time % 60;
  return sprintf('%02d:%02d', $hours, $minutes);
}
?>

<div class="container my-4">
  <a href="index.php?page=movie&action=list" class="text-muted small">
    <i class="bi bi-arrow-left"></i> Retour à la liste
  </a>

  <?php if ($movie) { ?>
    <div class="row mt-3">
      <div class="col-md-4 mb-4">
        <img class="img-fluid rounded shadow" src="<?= htmlspecialchars($movie['poster']) ?>"
          alt="Affiche du film <?= htmlspecialchars($movie['title']) ?>" />
      </div>

      <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-start">
          <h1 class="mb-1"><?= htmlspecialchars($movie['title']) ?></h1>
          <span class="badge badge-<?= $movie['is_watched'] ? 'success' : 'secondary' ?> mt-2">
            <?= $movie['is_watched'] ? 'Vu' : 'À voir' ?>
          </span>
        </div>

        <p class="text-muted">
          <span class="badge badge-pill badge-dark"><?= htmlspecialchars($category['name']) ?></span>
          <i class="bi bi-calendar3 ml-2"></i> <?= htmlspecialchars($movie['release_year']) ?>
          <i class="bi bi-clock ml-2"></i> <?= formatTime((int) $movie['duration']) ?>
        </p>

        <p class="text-warning h5" aria-label="Note : <?= (int) $movie['note'] ?> sur 5">
          <?php if ($movie['note'] > 0) { ?>
            <?php for ($i = 1; $i <= 5; $i++) { ?>
              <i class="bi bi-star<?= $i <= $movie['note'] ? '-fill' : '' ?>"></i>
            <?php } ?>
          <?php } else { ?>
            <small class="text-muted">Aucune note</small>
          <?php } ?>
        </p>

        <h2 class="h5 mt-4">Synopsis</h2>
        <p class="lead" style="font-size: 1rem;"><?= nl2br(htmlspecialchars($movie['summary'])) ?></p>

        <div class="card bg-light border-0 mt-4">
          <div class="card-body">
            <form method="POST" action="" class="form-inline mb-3">
              <label for="note" class="mr-2 font-weight-bold">Ma note</label>
              <select name="note" id="note" class="custom-select custom-select-sm mr-2" style="width: auto;">
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                  <option value="<?= $i ?>" <?= $i === (int) $movie['note'] ? 'selected' : '' ?>><?= $i ?> / 5</option>
                <?php } ?>
              </select>
              <button type="submit" name="save-note" class="btn btn-sm btn-primary">Enregistrer</button>
            </form>

            <div class="d-flex flex-wrap">
              <form method="POST" action="" class="mr-2 mb-2">
                <button type="submit" name="save-watched" class="btn btn-outline-secondary">
                  <i class="bi bi-eye<?= $movie['is_watched'] ? '-slash' : '' ?>"></i>
                  Marquer comme <?= $movie['is_watched'] ? 'non vu' : 'vu' ?>
                </button>
              </form>
              <form method="POST" action="" class="mb-2" onsubmit="return confirm('Voulez-vous supprimer ce film ?')">
                <button type="submit" name="delete-movie" class="btn btn-outline-danger">
                  <i class="bi bi-trash"></i> Supprimer
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<?php
require_once 'src/view/partial/_footer.php';
?>