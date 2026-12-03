<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-light"><a class="navbar-brand" href="#">Navbar</a><button
      class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
        class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active"><a class="nav-link" href="index.php">Accueil <span
              class="sr-only">(current)</span></a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=movie&action=addMovie">Ajouter</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=movie&action=list">Liste</a></li>
        <?php if (!empty($_SESSION['user']['is_admin'])) { ?>
          <li class="nav-item"><a class="nav-link" href="category.php">Catégories</a></li>
        <?php } ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false"> Compte
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <?php if (!isset($_SESSION['user'])) { ?>
              <a class="dropdown-item" href="index.php?page=user&action=signin">Connexion</a>
              <a class="dropdown-item" href="index.php?page=user&action=signup">Inscription</a>
            <?php } else { ?>
              <a class="dropdown-item" href="index.php?page=user&action=logout">Déconnexion</a>
            <?php } ?>
          </div>
        </li>
        <?php if (isset($_SESSION['user'])) { ?>
          <li class="nav-item"><a class="nav-link disabled" href="#"><?php echo $_SESSION['user']['username']; ?></a></li>
        <?php } ?>
      </ul>
      <form class="form-inline my-2 my-lg-0"><input class="form-control mr-sm-2" type="search" placeholder="Search"
          aria-label="Search"><button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button></form>
    </div>
  </nav>
</header>