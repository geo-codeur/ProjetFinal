<?php
require_once 'php_connect.php';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errors[] = 'Veuillez saisir votre adresse e-mail.';
    }
    if ($password === '') {
        $errors[] = 'Veuillez saisir votre mot de passe.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, nom, prenom, mail, mot_de_passe FROM lecteurs WHERE mail = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && hash('sha256', $password) === $user['mot_de_passe']) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
            header('Location: home.php');
            exit;
        }

        $errors[] = 'Identifiants invalides.';
    }
}
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion - Bibliothèque numérique</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <div class="login-page full-screen">
      <div class="login-grid">
        <div class="login-panel login-hero">
          <div class="login-brand">
            <span>Bibliothèque</span>
            <span>Numérique</span>
          </div>
          <div class="login-art">
            <div class="book-stack"></div>
          </div>
          <div class="login-copy">
            <p>« Un lecteur vit mille vies avant de mourir. Celui qui ne lit jamais n'en vit qu'une. »</p>
            <span>George R.R. Martin</span>
          </div>
        </div>
        <div class="login-panel login-form-panel">
          <div class="login-form-card">
            <h1>Connexion</h1>
            <p>Utilisez vos identifiants pour accéder à la bibliothèque.</p>
            <?php if (!empty($errors)): ?>
              <div class="error-text">
                <?php foreach ($errors as $error): ?>
                  <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <form method="post" action="login.php">
              <label>Adresse e-mail</label>
              <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="votre@email.fr" required />
              <label>Mot de passe</label>
              <input type="password" name="password" placeholder="••••••••" required minlength="6" />
              <button type="submit">Se connecter</button>
            </form>
            <p class="small-note">Identifiants non reçus ? <strong>Contactez votre administrateur.</strong></p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
