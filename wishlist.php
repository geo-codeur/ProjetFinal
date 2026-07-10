<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'functions.php';

$userId = (int)$_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_book_id'])) {
    $removeId = (int)$_POST['remove_book_id'];
    removeBookFromWishlist($pdo, $userId, $removeId);
    header('Location: wishlist.php');
    exit;
}

$wishlistBooks = getWishlistBooks($pdo, $userId);
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Liste de lecture - Bibliothèque numérique</title>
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
      <div class="wishlist-hero">
        <div>
          <span class="eyebrow">Mon espace</span>
          <h1>Liste de lecture</h1>
          <p><?php echo count($wishlistBooks) === 0 ? 'Votre liste est vide' : count($wishlistBooks) . ' ouvrage' . (count($wishlistBooks) > 1 ? 's sélectionnés' : ' sélectionné'); ?></p>
        </div>
      </div>
      <div class="cards-grid">
        <?php if (empty($wishlistBooks)): ?>
          <div class="book-card" style="padding: 2rem; text-align: center;">
            <h2>Aucun livre en liste de lecture</h2>
            <p>Ajoutez des livres depuis la page de recherche.</p>
            <a href="home.php" class="secondary-button">Explorer le catalogue</a>
          </div>
        <?php else: ?>
          <?php foreach ($wishlistBooks as $book): ?>
            <article class="book-card">
              <div class="book-card-hero" style="background-color: <?php echo htmlspecialchars($book['couleur_couverture'], ENT_QUOTES, 'UTF-8'); ?>;">
                <p class="book-card-genre"><?php echo htmlspecialchars($book['genre'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h2 class="book-card-title"><?php echo htmlspecialchars($book['titre'], ENT_QUOTES, 'UTF-8'); ?></h2>
              </div>
              <div class="book-card-body">
                <p class="book-card-author"><?php echo htmlspecialchars($book['auteur'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="book-card-meta"><?php echo $book['annee']; ?> · <?php echo $book['nombre_pages']; ?> pages</p>
                <a class="card-button" href="details.php?id=<?php echo $book['id']; ?>">Voir les détails</a>
                <form method="post" style="margin-top: 1rem;">
                  <input type="hidden" name="remove_book_id" value="<?php echo $book['id']; ?>" />
                  <button type="submit" class="secondary-button">Retirer de la liste</button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </body>
</html>
