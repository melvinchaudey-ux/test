<?php
// app/Views/layouts/header.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Club de Lecture' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>css/app.css">
</head>
<body>

<nav class="navbar">
  <a class="navbar-brand" href="<?= BASE_URL ?>dashboard">
    <span class="brand-icon">📖</span>
    <span class="brand-text">Club de Lecture</span>
  </a>

  <?php if (Auth::isLoggedIn()): ?>
  <ul class="nav-links">
    <li><a href="<?= BASE_URL ?>dashboard" class="<?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">Tableau de bord</a></li>
    <li><a href="<?= BASE_URL ?>books" class="<?= str_contains($_SERVER['REQUEST_URI'], 'books') ? 'active' : '' ?>">Lectures</a></li>
    <li><a href="<?= BASE_URL ?>sessions" class="<?= str_contains($_SERVER['REQUEST_URI'], 'sessions') ? 'active' : '' ?>">Sessions</a></li>
    <?php if (Auth::isAdmin()): ?>
    <li><a href="<?= BASE_URL ?>admin/users" class="<?= str_contains($_SERVER['REQUEST_URI'], 'admin') ? 'active' : '' ?>">Membres</a></li>
    <?php endif; ?>
  </ul>

  <div class="nav-user">
    <span class="user-badge role-<?= $user['role'] ?>"><?= htmlspecialchars($user['role']) ?></span>
    <span class="user-name"><?= htmlspecialchars($user['nom']) ?></span>
    <a href="<?= BASE_URL ?>logout" class="btn-logout">Déconnexion</a>
  </div>
  <?php endif; ?>
</nav>

<main class="container">
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>
