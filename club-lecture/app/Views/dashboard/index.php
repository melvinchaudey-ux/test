<?php
$pageTitle = 'Tableau de bord — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Bonjour, <?= htmlspecialchars(Auth::user()['nom']) ?> 👋</h1>
    <p class="page-sub">Voici un aperçu de l'activité du club</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon">📚</div>
    <div class="stat-value"><?= $totalBooks ?></div>
    <div class="stat-label">Lectures</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">👥</div>
    <div class="stat-value"><?= $totalMembers ?></div>
    <div class="stat-label">Membres</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">⭐</div>
    <div class="stat-value"><?= $totalReviews ?></div>
    <div class="stat-label">Avis</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">🎙️</div>
    <div class="stat-value"><?= $totalSessions ?></div>
    <div class="stat-label">Sessions</div>
  </div>
</div>

<div class="dashboard-grid">

  <!-- Lectures récentes -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Lectures récentes</h2>
      <a href="<?= BASE_URL ?>books" class="btn btn-sm btn-outline">Tout voir</a>
    </div>
    <div class="books-list-compact">
      <?php if (empty($recentBooks)): ?>
        <p class="empty-state">Aucune lecture pour l'instant.</p>
      <?php else: ?>
        <?php foreach ($recentBooks as $book): ?>
        <a href="<?= BASE_URL ?>books/<?= $book['id'] ?>" class="book-row">
          <div class="book-row-cover">
            <?php if ($book['cover_path']): ?>
            <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($book['cover_path']) ?>" alt="">
            <?php else: ?>
            <div class="cover-placeholder">📖</div>
            <?php endif; ?>
          </div>
          <div class="book-row-info">
            <div class="book-row-title"><?= htmlspecialchars($book['titre']) ?></div>
            <div class="book-row-author"><?= htmlspecialchars($book['auteur']) ?></div>
          </div>
          <div class="book-row-rating">
            <?php if ($book['avg_note'] > 0): ?>
            <span class="stars-sm"><?= str_repeat('★', round($book['avg_note'])) ?></span>
            <span class="rating-val"><?= number_format($book['avg_note'], 1) ?></span>
            <?php endif; ?>
          </div>
        </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <div class="dashboard-right">
    <!-- Prochaines sessions -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Prochaines sessions</h2>
        <a href="<?= BASE_URL ?>sessions" class="btn btn-sm btn-outline">Tout voir</a>
      </div>
      <?php if (empty($upcomingSess)): ?>
        <p class="empty-state">Aucune session prévue.</p>
      <?php else: ?>
        <?php foreach ($upcomingSess as $sess): ?>
        <a href="<?= BASE_URL ?>sessions/<?= $sess['id'] ?>" class="session-row">
          <div class="session-date">
            <span class="sess-day"><?= date('d', strtotime($sess['date_heure'])) ?></span>
            <span class="sess-month"><?= strftime('%b', strtotime($sess['date_heure'])) ?></span>
          </div>
          <div class="session-info">
            <div class="session-title"><?= htmlspecialchars($sess['titre']) ?></div>
            <div class="session-book">📖 <?= htmlspecialchars($sess['book_titre']) ?></div>
          </div>
          <div class="session-count"><?= $sess['nb_inscrits'] ?> inscrits</div>
        </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- Ma progression -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Ma progression</h2>
      </div>
      <?php if (empty($myProgress)): ?>
        <p class="empty-state">Commencez à lire pour voir votre progression.</p>
      <?php else: ?>
        <?php foreach (array_slice($myProgress, 0, 5) as $prog): ?>
        <div class="progress-row">
          <div class="progress-info">
            <span class="progress-book"><?= htmlspecialchars($prog['titre']) ?></span>
            <span class="progress-pct"><?= $prog['pourcentage'] ?>%</span>
          </div>
          <div class="progress-bar-wrap">
            <div class="progress-bar" style="width: <?= $prog['pourcentage'] ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </div>

</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
