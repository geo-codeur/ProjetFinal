<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'functions.php';

$userId = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: results.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        addBookToWishlist($pdo, $userId, $id);
    } elseif ($_POST['action'] === 'remove') {
        removeBookFromWishlist($pdo, $userId, $id);
    }
    header('Location: details.php?id=' . $id);
    exit;
}

$book = getBookById($pdo, $id);
if (!$book) {
    header('Location: results.php');
    exit;
}

$isInWishlist = isBookInWishlist($pdo, $userId, $id);
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($book['titre'], ENT_QUOTES, 'UTF-8'); ?> - Bibliothèque numérique</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header class="navbar">
      <div class="navbar-brand">Bibliothèque</div>
      <nav class="navbar-links">
        <a href="home.php" class="nav-button">Accueil</a>
        <a href="results.php" class="nav-button">Recherche</a>
        <a href="wishlist.php" class="nav-button">Liste de lecture</a>
        <a href="logout.php" class="nav-button">Déconnexion</a>
      </nav>
    </header>
    <main class="content-page">
      <div class="details-back">
        <a href="results.php" class="nav-button">← Retour aux résultats</a>
      </div>
      <div class="details-grid">
        <div class="details-cover" style="background-color: <?php echo htmlspecialchars($book['couleur_couverture'], ENT_QUOTES, 'UTF-8'); ?>;"></div>
        <div class="details-content">
          <span class="tag"><?php echo htmlspecialchars($book['genre'], ENT_QUOTES, 'UTF-8'); ?></span>
          <h1><?php echo htmlspecialchars($book['titre'], ENT_QUOTES, 'UTF-8'); ?></h1>
          <p class="details-author"><?php echo htmlspecialchars($book['auteur'], ENT_QUOTES, 'UTF-8'); ?></p>
          <div class="details-meta">
            <div><p>Année</p><p><?php echo $book['annee']; ?></p></div>
            <div><p>Pages</p><p><?php echo $book['nombre_pages']; ?></p></div>
            <div><p>Genre</p><p><?php echo htmlspecialchars($book['genre'], ENT_QUOTES, 'UTF-8'); ?></p></div>
          </div>
          <p class="details-description"><?php echo htmlspecialchars($book['description'], ENT_QUOTES, 'UTF-8'); ?></p>
          <form method="post" style="margin-top: 1.5rem;">
            <input type="hidden" name="action" value="<?php echo $isInWishlist ? 'remove' : 'add'; ?>">
            <button type="submit" class="primary-button">
              <?php echo $isInWishlist ? 'Retirer de ma liste de lecture' : '+ Ajouter à ma liste de lecture'; ?>
            </button>
          </form>
        </div>
      </div>
    </main>
  </body>
</html>
