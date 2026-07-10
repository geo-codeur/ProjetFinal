<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'functions.php';

$query = trim($_GET['q'] ?? '');
$results = getBooks($pdo, $query);
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Recherche - Bibliothèque numérique</title>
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
      <div class="results-topbar">
        <form class="search-form results-search" method="get" action="results.php">
          <input type="text" name="q" value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Titre, auteur, genre…" />
          <button type="submit">Chercher</button>
        </form>
      </div>
      <div class="results-heading">
        <h1><?php echo $query ? 'Résultats pour <em>« '.htmlspecialchars($query, ENT_QUOTES, 'UTF-8').' »</em>' : 'Résultats de recherche'; ?></h1>
        <?php if ($query && count($results) > 0): ?>
          <span><?php echo count($results); ?> ouvrage<?php echo count($results) > 1 ? 's' : ''; ?></span>
        <?php endif; ?>
      </div>
      <div class="cards-grid">
        <?php if ($query && empty($results)): ?>
          <div class="book-card" style="padding: 2rem;">
            <h2>Aucun résultat trouvé</h2>
            <p>Essayez un autre titre, auteur ou genre littéraire.</p>
          </div>
        <?php else: ?>
          <?php foreach ($results as $book): ?>
            <article class="book-card">
              <div class="book-card-hero" style="background-color: <?php echo htmlspecialchars($book['couleur_couverture'], ENT_QUOTES, 'UTF-8'); ?>;">
                <p class="book-card-genre"><?php echo htmlspecialchars($book['genre'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h2 class="book-card-title"><?php echo htmlspecialchars($book['titre'], ENT_QUOTES, 'UTF-8'); ?></h2>
              </div>
              <div class="book-card-body">
                <p class="book-card-author"><?php echo htmlspecialchars($book['auteur'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="book-card-meta"><?php echo $book['annee']; ?> · <?php echo $book['nombre_pages']; ?> pages</p>
                <p class="book-card-description"><?php echo htmlspecialchars($book['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                <a class="card-button" href="details.php?id=<?php echo $book['id']; ?>">Voir les détails</a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </body>
</html>
