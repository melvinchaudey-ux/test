<?php
$pageTitle = 'Connexion — Club de Lecture';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>css/app.css">
</head>
<body class="auth-page">

<div class="auth-container">
  <div class="auth-deco">
    <div class="auth-deco-inner">
      <div class="deco-title">Club de<br>Lecture</div>
      <div class="deco-sub">Partagez, lisez, progressez ensemble.</div>
      <div class="deco-books">📚</div>
    </div>
  </div>

  <div class="auth-form-wrap">
    <div class="auth-card">
      <h1 class="auth-title">Bon retour !</h1>
      <p class="auth-sub">Connectez-vous à votre espace lecture</p>

      <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <?php if (isset($_GET['err']) && $_GET['err'] === 'banned'): ?>
      <div class="flash flash-error">Votre compte a été suspendu.</div>
      <?php endif; ?>

      <form method="POST" action="<?= BASE_URL ?>login" class="form">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required
                 placeholder="vous@exemple.fr" autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" required
                 placeholder="••••••••" autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
      </form>

      <p class="auth-switch">Pas encore membre ?
        <a href="<?= BASE_URL ?>register">Créer un compte</a>
      </p>
    </div>
  </div>
</div>

<script src="<?= BASE_URL ?>js/app.js"></script>
</body>
</html>
