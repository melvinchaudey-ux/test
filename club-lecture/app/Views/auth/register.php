<?php
$pageTitle = 'Inscription — Club de Lecture';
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
      <div class="deco-sub">Rejoignez une communauté de passionnés.</div>
      <div class="deco-books">✨</div>
    </div>
  </div>

  <div class="auth-form-wrap">
    <div class="auth-card">
      <h1 class="auth-title">Créer un compte</h1>
      <p class="auth-sub">Rejoignez le club en quelques secondes</p>

      <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= BASE_URL ?>register" class="form">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

        <div class="form-group">
          <label for="nom">Nom complet</label>
          <input type="text" id="nom" name="nom" required
                 placeholder="Jean Dupont" autocomplete="name">
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required
                 placeholder="vous@exemple.fr" autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password">Mot de passe <small>(8 caractères min)</small></label>
          <input type="password" id="password" name="password" required
                 placeholder="••••••••" minlength="8" autocomplete="new-password">
        </div>

        <div class="form-group">
          <label for="confirm">Confirmer le mot de passe</label>
          <input type="password" id="confirm" name="confirm" required
                 placeholder="••••••••" autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary btn-full">Créer mon compte</button>
      </form>

      <p class="auth-switch">Déjà membre ?
        <a href="<?= BASE_URL ?>login">Se connecter</a>
      </p>
    </div>
  </div>
</div>

<script src="<?= BASE_URL ?>js/app.js"></script>
</body>
</html>
