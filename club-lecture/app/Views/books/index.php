<?php
$pageTitle = 'Lectures — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Lectures</h1>
    <p class="page-sub">Toutes les lectures du club</p>
  </div>
  <?php if (Auth::isModo()): ?>
  <a href="<?= BASE_URL ?>books/create" class="btn btn-primary">+ Ajouter une lecture</a>
  <?php endif; ?>
</div>

<!-- Recherche -->
<form method="GET" class="search-bar">
  <input type="search" name="q" value="<?= htmlspecialchars($search) ?>"
         placeholder="Rechercher par titre ou auteur…" class="search-input" id="searchInput">
  <button type="submit" class="btn btn-primary">Rechercher</button>
  <?php if ($search): ?>
  <a href="<?= BASE_URL ?>books" class="btn btn-outline">✕ Effacer</a>
  <?php endif; ?>
</form>

<?php if (empty($books)): ?>
<div class="empty-full">
  <div class="empty-icon">📚</div>
  <p>Aucune lecture trouvée<?= $search ? ' pour "' . htmlspecialchars($search) . '"' : '' ?>.</p>
  <?php if (Auth::isModo()): ?>
  <a href="<?= BASE_URL ?>books/create" class="btn btn-primary">Ajouter la première lecture</a>
  <?php endif; ?>
</div>
<?php else: ?>

<div class="books-grid" id="booksGrid">
  <?php foreach ($books as $book): ?>
  <article class="book-card">
    <a href="<?= BASE_URL ?>books/<?= $book['id'] ?>" class="book-card-link">
      <div class="book-cover">
        <?php if ($book['cover_path']): ?>
        <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($book['cover_path']) ?>"
             alt="Couverture de <?= htmlspecialchars($book['titre']) ?>">
        <?php else: ?>
        <div class="cover-placeholder-lg">📖</div>
        <?php endif; ?>
      </div>
      <div class="book-info">
        <h3 class="book-titre"><?= htmlspecialchars($book['titre']) ?></h3>
        <p class="book-auteur"><?= htmlspecialchars($book['auteur']) ?></p>
        <div class="book-meta">
          <?php if ($book['avg_note'] > 0): ?>
          <span class="stars"><?= str_repeat('★', round($book['avg_note'])) ?><span class="stars-empty"><?= str_repeat('★', 5 - round($book['avg_note'])) ?></span></span>
          <span class="rating"><?= number_format($book['avg_note'], 1) ?></span>
          <span class="nb-avis">(<?= $book['nb_avis'] ?> avis)</span>
          <?php else: ?>
          <span class="no-rating">Pas encore noté</span>
          <?php endif; ?>
        </div>
        <?php if ($book['date_debut']): ?>
        <div class="book-dates">
          📅 <?= date('d/m/Y', strtotime($book['date_debut'])) ?>
          <?php if ($book['date_fin']): ?> → <?= date('d/m/Y', strtotime($book['date_fin'])) ?><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
    </a>
    <?php if (Auth::isModo()): ?>
    <div class="book-actions">
      <a href="<?= BASE_URL ?>books/<?= $book['id'] ?>/edit" class="btn btn-sm btn-outline">✏️ Modifier</a>
      <?php if (Auth::isAdmin()): ?>
      <form method="POST" action="<?= BASE_URL ?>books/<?= $book['id'] ?>/delete"
            onsubmit="return confirm('Supprimer cette lecture ?')">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
        <button class="btn btn-sm btn-danger">🗑 Supprimer</button>
      </form>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </article>
  <?php endforeach; ?>
</div>

<?php endif; ?>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
