<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'functions.php';
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil - Bibliothèque numérique</title>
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
      <section class="hero">
        <div class="hero-copy">
          <span class="eyebrow">Catalogue · Collection 2024</span>
          <h1>Bienvenue, <?php echo $userName; ?>.</h1>
          <p>Découvrez des <em>œuvres</em> qui traversent les siècles. Recherchez par titre, auteur ou genre pour trouver votre prochaine lecture.</p>
          <form class="search-form" action="results.php" method="get">
            <input type="text" name="q" placeholder="Titre, auteur, genre…" />
            <button type="submit">Rechercher</button>
          </form>
          <div class="search-tags" id="popularTags"></div>
        </div>
        <div class="hero-visual"></div>
      </section>
    </main>
    <script>
      const popularSearches = ['Victor Hugo', 'Gustave Flaubert', 'Roman réaliste', 'Émile Zola'];
      const popularTags = document.getElementById('popularTags');
      popularSearches.forEach((tag) => {
        const btn = document.createElement('button');
        btn.className = 'tag-pill';
        btn.type = 'button';
        btn.textContent = tag;
        btn.addEventListener('click', () => {
          window.location.href = `results.php?q=${encodeURIComponent(tag)}`;
        });
        popularTags.appendChild(btn);
      });
    </script>
  </body>
</html>
